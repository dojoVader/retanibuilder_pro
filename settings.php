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
 * Admin settings for Retani Pro.
 *
 * @package    local_retani_pro
 * @copyright  2026 Okeowo Aderemi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_retani_pro', get_string('pluginname', 'local_retani_pro'));
    $settings->add(new admin_setting_configtextarea(
        'local_retani_pro/embedhosts',
        get_string('embedhosts', 'local_retani_pro'),
        get_string('embedhosts_desc', 'local_retani_pro'),
        \local_retani_pro\local\media::DEFAULT_EMBED_HOSTS,
        PARAM_RAW_TRIMMED
    ));
    $ADMIN->add('localplugins', $settings);
}
