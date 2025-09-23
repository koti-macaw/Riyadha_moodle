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
 * Admin Navigation Helper for RemUI Kids Theme
 *
 * @package    theme_remui_kids
 * @copyright  2025 Kodeit
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Force admin navigation to be displayed
 */
function theme_remui_kids_force_admin_navigation() {
    global $PAGE, $OUTPUT;
    
    // Ensure admin tree is loaded
    navigation_node::require_admin_tree();
    
    // Get admin navigation
    $adminnav = $PAGE->settingsnav->find('root', navigation_node::TYPE_SITE_ADMIN);
    
    if ($adminnav) {
        // Render admin navigation
        $adminrenderer = $PAGE->get_renderer('core', 'admin');
        $adminhtml = $adminrenderer->admin_tree($adminnav);
        
        // Wrap in our custom styling
        $html = '<div class="block_navigation admin-navigation-wrapper">';
        $html .= '<div class="header">';
        $html .= '<h3>Site Administration</h3>';
        $html .= '</div>';
        $html .= '<div class="content">';
        $html .= $adminhtml;
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
    
    return '';
}

/**
 * Get admin navigation as block
 */
function theme_remui_kids_get_admin_navigation_block() {
    global $PAGE, $OUTPUT;
    
    // Create a mock block for admin navigation
    $block = new stdClass();
    $block->title = 'Site Administration';
    $block->content = theme_remui_kids_force_admin_navigation();
    $block->region = 'side-pre';
    $block->visible = 1;
    $block->showinsubcontexts = 1;
    $block->pagetypepattern = 'admin-*';
    $block->subpagepattern = null;
    $block->defaultregion = 'side-pre';
    $block->defaultweight = -10;
    
    return $block;
}

/**
 * Render admin navigation manually
 */
function theme_remui_kids_render_admin_navigation() {
    global $PAGE, $OUTPUT;
    
    // Get admin root
    $adminroot = admin_get_root();
    
    if ($adminroot) {
        // Create admin tree renderer
        $adminrenderer = $PAGE->get_renderer('core', 'admin');
        
        // Get the admin tree HTML
        $treehtml = $adminrenderer->admin_tree($adminroot);
        
        // Wrap in our custom container
        $html = '<div class="block_navigation admin-navigation-forced">';
        $html .= '<div class="header">';
        $html .= '<h3><i class="fa fa-cog"></i> Site Administration</h3>';
        $html .= '</div>';
        $html .= '<div class="content">';
        $html .= $treehtml;
        $html .= '</div>';
        $html .= '</div>';
        
        return $html;
    }
    
    return '';
}
?>
