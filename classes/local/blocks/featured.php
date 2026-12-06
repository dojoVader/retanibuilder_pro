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
 * Featured courses: chosen, newest or one category's courses as cards with images.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class featured extends pro_block {
    #[\Override]
    public function group(): string {
        return 'moodle';
    }

    #[\Override]
    public function sortorder(): int {
        return 20;
    }

    #[\Override]
    public function icon(): string {
        return 'M4 4h16v12H4zM8 20h8M12 7l1.2 2.4 2.6.4-1.9 1.8.5 2.6L12 13l-2.4 1.2.5-2.6-1.9-1.8 2.6-.4z';
    }

    #[\Override]
    public function default_surface(): string {
        return 'None';
    }

    #[\Override]
    public function default_content(): array {
        return ['title' => 'Featured courses', 'source' => 'latest', 'courseids' => '', 'category' => '0', 'limit' => 6,
            'columns' => '3', 'showsummary' => true, 'showcategory' => true, 'morelabel' => 'All courses',
            'moreurl' => '/course/index.php'];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.source', 'seg', 'coursesource', ['opts' => self::opts(['latest' => 'sourcelatest',
                'chosen' => 'sourcechosen', 'category' => 'sourcecategory'])]),
            self::f('content.courseids', 'text', 'courseids', ['hint' => self::str('courseidshint'),
                'showif' => ['content.source' => 'chosen']]),
            self::f('content.category', 'select', 'category', ['opts' => self::category_opts(),
                'showif' => ['content.source' => 'category']]),
            self::f('content.limit', 'range', 'limit', ['min' => 1, 'max' => 24, 'step' => 1]),
            self::f('content.columns', 'seg', 'columns', ['opts' => self::column_opts()]),
            self::f('content.showsummary', 'toggle', 'showsummary'),
            self::f('content.showcategory', 'toggle', 'showcategory'),
            self::f('content.morelabel', 'text', 'morelabel'),
            self::f('content.moreurl', 'text', 'morelink', ['hint' => self::str('urlhint')]),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $limit = max(1, min(24, (int) $c['limit']));
        $items = [];
        foreach (
            \local_retani_pro\local\courses::find(
                (string) $c['source'],
                (string) $c['courseids'],
                (int) $c['category'],
                $limit
            ) as $n => $course
        ) {
            $items[] = \local_retani_pro\local\courses::card($course, $n, !empty($c['showsummary']), !empty($c['showcategory']));
        }
        return ['p' => $c, 'items' => $items, 'hasitems' => !empty($items), 'cols' => (int) $c['columns'] ?: 3,
            'morehref' => self::href($c['moreurl'])];
    }

    /**
     * Category options.
     *
     * @return array
     */
    protected static function category_opts(): array {
        $out = [['value' => '0', 'label' => get_string('choosedots')]];
        foreach (\core_course_category::make_categories_list() as $id => $name) {
            $out[] = ['value' => (string) $id, 'label' => $name];
        }
        return $out;
    }
}
