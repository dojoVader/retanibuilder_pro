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
 * Plans: pricing cards with features and a button each.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pricing extends pro_block {
    #[\Override]
    public function group(): string {
        return 'sections';
    }

    #[\Override]
    public function sortorder(): int {
        return 50;
    }

    #[\Override]
    public function icon(): string {
        return 'M12 2v20M17 6H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Choose your plan',
            'intro' => '',
            'items' => [
                ['name' => 'Starter', 'price' => 'Free', 'period' => '', 'description' => 'Try any course.',
                    'features' => "First lesson of every course\nCommunity forum", 'cta' => 'Sign up',
                    'url' => '/login/signup.php', 'highlight' => false, 'badge' => ''],
                ['name' => 'Learner', 'price' => '₦15,000', 'period' => 'per month', 'description' => 'Everything to finish.',
                    'features' => "All courses\nCertificates\nTutor support", 'cta' => 'Start now',
                    'url' => '/login/signup.php', 'highlight' => true, 'badge' => 'Popular'],
                ['name' => 'Team', 'price' => 'Contact us', 'period' => '', 'description' => 'For schools and companies.',
                    'features' => "Everything in Learner\nReports\nDedicated manager", 'cta' => 'Talk to us',
                    'url' => '', 'highlight' => false, 'badge' => ''],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.intro', 'area', 'intro', ['rows' => 2]),
            self::items('content.items', 'plans', [
                self::f('name', 'text', 'planname'),
                self::f('price', 'text', 'price'),
                self::f('period', 'text', 'period'),
                self::f('description', 'text', 'description'),
                self::f('features', 'area', 'planfeatures', ['rows' => 5, 'hint' => self::str('onelineeach')]),
                self::f('cta', 'text', 'buttonlabel'),
                self::f('url', 'text', 'buttonlink', ['hint' => self::str('urlhint')]),
                self::f('badge', 'text', 'badge'),
                self::f('highlight', 'toggle', 'highlight'),
            ], ['itemlabel' => 'name', 'max' => 6]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = array_map(
            fn($i) => $i + ['featurelist' => self::lines($i['features'])],
            self::item_data($block, 'items', $renderer)
        );
        return ['p' => $c, 'items' => $items, 'cols' => max(1, min(4, count($items)))];
    }
}
