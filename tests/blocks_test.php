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

namespace local_retani_pro;

use local_retanipage_builder\local\block_data;
use local_retanipage_builder\local\block_renderer;
use local_retanipage_builder\local\block_types;
use local_retanipage_builder\local\feature;
use local_retanipage_builder\local\page_manager;
use local_retani_pro\local\media;
use local_retani_pro\local\scheduler;

/**
 * Tests of the Retani Pro blocks, features and scheduling.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(\local_retani_pro\hook_callbacks::class)]
final class blocks_test extends \advanced_testcase {
    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setAdminUser();
        block_types::reset();
        feature::reset();
    }

    /**
     * Pro registers its blocks and switches on its features.
     */
    public function test_registration(): void {
        foreach (['slideshow', 'tabs', 'accordion', 'faq', 'pricing', 'gallery', 'video', 'featured', 'leaderboard'] as $type) {
            $this->assertTrue(block_types::exists($type), $type);
        }
        foreach (hook_callbacks::FEATURES as $name) {
            $this->assertTrue(feature::enabled($name), $name);
        }
        $keys = array_column(block_types::templates(), 'key');
        $this->assertContains('marketing', $keys);
        $this->assertContains('landing', $keys);
    }

    /**
     * Every Pro block renders on the live page and in the builder with its default content.
     */
    public function test_every_block_renders(): void {
        global $PAGE;
        $PAGE->set_url('/');
        $this->getDataGenerator()->create_course();
        foreach ([true, false] as $editing) {
            $renderer = new block_renderer($editing);
            foreach (block_types::all() as $type) {
                if ($type instanceof local\blocks\pro_block) {
                    $html = $renderer->render(block_data::normalise($type->make()));
                    $this->assertStringContainsString('rpb-block-' . $type->type(), $html);
                }
            }
        }
    }

    /**
     * List items are cleaned, capped and keep their keys.
     */
    public function test_list_items_normalised(): void {
        $raw = block_types::make('accordion');
        $raw['content']['items'] = [
            ['title' => '<b>One</b>', 'body' => 'Text', 'extra' => 'dropped'],
            ['key' => 'abcd1234', 'title' => 'Two', 'body' => ''],
            'not an item',
        ];
        $block = block_data::normalise($raw);
        $items = $block['content']['items'];
        $this->assertCount(2, $items);
        $this->assertArrayNotHasKey('extra', $items[0]);
        $this->assertMatchesRegularExpression('/^[a-z0-9]{4,16}$/', $items[0]['key']);
        $this->assertSame('abcd1234', $items[1]['key']);

        $raw['content']['items'] = array_fill(0, 80, ['title' => 'x', 'body' => 'y']);
        $this->assertCount(50, block_data::normalise($raw)['content']['items']);
    }

    /**
     * Link values in list items are cleaned.
     */
    public function test_item_urls_cleaned(): void {
        $raw = block_types::make('downloads');
        $raw['content']['items'] = [['label' => 'Bad', 'url' => 'javascript:alert(1)', 'note' => ''],
            ['label' => 'Good', 'url' => '/course/view.php?id=2', 'note' => '']];
        $items = block_data::normalise($raw)['content']['items'];
        $this->assertSame('', $items[0]['url']);
        $this->assertSame('/course/view.php?id=2', $items[1]['url']);
    }

    /**
     * Video links become privacy-friendly players; embeds need an allowed https host.
     */
    public function test_media_sources(): void {
        $this->assertSame(
            'https://www.youtube-nocookie.com/embed/aqz-KE-bpKQ',
            media::video_source('https://www.youtube.com/watch?v=aqz-KE-bpKQ')['src']
        );
        $this->assertSame('https://player.vimeo.com/video/76979871', media::video_source('https://vimeo.com/76979871')['src']);
        $this->assertSame('file', media::video_source('https://example.com/a.mp4')['kind']);
        $this->assertSame('none', media::video_source('https://example.com/page')['kind']);

        $this->assertSame('https://www.google.com/maps/embed?pb=1', media::embed_source('https://www.google.com/maps/embed?pb=1'));
        $this->assertSame('', media::embed_source('http://www.google.com/maps'));
        $this->assertSame('', media::embed_source('https://evil.example.com/'));
        $this->assertSame('', media::embed_source('https://www.google.com.evil.example/'));
        set_config('embedhosts', "example.com", 'local_retani_pro');
        $this->assertSame('https://sub.example.com/x', media::embed_source('https://sub.example.com/x'));
    }

    /**
     * Scheduled publishing publishes the draft, then returns the page to draft.
     */
    public function test_scheduler(): void {
        $result = page_manager::save(['id' => 0, 'title' => 'Launch', 'slug' => 'launch'], [block_types::make('cta')]);
        $pageid = $result['page']['id'];
        $now = time();
        scheduler::set($pageid, $now - 10, $now + 100);
        $this->assertSame([1, 0], scheduler::run($now));
        $this->assertSame('published', page_manager::get_page($pageid)->status);
        $this->assertSame([0, 1], scheduler::run($now + 200));
        $this->assertSame('draft', page_manager::get_page($pageid)->status);
        $this->assertNull(scheduler::get($pageid));

        $this->expectException(\moodle_exception::class);
        scheduler::set($pageid, $now + 100, $now + 50);
    }
}
