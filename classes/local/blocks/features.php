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
 * Feature grid: icon, title and text in 2 to 4 columns.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class features extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 10;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'eyebrow' => 'What you get',
            'title' => 'Everything you need to learn',
            'intro' => '',
            'columns' => '3',
            'items' => [
                ['icon' => 'star', 'title' => 'Certificates', 'text' => 'Earn a certificate for every course you complete.',
                    'url' => ''],
                ['icon' => 'clock', 'title' => 'Self-paced', 'text' => 'Study when it suits you, on any device.', 'url' => ''],
                ['icon' => 'chat', 'title' => 'Tutor support', 'text' => 'Ask questions and get answers within a day.',
                    'url' => ''],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.eyebrow', 'text', 'eyebrow'),
            self::f('content.title', 'text', 'heading'),
            self::f('content.intro', 'area', 'intro', ['rows' => 3]),
            self::f('content.columns', 'seg', 'columns', ['opts' => self::column_opts()]),
            self::items('content.items', 'features', [
                self::f('icon', 'select', 'icon', ['opts' => self::icon_opts()]),
                self::f('title', 'text', 'title'),
                self::f('text', 'area', 'body', ['rows' => 3]),
                self::f('url', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
            ], ['itemlabel' => 'title']),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = array_map(
            fn($i) => $i + ['iconpath' => self::ICONS[$i['icon']] ?? self::ICONS['star']],
            self::item_data($block, 'items', $renderer)
        );
        return ['p' => $c, 'items' => $items, 'cols' => (int) $c['columns'] ?: 3];
    }

    /** @var string[] Feature icons: name => SVG path (24x24, stroked). */
    public const ICONS = [
        'star' => 'M12 3l2.8 5.7 6.2.9-4.5 4.4 1 6.2L12 17.3 6.5 20.2l1-6.2L3 9.6l6.2-.9z',
        'clock' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM12 7v5l3 2',
        'chat' => 'M4 5h16v11H8l-4 4z',
        'book' => 'M4 5a2 2 0 012-2h13v16H6a2 2 0 00-2 2zM4 5v16',
        'cap' => 'M2 9l10-5 10 5-10 5zM6 11v5c3 2 9 2 12 0v-5',
        'check' => 'M5 12l5 5 9-10',
        'globe' => 'M12 21a9 9 0 100-18 9 9 0 000 18zM3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18',
        'phone' => 'M8 3h8v18H8zM11 18h2',
        'shield' => 'M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6z',
        'users' => 'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21c0-4 3-6 7-6s7 2 7 6M17 11a3 3 0 000-6M22 21c0-3-2-5-5-5',
        'bolt' => 'M13 2L4 14h7l-1 8 9-12h-7z',
        'heart' => 'M12 21s-8-5-8-11a5 5 0 019-3 5 5 0 019 3c0 6-8 11-8 11z',
    ];

    /**
     * Icon options.
     *
     * @return array
     */
    protected static function icon_opts(): array {
        $out = [];
        foreach (array_keys(self::ICONS) as $name) {
            $out[$name] = 'icon_' . $name;
        }
        return self::opts($out);
    }
}
