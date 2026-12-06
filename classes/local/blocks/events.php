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

namespace local_retani_pro\local\blocks;

use local_retanipage_builder\local\block_renderer;

/**
 * Upcoming events: site events and the events of the viewer's courses.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class events extends pro_block {
    #[\Override]
    public function group(): string {
        return 'moodle';
    }

    #[\Override]
    public function sortorder(): int {
        return 30;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 5h16v15H4zM4 10h16M9 3v4M15 3v4';
    }

    #[\Override]
    public function default_width(): int {
        return 6;
    }

    #[\Override]
    public function default_content(): array {
        return ['title' => 'Upcoming events', 'days' => 60, 'limit' => 5, 'showcourse' => true, 'morelabel' => 'Calendar'];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.days', 'range', 'lookahead', ['min' => 7, 'max' => 180, 'step' => 7, 'unit' => 'd']),
            self::f('content.limit', 'range', 'limit', ['min' => 1, 'max' => 20, 'step' => 1]),
            self::f('content.showcourse', 'toggle', 'showcourse'),
            self::f('content.morelabel', 'text', 'morelabel'),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = \local_retani_pro\local\courses::upcoming_events((int) $c['days'], (int) $c['limit'], !empty($c['showcourse']));
        return ['p' => $c, 'items' => $items, 'hasitems' => !empty($items),
            'calendarurl' => (new \core\url('/calendar/view.php', ['view' => 'upcoming']))->out(false),
            'empty' => get_string('noupcomingevents', 'local_retani_pro')];
    }
}
