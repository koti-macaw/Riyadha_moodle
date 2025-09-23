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
 * Global Sidebar Navigation for RemUI Kids Theme
 * Appears on all pages
 *
 * @package    theme_remui_kids
 * @copyright  2025 Kodeit
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Generate global sidebar navigation data
 *
 * @return array Global sidebar navigation data
 */
function theme_remui_kids_get_global_sidebar_data() {
    global $CFG, $USER, $PAGE;
    
    // Get user info
    $user_picture = new user_picture($USER);
    $user_picture->size = 100;
    $user_avatar = $user_picture->get_url($PAGE)->out(false);
    
    // Get current page type for active state
    $current_pagetype = $PAGE->pagetype ?? '';
    $current_url = $PAGE->url->out(false);
    
    // Debug: Log current URL for troubleshooting
    if (is_siteadmin()) {
        debugging("Current URL: " . $current_url, DEBUG_DEVELOPER);
    }
    
    // Helper function to check if we're on admin pages
    $is_admin_page = function($url) {
        return (strpos($url, '/admin/') !== false);
    };
    
    // Helper function to check specific admin subpages
    $is_specific_admin_page = function($url, $specific_path) {
        return (strpos($url, $specific_path) !== false);
    };
    
    // Determine user role
    $user_role = 'Student';
    if (is_siteadmin()) {
        $user_role = 'Administrator';
    } else if (has_capability('moodle/course:create', context_system::instance())) {
        $user_role = 'Teacher';
    }
    
    // Global sidebar navigation data
    $sidebar_data = [
        'logo' => [
            'url' => $CFG->wwwroot . '/',
            'title' => 'Kodeit Learning'
        ],
        'user' => [
            'name' => fullname($USER),
            'email' => $USER->email,
            'avatar' => $user_avatar,
            'role' => $user_role
        ],
        'navigation' => [
            [
                'title' => 'DASHBOARD',
                'items' => [
                    [
                        'name' => 'Dashboard',
                        'icon' => 'fa-home',
                        'url' => $CFG->wwwroot . '/my/',
                        'active' => (strpos($current_url, '/my/') !== false && strpos($current_url, '/my/courses.php') === false),
                        'badge' => null
                    ],
                    [
                        'name' => 'My Courses',
                        'icon' => 'fa-book',
                        'url' => $CFG->wwwroot . '/my/courses.php',
                        'active' => (strpos($current_url, '/my/courses.php') !== false),
                        'badge' => null
                    ],
                    [
                        'name' => 'Community',
                        'icon' => 'fa-users',
                        'url' => $CFG->wwwroot . '/user/index.php',
                        'active' => (strpos($current_url, '/user/') !== false),
                        'badge' => null
                    ],
                    [
                        'name' => 'Enrollments',
                        'icon' => 'fa-chart-bar',
                        'url' => $CFG->wwwroot . '/enrol/index.php',
                        'active' => (strpos($current_url, '/enrol/') !== false),
                        'badge' => null
                    ]
                ]
            ],
            [
                'title' => 'TEACHERS',
                'items' => [
                    [
                        'name' => 'Teachers',
                        'icon' => 'fa-chalkboard-teacher',
                        'url' => $CFG->wwwroot . '/user/index.php?roleid=3',
                        'active' => false,
                        'badge' => null
                    ],
                    [
                        'name' => 'Master Trainers',
                        'icon' => 'fa-graduation-cap',
                        'url' => $CFG->wwwroot . '/user/index.php?roleid=4',
                        'active' => false,
                        'badge' => null
                    ]
                ]
            ],
            [
                'title' => 'COURSES & PROGRAMS',
                'items' => [
                    [
                        'name' => 'All Courses',
                        'icon' => 'fa-book-open',
                        'url' => $CFG->wwwroot . '/course/index.php',
                        'active' => (strpos($current_url, '/course/index.php') !== false),
                        'badge' => null
                    ],
                    [
                        'name' => 'Course Categories',
                        'icon' => 'fa-folder',
                        'url' => $CFG->wwwroot . '/course/index.php?categoryid=0',
                        'active' => (strpos($current_url, '/course/index.php') !== false && strpos($current_url, 'categoryid') !== false),
                        'badge' => null
                    ],
                    [
                        'name' => 'Certifications',
                        'icon' => 'fa-certificate',
                        'url' => $CFG->wwwroot . '/badges/index.php',
                        'active' => (strpos($current_url, '/badges/') !== false),
                        'badge' => null
                    ],
                    [
                        'name' => 'Assessments',
                        'icon' => 'fa-bullseye',
                        'url' => $CFG->wwwroot . '/mod/quiz/index.php',
                        'active' => (strpos($current_url, '/mod/quiz/') !== false),
                        'badge' => null
                    ],
                    [
                        'name' => 'Schools',
                        'icon' => 'fa-school',
                        'url' => $CFG->wwwroot . '/course/index.php?categoryid=1',
                        'active' => false,
                        'badge' => null
                    ]
                ]
            ],
            [
                'title' => 'INSIGHTS',
                'items' => [
                    [
                        'name' => 'Analytics',
                        'icon' => 'fa-chart-bar',
                        'url' => $CFG->wwwroot . '/report/progress/index.php',
                        'active' => (strpos($current_url, '/report/') !== false),
                        'badge' => null
                    ],
                    [
                        'name' => 'Predictive Models',
                        'icon' => 'fa-brain',
                        'url' => $CFG->wwwroot . '/admin/reports.php',
                        'active' => false,
                        'badge' => null
                    ],
                    [
                        'name' => 'ROI Analysis',
                        'icon' => 'fa-chart-line',
                        'url' => $CFG->wwwroot . '/admin/reports.php',
                        'active' => false,
                        'badge' => null
                    ],
                    [
                        'name' => 'Reports',
                        'icon' => 'fa-file-alt',
                        'url' => $CFG->wwwroot . '/admin/reports.php',
                        'active' => false,
                        'badge' => null
                    ],
                    [
                        'name' => 'Analytics Dashboard',
                        'icon' => 'fa-chart-pie',
                        'url' => $CFG->wwwroot . '/admin/reports.php',
                        'active' => false,
                        'badge' => null
                    ]
                ]
            ],
            [
                'title' => 'SETTINGS',
                'items' => [
                    [
                        'name' => 'System Settings',
                        'icon' => 'fa-cog',
                        'url' => $CFG->wwwroot . '/admin/settings.php',
                        'active' => $is_specific_admin_page($current_url, '/admin/settings.php'),
                        'badge' => null
                    ],
                    [
                        'name' => 'User Management',
                        'icon' => 'fa-users-cog',
                        'url' => $CFG->wwwroot . '/admin/user.php',
                        'active' => $is_specific_admin_page($current_url, '/admin/user.php'),
                        'badge' => null
                    ],
                    [
                        'name' => 'Site Administration',
                        'icon' => 'fa-tools',
                        'url' => $CFG->wwwroot . '/admin/',
                        'active' => ($is_admin_page($current_url) && 
                                   !$is_specific_admin_page($current_url, '/admin/settings.php') && 
                                   !$is_specific_admin_page($current_url, '/admin/user.php')),
                        'badge' => null
                    ]
                ]
            ]
        ]
    ];
    
    return $sidebar_data;
}

