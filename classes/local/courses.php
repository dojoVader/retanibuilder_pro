<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace local_retani_pro\local;

use core\context\course as context_course;
use core\url as moodle_url;

/**
 * Moodle data for the Featured courses, Upcoming events and Leaderboard blocks.
 *
 * Everything is read as the current user, so blocks only show what that user may see.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class courses {
    /**
     * Courses for the Featured courses block.
     *
     * @param string $source latest, chosen or category.
     * @param string $ids Course ids or short names separated by commas (for chosen).
     * @param int $categoryid For category.
     * @param int $limit
     * @return \core_course_list_element[]
     */
    public static function find(string $source, string $ids, int $categoryid, int $limit): array {
        global $DB;
        if ($source === 'chosen') {
            $wanted = array_slice(array_filter(array_map('trim', explode(',', $ids)), 'strlen'), 0, 50);
            $out = [];
            foreach ($wanted as $value) {
                $field = ctype_digit($value) ? 'id' : 'shortname';
                $course = $DB->get_record('course', [$field => $value]);
                if ($course && $course->id != SITEID && \core_course_category::can_view_course_info($course)) {
                    $out[$course->id] = new \core_course_list_element($course);
                }
                if (count($out) >= $limit) {
                    break;
                }
            }
            return array_values($out);
        }
        if ($source === 'category') {
            $category = \core_course_category::get($categoryid, IGNORE_MISSING);
            if (!$category || !$categoryid) {
                return [];
            }
            return array_values($category->get_courses(['recursive' => true, 'limit' => $limit,
                'sort' => ['sortorder' => 1]]));
        }
        return array_values(\core_course_category::top()->get_courses(['recursive' => true, 'limit' => $limit,
            'sort' => ['id' => -1]]));
    }

    /**
     * Card data of a course.
     *
     * @param \core_course_list_element $course
     * @param int $n Position, used for the fallback artwork.
     * @param bool $summary
     * @param bool $category
     * @return array
     */
    public static function card(\core_course_list_element $course, int $n, bool $summary, bool $category): array {
        $context = context_course::instance($course->id);
        $image = \core_course\external\course_summary_exporter::get_course_image($course);
        $cat = $category ? \core_course_category::get($course->category, IGNORE_MISSING) : null;
        return [
            'name' => format_string($course->get_formatted_name(), true, ['context' => $context]),
            'url' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
            'image' => $image ?: \local_retanipage_builder\local\art::data_uri('Orbit', 'Lime', $n + 4),
            'summary' => $summary ? shorten_text(html_to_text(format_text(
                $course->summary,
                $course->summaryformat,
                ['context' => $context]
            ), 0, false), 140) : '',
            'category' => $cat ? $cat->get_formatted_name() : '',
        ];
    }

    /**
     * Upcoming events the current user can see: site events, and course events of their courses.
     *
     * @param int $days Look ahead.
     * @param int $limit
     * @param bool $withcourse Add the course name.
     * @return array
     */
    public static function upcoming_events(int $days, int $limit, bool $withcourse): array {
        global $CFG;
        require_once($CFG->dirroot . '/calendar/lib.php');
        $now = time();
        [$courseids, $group, $user] = calendar_set_filters(calendar_get_default_courses());
        $events = calendar_get_legacy_events(
            $now,
            $now + max(1, $days) * DAYSECS,
            $user,
            $group,
            $courseids,
            true,
            true,
            [],
            max(1, $limit)
        );
        $out = [];
        foreach (array_slice($events, 0, $limit) as $event) {
            $context = $event->courseid && $event->courseid != SITEID ? context_course::instance($event->courseid, IGNORE_MISSING)
                : \core\context\system::instance();
            $coursename = '';
            if ($withcourse && $event->courseid && $event->courseid != SITEID) {
                $course = get_course($event->courseid);
                $coursename = format_string($course->shortname, true, ['context' => $context]);
            }
            $out[] = [
                'name' => format_string($event->name, true, ['context' => $context ?: \core\context\system::instance()]),
                'day' => userdate($event->timestart, '%d'),
                'month' => userdate($event->timestart, '%b'),
                'when' => userdate($event->timestart, get_string('strftimedaydatetime', 'langconfig')),
                'course' => $coursename,
                'url' => (new moodle_url('/calendar/view.php', ['view' => 'day', 'time' => $event->timestart]))->out(false)
                    . '#event_' . (int) $event->id,
            ];
        }
        return $out;
    }

    /**
     * Learners with the most course completions or badges.
     *
     * @param string $metric completions or badges.
     * @param string $period month, year or all.
     * @param int $limit
     * @param bool $fullnames Full names, else first name and initial.
     * @return array
     */
    public static function leaderboard(string $metric, string $period, int $limit, bool $fullnames): array {
        global $CFG, $DB;
        $since = match ($period) {
            'month' => time() - 30 * DAYSECS,
            'year' => time() - 365 * DAYSECS,
            default => 0,
        };
        $namefields = \core_user\fields::for_name()->get_sql('u', false, '', '', false)->selects;
        if ($metric === 'badges') {
            if (empty($CFG->enablebadges)) {
                return [];
            }
            $sql = "SELECT u.id, $namefields, COUNT(bi.id) AS score
                      FROM {badge_issued} bi
                      JOIN {badge} b ON b.id = bi.badgeid AND b.status IN (1, 3)
                      JOIN {user} u ON u.id = bi.userid AND u.deleted = 0 AND u.suspended = 0
                     WHERE bi.dateissued >= :since
                  GROUP BY u.id, $namefields
                  ORDER BY score DESC, u.id ASC";
        } else {
            $sql = "SELECT u.id, $namefields, COUNT(cc.id) AS score
                      FROM {course_completions} cc
                      JOIN {user} u ON u.id = cc.userid AND u.deleted = 0 AND u.suspended = 0
                     WHERE cc.timecompleted IS NOT NULL AND cc.timecompleted >= :since
                  GROUP BY u.id, $namefields
                  ORDER BY score DESC, u.id ASC";
        }
        $rows = $DB->get_records_sql($sql, ['since' => $since], 0, $limit);
        $out = [];
        $rank = 0;
        foreach ($rows as $row) {
            $name = $fullnames ? fullname($row) : trim($row->firstname . ' ' . \core_text::substr((string) $row->lastname, 0, 1) .
                ((string) $row->lastname !== '' ? '.' : ''));
            $rank++;
            $out[] = ['rank' => $rank, 'name' => $name, 'score' => (int) $row->score, 'top' => $rank <= 3,
                'initial' => \core_text::strtoupper(\core_text::substr($name, 0, 1))];
        }
        return $out;
    }
}
