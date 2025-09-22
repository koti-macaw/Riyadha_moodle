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
 * Admin layout for remui_kids theme - Clean layout with Moodle navigation
 *
 * @package    theme_remui_kids
 * @copyright  2025 Kodeit
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Include global sidebar injection
require_once($CFG->dirroot . '/theme/remui_kids/navigation/global_sidebar_inject.php');
$sidebar_html = theme_remui_kids_inject_global_sidebar();

// Use parent theme's common layout setup for proper Moodle navigation
require_once($CFG->dirroot . '/theme/remui/layout/common.php');

// Must be called before rendering the template
require_once($CFG->dirroot . '/theme/remui/layout/common_end.php');

// Add global sidebar to template context
if (isloggedin()) {
    $templatecontext['global_sidebar'] = $sidebar_html;
}

// Add main content to template context
$templatecontext['maincontent'] = $OUTPUT->main_content();

// Check if this is an admin page or dashboard
$templatecontext['isadminpage'] = (strpos($PAGE->url->out(), '/admin/') !== false);

// Render the admin template with proper Moodle navigation
echo $OUTPUT->render_from_template('theme_remui_kids/admin_layout', $templatecontext);
