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
 * Course categories: category cards with their course counts.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class categories extends pro_block {
    #[\Override]
    public function group(): string {
        return 'moodle';
    }

    #[\Override]
    public function sortorder(): int {
        return 10;
    }

    #[\Override]
    public function icon(): string {
        return 'M3 7h7l2 2h9v10H3z';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return ['title' => 'Explore by subject', 'parent' => '0', 'columns' => '3', 'limit' => 9, 'showcount' => true,
            'showdesc' => false];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.parent', 'select', 'parentcategory', ['opts' => self::category_opts()]),
            self::f('content.columns', 'seg', 'columns', ['opts' => self::column_opts()]),
            self::f('content.limit', 'range', 'limit', ['min' => 1, 'max' => 24, 'step' => 1]),
            self::f('content.showcount', 'toggle', 'showcount'),
            self::f('content.showdesc', 'toggle', 'showdesc'),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $parent = \core_course_category::get((int) $c['parent'], IGNORE_MISSING) ?? \core_course_category::top();
        $items = [];
        foreach (array_slice($parent->get_children(), 0, max(1, min(24, (int) $c['limit']))) as $n => $cat) {
            $context = $cat->get_context();
            $items[] = [
                'name' => $cat->get_formatted_name(),
                'url' => (new \core\url('/course/index.php', ['categoryid' => $cat->id]))->out(false),
                'count' => $cat->get_courses_count(['recursive' => true]),
                'desc' => !empty($c['showdesc']) ? shorten_text(html_to_text(format_text(
                    $cat->description,
                    $cat->descriptionformat,
                    ['context' => $context]
                ), 0, false), 140) : '',
                'art' => \local_retanipage_builder\local\art::data_uri('Grid', 'Lime', $n + 2),
            ];
        }
        return ['p' => $c, 'items' => $items, 'hasitems' => !empty($items), 'cols' => (int) $c['columns'] ?: 3,
            'showcount' => !empty($c['showcount'])];
    }

    /**
     * Category options: top level plus every category the user can see.
     *
     * @return array
     */
    protected static function category_opts(): array {
        $out = [['value' => '0', 'label' => get_string('top')]];
        foreach (\core_course_category::make_categories_list() as $id => $name) {
            $out[] = ['value' => (string) $id, 'label' => $name];
        }
        return $out;
    }
}
