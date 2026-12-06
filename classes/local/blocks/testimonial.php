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
 * Testimonial: one quote with a photo, name, role and rating.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class testimonial extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 30;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 5h16v11H9l-5 4zM8 9h8M8 12h5';
    }

    #[\Override]
    public function default_surface(): string {
        return 'Sand';
    }

    #[\Override]
    public function default_art(): ?array {
        return ['Blocks', 'Lime', 11];
    }

    #[\Override]
    public function default_content(): array {
        return [
            'quote' => 'The tutors were brilliant and the projects got me my first job in data.',
            'name' => 'Amaka Obi',
            'role' => 'Data analyst, class of 2025',
            'rating' => 5,
            'img' => true,
            'imgsource' => 'abstract',
            'alt' => '',
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return array_merge([
            self::f('content.quote', 'area', 'quotetext', ['rows' => 4]),
            self::f('content.name', 'text', 'quotecite'),
            self::f('content.role', 'text', 'quoterole'),
            self::f('content.rating', 'range', 'rating', ['min' => 1, 'max' => 5, 'step' => 1, 'unit' => '/5']),
            self::f('content.img', 'toggle', 'showimage'),
        ], self::image_fields(['content.img' => true]));
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $rating = max(1, min(5, (int) $c['rating']));
        return ['p' => $c, 'hasimage' => !empty($c['img']), 'image' => $renderer->image($block),
            'stars' => str_repeat('★', $rating) . str_repeat('☆', 5 - $rating),
            'ratinglabel' => get_string('ratingof', 'local_retani_pro', $rating)];
    }
}
