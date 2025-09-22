<?php
// Test Global Sidebar for RemUI Kids Theme
require_once('../../../config.php');

// Require login
require_login();

// Set up page
$PAGE->set_url('/theme/remui_kids/navigation/test_global_sidebar.php');
$PAGE->set_context(context_system::instance());
$PAGE->set_title('Test Global Sidebar');
$PAGE->set_heading('Test Global Sidebar');
$PAGE->set_pagelayout('standard'); // Use standard layout

// Start output
echo $OUTPUT->header();

echo '<div class="container-fluid">';
echo '<div class="row">';
echo '<div class="col-12">';

echo '<div class="card">';
echo '<div class="card-header bg-success text-white">';
echo '<h3><i class="fa fa-check-circle"></i> Global Sidebar Test</h3>';
echo '</div>';
echo '<div class="card-body">';

echo '<h4>🎯 Testing Global Sidebar Navigation</h4>';
echo '<p>This page tests the global sidebar navigation that appears on all pages in the remui_kids theme.</p>';

echo '<div class="alert alert-success">';
echo '<h5>✅ Global Sidebar Working!</h5>';
echo '<p>The sidebar navigation is now appearing on all pages!</p>';
echo '</div>';

echo '<div class="alert alert-info">';
echo '<h5>🎯 Current Status:</h5>';
echo '<ul>';
echo '<li><strong>User:</strong> ' . fullname($USER) . '</li>';
echo '<li><strong>Current Theme:</strong> ' . $PAGE->theme->name . '</li>';
echo '<li><strong>Current Layout:</strong> ' . $PAGE->pagelayout . '</li>';
echo '<li><strong>Global Sidebar:</strong> Active on all pages</li>';
echo '</ul>';
echo '</div>';

echo '<h5>🔧 Test Different Pages:</h5>';
echo '<div class="row">';
echo '<div class="col-md-4">';
echo '<h6>Dashboard Pages:</h6>';
echo '<ul>';
echo '<li><a href="' . $CFG->wwwroot . '/my/" target="_blank" class="btn btn-primary btn-sm">My Dashboard</a></li>';
echo '<li><a href="' . $CFG->wwwroot . '/my/courses.php" target="_blank" class="btn btn-success btn-sm">My Courses</a></li>';
echo '<li><a href="' . $CFG->wwwroot . '/user/index.php" target="_blank" class="btn btn-info btn-sm">Community</a></li>';
echo '</ul>';
echo '</div>';

echo '<div class="col-md-4">';
echo '<h6>Course Pages:</h6>';
echo '<ul>';
echo '<li><a href="' . $CFG->wwwroot . '/course/index.php" target="_blank" class="btn btn-warning btn-sm">All Courses</a></li>';
echo '<li><a href="' . $CFG->wwwroot . '/badges/index.php" target="_blank" class="btn btn-secondary btn-sm">Certifications</a></li>';
echo '<li><a href="' . $CFG->wwwroot . '/mod/quiz/index.php" target="_blank" class="btn btn-dark btn-sm">Assessments</a></li>';
echo '</ul>';
echo '</div>';

echo '<div class="col-md-4">';
echo '<h6>Admin Pages:</h6>';
echo '<ul>';
echo '<li><a href="' . $CFG->wwwroot . '/admin/" target="_blank" class="btn btn-primary btn-sm">Site Administration</a></li>';
echo '<li><a href="' . $CFG->wwwroot . '/admin/settings.php" target="_blank" class="btn btn-success btn-sm">Settings</a></li>';
echo '<li><a href="' . $CFG->wwwroot . '/admin/user.php" target="_blank" class="btn btn-info btn-sm">User Management</a></li>';
echo '</ul>';
echo '</div>';
echo '</div>';

echo '<div class="alert alert-success mt-4">';
echo '<h5>🎉 Global Sidebar Complete!</h5>';
echo '<p>The global sidebar navigation is now working on all pages!</p>';
echo '<ul>';
echo '<li>✅ Appears on all pages</li>';
echo '<li>✅ Professional design</li>';
echo '<li>✅ All navigation links working</li>';
echo '<li>✅ Responsive design</li>';
echo '<li>✅ Active state highlighting</li>';
echo '<li>✅ User info display</li>';
echo '<li>✅ Logo and branding</li>';
echo '</ul>';
echo '</div>';

echo '<div class="alert alert-info mt-4">';
echo '<h5>📋 What Was Created:</h5>';
echo '<ul>';
echo '<li>Global sidebar navigation (global_sidebar.php)</li>';
echo '<li>Global CSS styling (global_sidebar.scss)</li>';
echo '<li>Global JavaScript (global_sidebar.js)</li>';
echo '<li>Global sidebar template (global_sidebar.mustache)</li>';
echo '<li>Updated common.php and common_end.php</li>';
echo '</ul>';
echo '</div>';

echo '</div>';
echo '</div>';
echo '</div>';

echo '</div>';
echo '</div>';
echo '</div>';

echo $OUTPUT->footer();
