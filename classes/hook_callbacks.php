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

use local_retanipage_builder\hook\extend_page_actions;
use local_retanipage_builder\hook\register_blocks;
use local_retanipage_builder\hook\register_features;
use local_retanipage_builder\hook\register_templates;
use local_retanipage_builder\local\blocks\retani_block;

/**
 * Fills the page builder's extension points with the Pro blocks, features and templates.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /** @var string[] Features Pro switches on in the page builder. */
    public const FEATURES = ['customcss', 'revisions', 'importexport', 'audience', 'megamenu', 'multimenu'];

    /**
     * Add every block class in local_retani_pro\local\blocks.
     *
     * @param register_blocks $hook
     */
    public static function register_blocks(register_blocks $hook): void {
        $classes = \core_component::get_component_classes_in_namespace('local_retani_pro', 'local\blocks');
        foreach (array_keys($classes) as $classname) {
            if (is_subclass_of($classname, retani_block::class) && !(new \ReflectionClass($classname))->isAbstract()) {
                $hook->add(new $classname());
            }
        }
    }

    /**
     * Switch on the Pro features.
     *
     * @param register_features $hook
     */
    public static function register_features(register_features $hook): void {
        foreach (self::FEATURES as $name) {
            $hook->enable($name);
        }
    }

    /**
     * Add the Pro page templates.
     *
     * @param register_templates $hook
     */
    public static function register_templates(register_templates $hook): void {
        foreach (local\templates::all() as $key => $template) {
            $hook->add(
                $key,
                get_string('template_' . $key, 'local_retani_pro'),
                get_string('template_' . $key . '_desc', 'local_retani_pro'),
                $template
            );
        }
    }

    /**
     * Add the Schedule action to each page in the page list.
     *
     * @param extend_page_actions $hook
     */
    public static function extend_page_actions(extend_page_actions $hook): void {
        if (!has_capability('local/retanipage_builder:managepages', \core\context\system::instance())) {
            return;
        }
        $label = get_string('schedule', 'local_retani_pro');
        if ($schedule = local\scheduler::get((int) $hook->page->id)) {
            $next = local\scheduler::next_change($schedule);
            if ($next) {
                $label = get_string('scheduledshort', 'local_retani_pro', userdate(
                    $next,
                    get_string('strftimedatetimeshort', 'langconfig')
                ));
            }
        }
        $hook->add($label, new \core\url('/local/retani_pro/schedule.php', ['id' => $hook->page->id]));
    }
}
