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
 * Call to action: a headline with one or two buttons.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cta extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 80;
    }

    #[\Override]
    public function icon(): string {
        return 'M5 12h14M13 6l6 6-6 6';
    }

    #[\Override]
    public function default_surface(): string {
        return 'Lime';
    }

    #[\Override]
    public function default_padding(): string {
        return 'L';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Ready to start learning?',
            'text' => 'Join thousands of learners building real skills.',
            'cta' => 'Create your account',
            'ctaurl' => '/login/signup.php',
            'cta2' => 'Browse courses',
            'cta2url' => '/course/index.php',
            'align' => 'center',
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'area', 'headline', ['rows' => 2]),
            self::f('content.text', 'area', 'intro', ['rows' => 3]),
            self::f('content.cta', 'text', 'buttonlabel'),
            self::f('content.ctaurl', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
            self::f('content.cta2', 'text', 'secondlabel'),
            self::f('content.cta2url', 'text', 'secondlink', ['hint' => self::str('urlhint')]),
            self::f('content.align', 'seg', 'alignment', ['opts' => self::align_opts()]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        return ['p' => $c, 'href' => self::href($c['ctaurl']), 'href2' => self::href($c['cta2url']),
            'center' => $c['align'] === 'center'];
    }
}
