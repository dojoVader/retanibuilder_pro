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

/**
 * Hook callbacks: Retani Pro fills the extension points of the page builder.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \local_retanipage_builder\hook\register_blocks::class,
        'callback' => [\local_retani_pro\hook_callbacks::class, 'register_blocks'],
    ],
    [
        'hook' => \local_retanipage_builder\hook\register_features::class,
        'callback' => [\local_retani_pro\hook_callbacks::class, 'register_features'],
    ],
    [
        'hook' => \local_retanipage_builder\hook\register_templates::class,
        'callback' => [\local_retani_pro\hook_callbacks::class, 'register_templates'],
    ],
    [
        'hook' => \local_retanipage_builder\hook\extend_page_actions::class,
        'callback' => [\local_retani_pro\hook_callbacks::class, 'extend_page_actions'],
    ],
];
