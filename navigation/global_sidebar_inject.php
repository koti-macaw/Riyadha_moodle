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
 * Global Sidebar Injection for RemUI Kids Theme
 * Injects sidebar into ALL pages including admin and settings
 *
 * @package    theme_remui_kids
 * @copyright  2025 Kodeit
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Inject global sidebar into any page
 * This function can be called from any layout file
 */
function theme_remui_kids_inject_global_sidebar() {
    global $CFG, $USER, $PAGE, $OUTPUT;
    
    // Only add sidebar for logged-in users
    if (!isloggedin()) {
        return '';
    }
    
    // Include global sidebar functions
    require_once($CFG->dirroot . '/theme/remui_kids/navigation/global_sidebar.php');
    
    // Add CSS and JS for global sidebar
    $PAGE->requires->css('/theme/remui_kids/navigation/scss/global_sidebar.css');
    $PAGE->requires->js_call_amd('theme_remui_kids/global_sidebar', 'init');
    
    // Get sidebar HTML
    $sidebar_html = theme_remui_kids_render_global_sidebar();
    
    return $sidebar_html;
}

/**
 * Inject global sidebar CSS and JS into page head
 */
function theme_remui_kids_inject_global_sidebar_assets() {
    global $CFG, $PAGE;
    
    // Only add sidebar for logged-in users
    if (!isloggedin()) {
        return;
    }
    
    // Add CSS and JS for global sidebar
    $PAGE->requires->css('/theme/remui_kids/navigation/scss/global_sidebar.css');
    $PAGE->requires->js_call_amd('theme_remui_kids/global_sidebar', 'init');
}
