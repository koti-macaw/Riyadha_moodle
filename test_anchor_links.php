<?php
// Test anchor links - temporary file for testing
require_once('../../config.php');

// Check if user is admin
require_login();
if (!is_siteadmin()) {
    die('Admin access required');
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/theme/remui_kids/test_anchor_links.php');
$PAGE->set_title('Test Anchor Links');
$PAGE->set_heading('Test Anchor Links');

echo $OUTPUT->header();

echo '<h2>Anchor Links Test Page</h2>';

// Create test anchor elements
echo '<div id="linkdevelopment" style="background: #f0f0f0; padding: 20px; margin: 20px 0; border-radius: 8px;">';
echo '<h3>Development Section</h3>';
echo '<p>This is the development section that should be targeted by the anchor link.</p>';
echo '</div>';

echo '<div id="linksettings" style="background: #e0f0ff; padding: 20px; margin: 20px 0; border-radius: 8px;">';
echo '<h3>Settings Section</h3>';
echo '<p>This is the settings section for testing anchor links.</p>';
echo '</div>';

echo '<div id="linkusers" style="background: #ffe0e0; padding: 20px; margin: 20px 0; border-radius: 8px;">';
echo '<h3>Users Section</h3>';
echo '<p>This is the users section for testing anchor links.</p>';
echo '</div>';

echo '<div id="linkcourses" style="background: #e0ffe0; padding: 20px; margin: 20px 0; border-radius: 8px;">';
echo '<h3>Courses Section</h3>';
echo '<p>This is the courses section for testing anchor links.</p>';
echo '</div>';

// Test links
echo '<h3>Test Links:</h3>';
echo '<p><a href="#linkdevelopment" style="display: inline-block; margin: 10px; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Go to Development</a></p>';
echo '<p><a href="#linksettings" style="display: inline-block; margin: 10px; padding: 10px; background: #4ECDC4; color: white; text-decoration: none; border-radius: 5px;">Go to Settings</a></p>';
echo '<p><a href="#linkusers" style="display: inline-block; margin: 10px; padding: 10px; background: #96CEB4; color: white; text-decoration: none; border-radius: 5px;">Go to Users</a></p>';
echo '<p><a href="#linkcourses" style="display: inline-block; margin: 10px; padding: 10px; background: #45B7D1; color: white; text-decoration: none; border-radius: 5px;">Go to Courses</a></p>';

echo '<h3>Admin Navigation Test:</h3>';
echo '<p><a href="/admin/search.php#linkdevelopment" style="display: inline-block; margin: 10px; padding: 10px; background: #DDA0DD; color: white; text-decoration: none; border-radius: 5px;">Test Admin Search with Anchor</a></p>';

echo '<h3>Instructions:</h3>';
echo '<ol>';
echo '<li>Click on the test links above to see if anchor navigation works</li>';
echo '<li>Try the admin search link to test the specific issue</li>';
echo '<li>Check if the page scrolls to the correct section</li>';
echo '<li>Verify that the target section is highlighted briefly</li>';
echo '</ol>';

echo $OUTPUT->footer();
?>
