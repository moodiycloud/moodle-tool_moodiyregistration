<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin administration pages are defined here.
 *
 * @package     tool_moodiyregistration
 * @category    admin
 * @copyright   2025-2026 MoodiyCloud <support@moodiycloud.com>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // A site with the brand of a reseller isn't registered with us by its administrators, so they don't see this page.
    $ADMIN->add('root', new admin_externalpage(
        'moodiyregistration',
        get_string('pluginname', 'tool_moodiyregistration'),
        new moodle_url('/admin/tool/moodiyregistration/index.php'),
        'moodle/site:config',
        !empty($CFG->moodiy_brand)
    ));
}
