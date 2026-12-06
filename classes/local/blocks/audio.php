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
 * Audio: an audio file with a title and description.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class audio extends pro_block {
    #[\Override]
    public function group(): string {
        return 'media';
    }

    #[\Override]
    public function sortorder(): int {
        return 30;
    }

    #[\Override]
    public function icon(): string {
        return 'M9 18V5l12-2v13M9 18a3 3 0 11-6 0 3 3 0 016 0zM21 16a3 3 0 11-6 0 3 3 0 016 0z';
    }

    #[\Override]
    public function default_width(): int {
        return 6;
    }

    #[\Override]
    public function default_surface(): string {
        return 'Sand';
    }

    #[\Override]
    public function default_content(): array {
        return ['url' => '', 'title' => 'Episode 1: Getting started', 'text' => 'A ten minute introduction to the course.'];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.url', 'text', 'audiourl', ['hint' => self::str('audiourlhint')]),
            self::f('content.title', 'text', 'title'),
            self::f('content.text', 'area', 'body', ['rows' => 3]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $src = self::href($c['url']);
        return ['p' => $c, 'src' => $src, 'hassrc' => $src !== ''];
    }
}
