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
 * Split section: image beside text, with a call to action.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class split extends pro_block {
    #[\Override]
    public function group(): string {
        return 'layout';
    }

    #[\Override]
    public function sortorder(): int {
        return 12;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 5h8v14H3zM14 8h7M14 12h7M14 16h4';
    }

    #[\Override]
    public function default_art(): ?array {
        return ['Waves', 'Lime', 7];
    }

    #[\Override]
    public function default_content(): array {
        return [
            'eyebrow' => 'Why Retani',
            'title' => 'Learning that fits around your life',
            'body' => 'Short lessons, real projects and tutors who reply within a day. Study on your phone, your laptop ' .
                'or offline, and pick up where you left off.',
            'cta' => 'Start learning',
            'ctaurl' => '/login/signup.php',
            'imageside' => 'right',
            'valign' => 'center',
            'imgsource' => 'abstract',
            'alt' => '',
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return array_merge([
            self::f('content.eyebrow', 'text', 'eyebrow'),
            self::f('content.title', 'area', 'headline', ['rows' => 2]),
            self::f('content.body', 'area', 'body', ['rows' => 6]),
            self::f('content.cta', 'text', 'buttonlabel'),
            self::f('content.ctaurl', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
            self::f('content.imageside', 'seg', 'imageside', ['opts' => self::opts(['left' => 'alignleft',
                'right' => 'alignright'])]),
            self::f('content.valign', 'seg', 'valign', ['opts' => self::opts(['start' => 'valigntop',
                'center' => 'valigncenter'])]),
        ], self::image_fields());
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        return [
            'p' => $c,
            'ctahref' => self::href($c['ctaurl']),
            'imageleft' => $c['imageside'] === 'left',
            'valign' => $c['valign'] === 'start' ? 'start' : 'center',
            'image' => $renderer->image($block),
        ];
    }
}
