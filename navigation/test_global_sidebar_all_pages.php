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
 * Test Global Sidebar on All Pages
 * 
 * @package    theme_remui_kids
 * @copyright  2025 Kodeit
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
require_login();

$PAGE->set_url('/theme/remui_kids/navigation/test_global_sidebar_all_pages.php');
$PAGE->set_title('Global Sidebar Test - All Pages');
$PAGE->set_heading('Global Sidebar Test - All Pages');
$PAGE->set_pagelayout('standard');

echo $OUTPUT->header();

echo '<div class="container-fluid">';
echo '<div class="row">';
echo '<div class="col-12">';

echo '<h1>🌐 Global Sidebar Test - All Pages</h1>';
echo '<p class="lead">This page tests if the global sidebar appears on all types of pages.</p>';

echo '<div class="alert alert-info">';
echo '<h4>✅ Global Sidebar Status</h4>';
echo '<p>The global sidebar should be visible on the left side of this page.</p>';
echo '<p>If you can see the sidebar with "Kodeit Learning" logo and navigation items, it\'s working correctly!</p>';
echo '</div>';

echo '<div class="row">';
echo '<div class="col-md-6">';
echo '<h3>📋 Test Different Page Types</h3>';
echo '<p>Click these links to test the sidebar on different page types:</p>';

$test_pages = [
    'Dashboard' => '/my/',
    'My Courses' => '/my/courses.php',
    'All Courses' => '/course/index.php',
    'Site Administration' => '/admin/',
    'Admin Settings' => '/admin/settings.php',
    'User Management' => '/admin/user.php',
    'Reports' => '/admin/reports.php',
    'Course Categories' => '/course/index.php?categoryid=0',
    'Badges' => '/badges/index.php',
    'User Index' => '/user/index.php'
];

echo '<ul class="list-group">';
foreach ($test_pages as $name => $url) {
    $full_url = $CFG->wwwroot . $url;
    echo '<li class="list-group-item">';
    echo '<a href="' . $full_url . '" class="btn btn-outline-primary btn-sm" target="_blank">';
    echo '<i class="fas fa-external-link-alt"></i> Test ' . $name;
    echo '</a>';
    echo '</li>';
}
echo '</ul>';
echo '</div>';

echo '<div class="col-md-6">';
echo '<h3>🔧 Sidebar Features</h3>';
echo '<ul class="list-group">';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> Fixed position on left side</li>';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> Kodeit Learning logo and branding</li>';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> User avatar and role display</li>';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> Navigation sections (Dashboard, Teachers, Courses, etc.)</li>';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> Active state highlighting</li>';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> Responsive design (mobile-friendly)</li>';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> Smooth animations and hover effects</li>';
echo '<li class="list-group-item"><i class="fas fa-check text-success"></i> Toggle button for mobile devices</li>';
echo '</ul>';
echo '</div>';
echo '</div>';

echo '<div class="row mt-4">';
echo '<div class="col-12">';
echo '<h3>📱 Mobile Testing</h3>';
echo '<p>On mobile devices, the sidebar should:</p>';
echo '<ul>';
echo '<li>Be hidden by default</li>';
echo '<li>Show a toggle button (hamburger menu) in the top-left corner</li>';
echo '<li>Slide in from the left when toggled</li>';
echo '<li>Close when clicking outside or on a navigation link</li>';
echo '</ul>';
echo '</div>';
echo '</div>';

echo '<div class="row mt-4">';
echo '<div class="col-12">';
echo '<h3>🎨 Styling Features</h3>';
echo '<div class="row">';
echo '<div class="col-md-4">';
echo '<h5>Colors</h5>';
echo '<ul>';
echo '<li>Primary: #FF6B35 (Orange)</li>';
echo '<li>Secondary: #4ECDC4 (Teal)</li>';
echo '<li>Background: White to Light Gray gradient</li>';
echo '<li>Text: Dark Gray (#2c3e50)</li>';
echo '</ul>';
echo '</div>';
echo '<div class="col-md-4">';
echo '<h5>Effects</h5>';
echo '<ul>';
echo '<li>Box shadows for depth</li>';
echo '<li>Smooth transitions (0.3s ease)</li>';
echo '<li>Hover animations</li>';
echo '<li>Active state indicators</li>';
echo '</ul>';
echo '</div>';
echo '<div class="col-md-4">';
echo '<h5>Layout</h5>';
echo '<ul>';
echo '<li>280px width</li>';
echo '<li>Full height (100vh)</li>';
echo '<li>Fixed positioning</li>';
echo '<li>Z-index: 1000</li>';
echo '</ul>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</div>';

echo '</div>';
echo '</div>';
echo '</div>';

echo $OUTPUT->footer();
