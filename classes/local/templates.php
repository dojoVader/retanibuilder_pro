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

namespace local_retani_pro\local;

use local_retanipage_builder\local\moodle_blocks;

/**
 * Page templates added by Pro. Each is a list of [block type, content overrides, style overrides]; the page builder
 * leaves out types that are not installed.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class templates {
    /**
     * All Pro templates.
     *
     * @return array By key.
     */
    public static function all(): array {
        return [
            'marketing' => [
                ['announcement', []],
                ['hero', ['title' => 'Build the skills employers want', 'cta' => 'Browse courses']],
                ['logos', []],
                ['features', []],
                ['split', []],
                ['stats', []],
                ['carousel', []],
                ['cta', []],
            ],
            'landing' => [
                ['slideshow', []],
                ['features', ['title' => 'Why learn with us']],
                ['featured', []],
                ['steps', []],
                ['pricing', []],
                ['comparison', []],
                ['testimonial', [], ['w' => 6]],
                ['countdown', [], ['w' => 6]],
                ['faq', []],
                ['cta', []],
            ],
            'course' => [
                ['hero', ['eyebrow' => 'Professional certificate', 'title' => 'Data analysis in 12 weeks',
                    'cta' => 'Enrol now']],
                ['video', [], ['w' => 8]],
                ['skills', [], ['w' => 4]],
                ['tabs', []],
                ['accordion', ['title' => 'Course outline']],
                ['people', ['title' => 'Your tutors']],
                ['downloads', [], ['w' => 6]],
                ['events', [], ['w' => 6]],
                ['faq', []],
                ['cta', ['title' => 'Start this course today']],
            ],
            'about' => [
                ['hero', ['eyebrow' => 'About us', 'title' => 'We help people learn skills that change their lives',
                    'cta' => '', 'img' => false]],
                ['stats', []],
                ['split', ['eyebrow' => 'Our story', 'title' => 'Started in a classroom, now everywhere']],
                ['people', ['title' => 'Our team']],
                ['gallery', ['title' => 'Life on campus']],
                ['logos', ['title' => 'Our partners']],
                ['embed', ['title' => 'Find us', 'url' => '']],
            ],
            'community' => [
                ['heading', ['eyebrow' => 'Community', 'text' => 'Learn together']],
                ['categories', []],
                ['leaderboard', [], ['w' => 6]],
                ['events', [], ['w' => 6]],
                [moodle_blocks::PREFIX . 'news_items', []],
                ['cta', ['title' => 'Join the conversation', 'cta' => 'Go to the forums', 'ctaurl' => '/my/']],
            ],
        ];
    }
}