/**
 * Render global sidebar navigation HTML
 *
 * @return string Rendered global sidebar HTML
 */
function theme_remui_kids_render_global_sidebar() {
    $sidebar_data = theme_remui_kids_get_global_sidebar_data();
    
    $html = '<div class="global-sidebar-navigation">';
    
    // Logo and Title
    $html .= '<div class="sidebar-header">';
    $html .= '<div class="sidebar-logo">';
    $html .= '<div class="logo-icon"><i class="fas fa-graduation-cap"></i></div>';
    $html .= '<h2 class="logo-title">' . $sidebar_data['logo']['title'] . '</h2>';
    $html .= '</div>';
    $html .= '</div>';
    
    // User Info
    $html .= '<div class="sidebar-user">';
    $html .= '<div class="user-avatar">';
    $html .= '<img src="' . $sidebar_data['user']['avatar'] . '" alt="User Avatar" class="avatar-image">';
    $html .= '</div>';
    $html .= '<div class="user-info">';
    $html .= '<h4 class="user-name">' . $sidebar_data['user']['name'] . '</h4>';
    $html .= '<p class="user-role">' . $sidebar_data['user']['role'] . '</p>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Navigation Sections
    $html .= '<div class="sidebar-navigation">';
    foreach ($sidebar_data['navigation'] as $section) {
        $html .= '<div class="nav-section">';
        $html .= '<h6 class="nav-section-title">' . $section['title'] . '</h6>';
        $html .= '<ul class="nav-items">';
        
        foreach ($section['items'] as $item) {
            $active_class = $item['active'] ? ' active' : '';
            $badge_html = $item['badge'] ? '<span class="nav-badge">' . $item['badge'] . '</span>' : '';
            
            $html .= '<li class="nav-item' . $active_class . '">';
            $html .= '<a href="' . $item['url'] . '" class="nav-link">';
            $html .= '<i class="fas ' . $item['icon'] . ' nav-icon"></i>';
            $html .= '<span class="nav-text">' . $item['name'] . '</span>';
            $html .= $badge_html;
            $html .= '</a>';
            $html .= '</li>';
        }
        
        $html .= '</ul>';
        $html .= '</div>';
    }
    $html .= '</div>';
    
    $html .= '</div>';
    
    return $html;
}
