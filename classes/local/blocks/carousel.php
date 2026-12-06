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
 * Testimonial carousel: quotes that scroll sideways, with arrows and autoplay.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class carousel extends pro_block {
    #[\Override]
    public function group(): string {
        return 'interactive';
    }

    #[\Override]
    public function sortorder(): int {
        return 50;
    }

    #[\Override]
    public function icon(): string {
        return 'M7 6h10v12H7zM3 8v8M21 8v8';
    }

    #[\Override]
    public function default_surface(): string {
        return 'Sand';
    }

    #[\Override]
    public function require_js(): void {
        $this->load_interactive();
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'What learners say',
            'autoplay' => false,
            'interval' => 7,
            'items' => [
                ['quote' => 'Clear lessons and quick feedback.', 'name' => 'Kemi A.', 'role' => 'Design learner', 'image' => ''],
                ['quote' => 'I finished my first data project in a month.', 'name' => 'Joseph O.', 'role' => 'Data learner',
                    'image' => ''],
                ['quote' => 'The tutors really care.', 'name' => 'Fatima S.', 'role' => 'Business learner', 'image' => ''],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.autoplay', 'toggle', 'autoplay'),
            self::f('content.interval', 'range', 'interval', ['min' => 3, 'max' => 20, 'step' => 1, 'unit' => 's',
                'showif' => ['content.autoplay' => true]]),
            self::items('content.items', 'testimonials', [
                self::f('quote', 'area', 'quotetext', ['rows' => 3]),
                self::f('name', 'text', 'quotecite'),
                self::f('role', 'text', 'quoterole'),
                self::f('image', 'image', 'photo'),
            ], ['itemlabel' => 'name', 'max' => 20]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = array_map(
            fn($i) => $i + ['initial' => \core_text::strtoupper(\core_text::substr(trim($i['name']), 0, 1))],
            self::item_data($block, 'items', $renderer)
        );
        return ['p' => $c, 'items' => $items, 'autoplay' => !empty($c['autoplay']),
            'interval' => max(3, min(20, (int) $c['interval'])) * 1000, 'domid' => self::domid($block)];
    }
}
