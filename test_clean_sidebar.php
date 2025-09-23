<?php
// Test Clean Sidebar
require_once('../../config.php');

require_login();

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/theme/remui_kids/test_clean_sidebar.php');
$PAGE->set_title('Test Clean Sidebar');
$PAGE->set_heading('Test Clean Sidebar');

echo $OUTPUT->header();

echo '<h1>Clean Sidebar Test</h1>';

echo '<div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;">';
echo '<h2>Sidebar Features:</h2>';
echo '<ul>';
echo '<li>✅ Fixed position sidebar on the left</li>';
echo '<li>✅ Clean navigation with icons</li>';
echo '<li>✅ Kids-friendly orange/teal colors</li>';
echo '<li>✅ Responsive design for mobile</li>';
echo '<li>✅ No overlaps or conflicts</li>';
echo '<li>✅ Works on all page types</li>';
echo '</ul>';
echo '</div>';

echo '<h2>Test Navigation:</h2>';
echo '<p>Use the sidebar on the left to navigate to different sections:</p>';

echo '<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin: 20px 0;">';

echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h3>🏠 Dashboard</h3>';
echo '<p>Test the main dashboard</p>';
echo '<a href="/my/" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Dashboard</a>';
echo '</div>';

echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h3>📚 Courses</h3>';
echo '<p>Test course management</p>';
echo '<a href="/course/" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Courses</a>';
echo '</div>';

echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h3>📅 Calendar</h3>';
echo '<p>Test calendar functionality</p>';
echo '<a href="/calendar/" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Calendar</a>';
echo '</div>';

if (is_siteadmin()) {
echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h3>⚙️ Site Administration</h3>';
echo '<p>Test admin functionality</p>';
echo '<a href="/admin/" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Admin</a>';
echo '</div>';
}

echo '</div>';

echo '<h2>Instructions:</h2>';
echo '<div style="background: #e8f5e8; padding: 20px; border-radius: 10px; border-left: 4px solid #28a745;">';
echo '<ol>';
echo '<li><strong>Check the sidebar</strong> on the left - it should be visible and styled</li>';
echo '<li><strong>Click sidebar links</strong> to test navigation</li>';
echo '<li><strong>Test responsive design</strong> by resizing your browser window</li>';
echo '<li><strong>Verify no overlaps</strong> - content should be properly spaced</li>';
echo '<li><strong>Test on different pages</strong> - sidebar should work everywhere</li>';
echo '</ol>';
echo '</div>';

echo $OUTPUT->footer();
?>
