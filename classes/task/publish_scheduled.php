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

namespace local_retani_pro\task;

/**
 * Publishes and unpublishes builder pages at their scheduled times.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class publish_scheduled extends \core\task\scheduled_task {
    #[\Override]
    public function get_name(): string {
        return get_string('taskpublishscheduled', 'local_retani_pro');
    }

    #[\Override]
    public function execute(): void {
        [$published, $unpublished] = \local_retani_pro\local\scheduler::run(time());
        mtrace("Retani Pro: published $published, unpublished $unpublished page(s).");
    }
}
