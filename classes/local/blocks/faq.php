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
 * FAQ: questions and answers, with search engine markup.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class faq extends pro_block {
    #[\Override]
    public function group(): string {
        return 'interactive';
    }

    #[\Override]
    public function sortorder(): int {
        return 40;
    }

    #[\Override]
    public function icon(): string {
        return 'M12 21a9 9 0 100-18 9 9 0 000 18zM9.5 9a2.5 2.5 0 015 .5c0 1.5-2.5 2-2.5 3.5M12 17h.01';
    }

    #[\Override]
    public function default_content(): array {
        return [
            'title' => 'Frequently asked questions',
            'schema' => true,
            'items' => [
                ['question' => 'How long do I have access?', 'answer' => 'For as long as your plan is active.'],
                ['question' => 'Do I get a certificate?', 'answer' => 'Yes, when you complete all required activities.'],
                ['question' => 'Can I pay in instalments?', 'answer' => 'Yes. Choose monthly billing at checkout.'],
            ],
        ];
    }

    #[\Override]
    public function content_fields(): array {
        return [
            self::f('content.title', 'text', 'heading'),
            self::f('content.schema', 'toggle', 'faqschema'),
            self::items('content.items', 'questions', [
                self::f('question', 'text', 'question'),
                self::f('answer', 'area', 'answer', ['rows' => 5]),
            ], ['itemlabel' => 'question']),
        ];
    }

    #[\Override]
    public function export_for_template(array $block, block_renderer $renderer): array {
        $c = $block['content'];
        $items = self::item_data($block, 'items', $renderer);
        $jsonld = '';
        if (!empty($c['schema']) && !$renderer->is_editing() && $items) {
            $jsonld = json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(fn($i) => ['@type' => 'Question', 'name' => $i['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i['answer']]], $items),
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
        }
        return ['p' => $c, 'items' => $items, 'jsonld' => $jsonld];
    }
}
