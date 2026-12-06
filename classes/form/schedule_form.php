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

namespace local_retani_pro\form;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Schedule form of one page.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class schedule_form extends \moodleform {
    #[\Override]
    protected function definition(): void {
        $mform = $this->_form;
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);
        $mform->addElement(
            'date_time_selector',
            'publishat',
            get_string('publishat', 'local_retani_pro'),
            ['optional' => true, 'step' => 5]
        );
        $mform->addHelpButton('publishat', 'publishat', 'local_retani_pro');
        $mform->addElement(
            'date_time_selector',
            'unpublishat',
            get_string('unpublishat', 'local_retani_pro'),
            ['optional' => true, 'step' => 5]
        );
        $mform->addHelpButton('unpublishat', 'unpublishat', 'local_retani_pro');
        $this->add_action_buttons(true, get_string('saveschedule', 'local_retani_pro'));
    }

    #[\Override]
    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        $now = time();
        if (!empty($data['publishat']) && $data['publishat'] < $now - 300) {
            $errors['publishat'] = get_string('errorpast', 'local_retani_pro');
        }
        if (!empty($data['unpublishat']) && $data['unpublishat'] < $now - 300) {
            $errors['unpublishat'] = get_string('errorpast', 'local_retani_pro');
        }
        if (!empty($data['publishat']) && !empty($data['unpublishat']) && $data['unpublishat'] <= $data['publishat']) {
            $errors['unpublishat'] = get_string('errorunpublishbefore', 'local_retani_pro');
        }
        return $errors;
    }
}
