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
 * A login page layout for the remui theme.
 *
 * @package   theme_remui
 * @copyright (c) 2023 WisdmLabs (https://wisdmlabs.com/) <support@wisdmlabs.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Include global sidebar injection (only for logged-in users)
$global_sidebar_html = '';
if (isloggedin()) {
    require_once($CFG->dirroot . '/theme/remui_kids/navigation/global_sidebar_inject.php');
    theme_remui_kids_inject_global_sidebar_assets();
    $global_sidebar_html = theme_remui_kids_inject_global_sidebar();
}

$extraclasses = array();

$extraclasses[] = \theme_remui\utility::get_main_bg_class();

$extraclasses[] = get_config('theme_remui', 'loginpagelayout');

$bodyattributes = $OUTPUT->body_attributes($extraclasses);

// Customizer fonts.
$customizer = \theme_remui\customizer\customizer::instance();
$fonts = $customizer->get_fonts_to_load();

$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), "escape" => false]),
    'fonts' => $fonts,
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes
];

$templatecontext['logocontext'] = $this->get_branding_context();
$templatecontext['signuptextcolor'] = get_config('theme_remui', 'signuptextcolor');
if (get_config('theme_remui', 'loginpagelayout') != 'logincenter') {
    $templatecontext['canshowdesc'] = true;
    $templatecontext['brandlogotext'] = format_text(get_config('theme_remui', 'brandlogotext'),FORMAT_HTML,array("noclean" => true));
}

// Add global sidebar to template context
if (isloggedin() && !empty($global_sidebar_html)) {
    $templatecontext['global_sidebar'] = $global_sidebar_html;
}

// Enable accessibility widgets
\theme_remui\utility::enable_edw_aw_menu();
echo $OUTPUT->render_from_template('theme_remui_kids/login', $templatecontext);
