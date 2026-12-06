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
 * Announcement bar: a one-line message with an optional link.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class announcement extends pro_block {
    #[\Override]
    public function group(): string {
        return 'layout';
    }

    #[\Override]
    public function sortorder(): int {
        return 14;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 10v4h3l5 4V6L6 10zM16 9a4 4 0 010 6M19 6a8 8 0 010 12';
    }

    #[\Override]
    public function default_surface(): string {
        return 'Lime';
    }

    #[\Override]
    public function default_padding(): string {
        return 'S';
    }

    #[\Override]
    public function default_content(): array {
        return ['badge' => 'New', 'text' => 'Applications for the January cohort are open.', 'linklabel' => 'Apply now',
            'url' => '/login/signup.php', 'align' => 'center'];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.badge', 'text', 'badge'),
            self::f('content.text', 'text', 'message'),
            self::f('content.linklabel', 'text', 'linklabel'),
            self::f('content.url', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
            self::f('content.align', 'seg', 'alignment', ['opts' => self::align_opts()]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        return ['p' => $c, 'href' => self::href($c['url']), 'center' => $c['align'] === 'center'];
    }
}
