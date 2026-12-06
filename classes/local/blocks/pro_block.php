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

use local_retanipage_builder\local\block_data;
use local_retanipage_builder\local\block_renderer;
use local_retanipage_builder\local\blocks\retani_block;

/**
 * Base of the Retani Pro blocks. Strings and templates come from local_retani_pro; field strings fall back to the
 * page builder's shared strings.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
abstract class pro_block extends retani_block {
    /** @var string Plugin component. */
    protected const C = 'local_retani_pro';

    /**
     * Absolute link for a cleaned URL value.
     *
     * @param string|null $url
     * @return string
     */
    protected static function href(?string $url): string {
        return block_data::absolute_url((string) $url);
    }

    /**
     * Template data of a list: each item with its position, image URL and link.
     *
     * @param array $block
     * @param string $list Content key of the list.
     * @param block_renderer $renderer
     * @return array
     */
    protected static function item_data(array $block, string $list, block_renderer $renderer): array {
        $out = [];
        foreach (array_values($block['content'][$list] ?? []) as $i => $item) {
            $img = $renderer->item_image($block, $item);
            $out[] = $item + [
                'n' => $i + 1,
                'index' => $i,
                'first' => $i === 0,
                'imgsrc' => $img,
                'hasimg' => $img !== '',
                'href' => self::href($item['url'] ?? ''),
                'uid' => 'rpb' . (int) $block['id'] . '-' . ($item['key'] ?? $i),
            ];
        }
        return $out;
    }

    /**
     * Lines of a text area, trimmed, without blank lines.
     *
     * @param string $text
     * @return array List of ['text' => line].
     */
    protected static function lines(string $text): array {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $text))));
        return array_map(fn($t) => ['text' => $t], $lines);
    }

    /**
     * Column count options (2, 3, 4).
     *
     * @return array
     */
    protected static function column_opts(): array {
        return self::opts(['2' => '2', '3' => '3', '4' => '4'], true);
    }

    /**
     * A unique DOM id for the block (also unique for unsaved blocks in the builder canvas).
     *
     * @param array $block
     * @return string
     */
    protected static function domid(array $block): string {
        return $block['id'] ? 'rpb-' . (int) $block['id'] : \html_writer::random_id('rpb');
    }

    /**
     * Load the interactive JavaScript on the live page.
     */
    protected function load_interactive(): void {
        global $PAGE;
        $PAGE->requires->js_call_amd('local_retani_pro/interactive', 'init');
    }
}
