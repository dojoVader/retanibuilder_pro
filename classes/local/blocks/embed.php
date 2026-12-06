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
 * Embed: content from an allowed site (maps, forms, slides, H5P...) in a frame.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class embed extends pro_block {
    #[\Override]
    public function group(): string {
        return 'media';
    }

    #[\Override]
    public function sortorder(): int {
        return 40;
    }

    #[\Override]
    public function icon(): string {
        return 'M8 8l-5 4 5 4M16 8l5 4-5 4M13 5l-2 14';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return ['url' => 'https://www.google.com/maps/embed?pb=', 'title' => 'Map', 'height' => 60, 'caption' => ''];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.url', 'text', 'embedurl', ['hint' => self::str('embedurlhint')]),
            self::f('content.title', 'text', 'videotitle', ['hint' => self::str('iframetitlehint')]),
            self::f('content.height', 'range', 'height', ['min' => 20, 'max' => 120, 'step' => 5, 'unit' => '×10px']),
            self::f('content.caption', 'text', 'caption'),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $src = \local_retani_pro\local\media::embed_source($c['url']);
        return ['p' => $c, 'src' => $src, 'allowed' => $src !== '', 'height' => (int) $c['height'] * 10,
            'iframetitle' => $c['title'] !== '' ? $c['title'] : get_string('block_embed', 'local_retani_pro'),
            'notallowed' => $renderer->is_editing() && $src === '' && $c['url'] !== ''];
    }
}
