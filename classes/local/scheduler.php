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

use local_retanipage_builder\local\page_manager;

/**
 * Scheduled publishing: publish the working copy of a page at a set time, and return it to draft at another.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class scheduler {
    /** @var string Table. */
    private const TABLE = 'local_retani_pro_schedule';

    /**
     * The schedule of a page.
     *
     * @param int $pageid
     * @return \stdClass|null
     */
    public static function get(int $pageid): ?\stdClass {
        global $DB;
        return $DB->get_record(self::TABLE, ['pageid' => $pageid]) ?: null;
    }

    /**
     * Set or clear the schedule of a page.
     *
     * @param int $pageid
     * @param int $publishat 0 for none.
     * @param int $unpublishat 0 for none.
     */
    public static function set(int $pageid, int $publishat, int $unpublishat): void {
        global $DB;
        page_manager::get_page($pageid);
        if ($publishat && $unpublishat && $unpublishat <= $publishat) {
            throw new \moodle_exception('errorunpublishbefore', 'local_retani_pro');
        }
        $existing = self::get($pageid);
        if (!$publishat && !$unpublishat) {
            if ($existing) {
                $DB->delete_records(self::TABLE, ['id' => $existing->id]);
            }
            return;
        }
        $record = (object) ['pageid' => $pageid, 'publishat' => $publishat ?: null, 'unpublishat' => $unpublishat ?: null,
            'timemodified' => time()];
        if ($existing) {
            $record->id = $existing->id;
            $DB->update_record(self::TABLE, $record);
        } else {
            $DB->insert_record(self::TABLE, $record);
        }
    }

    /**
     * The next scheduled change of a schedule, or 0.
     *
     * @param \stdClass $schedule
     * @return int
     */
    public static function next_change(\stdClass $schedule): int {
        $times = array_filter([(int) $schedule->publishat, (int) $schedule->unpublishat]);
        return $times ? min($times) : 0;
    }

    /**
     * Apply every change that is due. Called by the scheduled task.
     *
     * @param int $now
     * @return int[] Number of pages published and unpublished: [published, unpublished].
     */
    public static function run(int $now): array {
        global $DB;
        $published = 0;
        $unpublished = 0;
        $due = $DB->get_records_select(self::TABLE, '(publishat IS NOT NULL AND publishat <= :a) OR ' .
            '(unpublishat IS NOT NULL AND unpublishat <= :b)', ['a' => $now, 'b' => $now], 'id');
        foreach ($due as $schedule) {
            $page = $DB->get_record('local_retanipage_builder_page', ['id' => $schedule->pageid, 'deleted' => 0]);
            if (!$page) {
                $DB->delete_records(self::TABLE, ['id' => $schedule->id]);
                continue;
            }
            $blocks = page_manager::get_blocks((int) $page->id);
            $data = page_manager::export_page($page);
            if ($schedule->publishat && $schedule->publishat <= $now) {
                page_manager::save($data, $blocks, 'publish', get_string('revisionscheduled', 'local_retani_pro'));
                $schedule->publishat = null;
                $published++;
            }
            if ($schedule->unpublishat && $schedule->unpublishat <= $now) {
                $page = page_manager::get_page((int) $page->id);
                if ($page->status === 'published') {
                    page_manager::save(
                        page_manager::export_page($page),
                        page_manager::get_blocks((int) $page->id),
                        'unpublish',
                        get_string('revisionunscheduled', 'local_retani_pro')
                    );
                    $unpublished++;
                }
                $schedule->unpublishat = null;
            }
            if (!$schedule->publishat && !$schedule->unpublishat) {
                $DB->delete_records(self::TABLE, ['id' => $schedule->id]);
            } else {
                $schedule->timemodified = $now;
                $DB->update_record(self::TABLE, $schedule);
            }
        }
        return [$published, $unpublished];
    }
}
