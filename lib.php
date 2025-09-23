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
 * Library functions for remui_kids theme
 *
 * @package    theme_remui_kids
 * @copyright  2025 Kodeit
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Get clean sidebar HTML for all pages
 */
function theme_remui_kids_get_clean_sidebar() {
    global $CFG, $PAGE, $USER;
    
    $current_url = $PAGE->url->out();
    
    // Navigation items
    $nav_items = [
        [
            'name' => 'Dashboard',
            'icon' => 'fa-home',
            'url' => $CFG->wwwroot . '/my/',
            'active' => (strpos($current_url, '/my/') !== false),
        ],
        [
            'name' => 'Courses',
            'icon' => 'fa-book',
            'url' => $CFG->wwwroot . '/course/',
            'active' => (strpos($current_url, '/course/') !== false),
        ],
        [
            'name' => 'Calendar',
            'icon' => 'fa-calendar',
            'url' => $CFG->wwwroot . '/calendar/',
            'active' => (strpos($current_url, '/calendar/') !== false),
        ],
        [
            'name' => 'Messages',
            'icon' => 'fa-envelope',
            'url' => $CFG->wwwroot . '/message/',
            'active' => (strpos($current_url, '/message/') !== false),
        ],
    ];
    
    // Add admin items if user is admin
    if (is_siteadmin()) {
        $nav_items[] = [
            'name' => 'Site Administration',
            'icon' => 'fa-cog',
            'url' => $CFG->wwwroot . '/admin/',
            'active' => (strpos($current_url, '/admin/') !== false),
        ];
    }
    
    // Build sidebar HTML
    $html = '<div class="clean-sidebar">';
    $html .= '<div class="clean-sidebar-header">';
    $html .= '<h3>Navigation</h3>';
    $html .= '</div>';
    $html .= '<div class="clean-sidebar-content">';
    $html .= '<ul class="clean-sidebar-nav">';
    
    foreach ($nav_items as $item) {
        $active_class = $item['active'] ? ' active' : '';
        $html .= '<li class="clean-sidebar-item' . $active_class . '">';
        $html .= '<a href="' . $item['url'] . '" class="clean-sidebar-link">';
        $html .= '<i class="fa ' . $item['icon'] . '"></i>';
        $html .= '<span>' . $item['name'] . '</span>';
        $html .= '</a>';
        $html .= '</li>';
    }
    
    $html .= '</ul>';
    $html .= '</div>';
    $html .= '</div>';
    
    return $html;
}

/**
 * Get extra SCSS content
 */
function theme_remui_kids_get_extra_scss($theme) {
    $content = '';
    // Add our custom kids-friendly styles
    $postscss = $theme->dir . '/scss/post.scss';
    if (file_exists($postscss)) {
        $content .= file_get_contents($postscss);
    }
    return $content;
}

/**
 * Get pre SCSS content
 */
function theme_remui_kids_get_pre_scss($theme) {
    $content = '';
    $prescss = $theme->dir . '/scss/pre.scss';
    if (file_exists($prescss)) {
        $content .= file_get_contents($presscss);
    }
    return $content;
}

/**
 * Get main SCSS content
 */
function theme_remui_kids_get_main_scss_content($theme) {
    global $CFG;

    $scss = '';
    $filename = !empty($theme->settings->preset) ? $theme->settings->preset : null;
    $fs = get_file_storage();

    $context = context_system::instance();
    $defaultscss = $theme->dir . '/scss/preset/default.scss';
    if (file_exists($defaultscss)) {
        $scss .= file_get_contents($defaultscss);
    }

    if ($filename && ($filename !== 'default.scss')) {
        $presetfile = $fs->get_file($context->id, 'theme_remui_kids', 'preset', 0, '/', $filename);
        if ($presetfile) {
            $scss .= $presetfile->get_content();
        } else {
            // Safety fallback - maybe the preset is on the file system.
            $filename = $theme->dir . '/scss/preset/' . $filename;
            if (file_exists($filename)) {
                $scss .= file_get_contents($filename);
            }
        }
    }

    // Prepend variables first.
    $scss = theme_remui_kids_get_pre_scss($theme) . $scss;
    return $scss;
}
?>