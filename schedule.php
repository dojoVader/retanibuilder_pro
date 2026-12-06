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

/**
 * Schedule when a page is published and unpublished.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require('../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_retani_pro\local\scheduler;
use local_retanipage_builder\local\page_manager;

$id = required_param('id', PARAM_INT);

admin_externalpage_setup('local_retanipage_builder_pages', '', null, new moodle_url(
    '/local/retani_pro/schedule.php',
    ['id' => $id]
));
require_capability('local/retanipage_builder:managepages', context_system::instance());
$page = page_manager::get_page($id);
$returnurl = new moodle_url('/local/retanipage_builder/index.php', ['tab' => 'pages']);

$title = get_string('schedulepage', 'local_retani_pro', format_string($page->title));
$PAGE->set_title($title);
$PAGE->set_heading($title);

$form = new \local_retani_pro\form\schedule_form($PAGE->url);
$schedule = scheduler::get($id);
$form->set_data(['id' => $id, 'publishat' => $schedule->publishat ?? 0, 'unpublishat' => $schedule->unpublishat ?? 0]);

if ($form->is_cancelled()) {
    redirect($returnurl);
} else if ($data = $form->get_data()) {
    scheduler::set($id, (int) ($data->publishat ?? 0), (int) ($data->unpublishat ?? 0));
    redirect($returnurl, get_string('schedulesaved', 'local_retani_pro'), null, \core\output\notification::NOTIFY_SUCCESS);
}

echo $OUTPUT->header();
echo html_writer::tag('p', get_string('scheduleintro', 'local_retani_pro', (object) [
    'status' => get_string('status_' . $page->status, 'local_retanipage_builder'),
    'url' => page_manager::view_url($page)->out(false),
]), ['class' => 'text-muted']);
$form->display();
echo $OUTPUT->footer();
