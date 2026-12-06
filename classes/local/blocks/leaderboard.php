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
 * Leaderboard: learners with the most course completions or badges. Shown to logged-in users only.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class leaderboard extends pro_block {
    #[\Override]
    public function group(): string {
        return 'moodle';
    }

    #[\Override]
    public function sortorder(): int {
        return 40;
    }

    #[\Override]
    public function icon(): string {
        return 'M8 21h8M12 17v4M7 4h10v5a5 5 0 01-10 0zM17 6h3a3 3 0 01-3 4M7 6H4a3 3 0 003 4';
    }

    #[\Override]
    public function default_width(): int {
        return 6;
    }

    #[\Override]
    public function default_content(): array {
        return ['title' => 'Top learners this year', 'metric' => 'completions', 'period' => 'year', 'limit' => 10,
            'names' => 'short'];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.metric', 'seg', 'metric', ['opts' => self::opts(['completions' => 'metriccompletions',
                'badges' => 'metricbadges'])]),
            self::f('content.period', 'seg', 'period', ['opts' => self::opts(['month' => 'periodmonth', 'year' => 'periodyear',
                'all' => 'periodall'])]),
            self::f('content.limit', 'range', 'limit', ['min' => 3, 'max' => 25, 'step' => 1]),
            self::f('content.names', 'seg', 'namedisplay', ['opts' => self::opts(['short' => 'nameshort',
                'full' => 'namefull'])]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        // Names of learners are only shown to people who are logged in.
        $allowed = isloggedin() && !isguestuser();
        $rows = ($allowed || $renderer->is_editing()) ? \local_retani_pro\local\courses::leaderboard(
            (string) $c['metric'],
            (string) $c['period'],
            max(3, min(25, (int) $c['limit'])),
            $c['names'] === 'full'
        ) : [];
        return ['p' => $c, 'rows' => $rows, 'hasrows' => !empty($rows), 'loginneeded' => !$allowed && !$renderer->is_editing(),
            'unit' => get_string('metric' . ($c['metric'] === 'badges' ? 'badges' : 'completions'), 'local_retani_pro'),
            'loginurl' => get_login_url()];
    }
}
