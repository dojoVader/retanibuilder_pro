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
 * Video: YouTube, Vimeo or a video file, with a caption.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class video extends pro_block {
    #[\Override]
    public function group(): string {
        return 'media';
    }

    #[\Override]
    public function sortorder(): int {
        return 20;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 5h18v14H3zM10 9l5 3-5 3z';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return ['url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'title' => 'Welcome video', 'caption' => '',
            'ratio' => '16:9'];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.url', 'text', 'videourl', ['hint' => self::str('videourlhint')]),
            self::f('content.title', 'text', 'videotitle', ['hint' => self::str('iframetitlehint')]),
            self::f('content.caption', 'text', 'caption'),
            self::f('content.ratio', 'seg', 'ratio', ['opts' => self::opts(['16:9' => '16:9', '4:3' => '4:3',
                '1:1' => '1:1', '9:16' => '9:16'], true)]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $ratio = in_array($c['ratio'], ['16:9', '4:3', '1:1', '9:16'], true) ? str_replace(':', ' / ', $c['ratio']) : '16 / 9';
        $source = \local_retani_pro\local\media::video_source(self::href($c['url']));
        return ['p' => $c, 'ratio' => $ratio, 'isembed' => $source['kind'] === 'embed', 'isfile' => $source['kind'] === 'file',
            'src' => $source['src'], 'missing' => $source['kind'] === 'none',
            'iframetitle' => $c['title'] !== '' ? $c['title'] : get_string('block_video', 'local_retani_pro')];
    }
}
