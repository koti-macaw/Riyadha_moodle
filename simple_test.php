<?php
// Simple Admin Test
require_once('../../config.php');

require_login();
if (!is_siteadmin()) {
    die('Admin access required');
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/theme/remui_kids/simple_test.php');
$PAGE->set_title('Simple Admin Test');
$PAGE->set_heading('Simple Admin Test');

echo $OUTPUT->header();

echo '<h1>Simple Admin Test</h1>';

echo '<div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;">';
echo '<h2>Test Results:</h2>';

// Test admin navigation
$adminroot = admin_get_root();
if ($adminroot) {
    echo '<p style="color: green;">✅ Admin root loaded</p>';
    $children = $adminroot->children;
    if (!empty($children)) {
        echo '<p style="color: green;">✅ Admin tree has ' . count($children) . ' children</p>';
    } else {
        echo '<p style="color: red;">❌ Admin tree has no children</p>';
    }
} else {
    echo '<p style="color: red;">❌ Admin root not loaded</p>';
}

echo '</div>';

echo '<h2>Quick Admin Links:</h2>';
echo '<div style="display: flex; gap: 10px; flex-wrap: wrap;">';
echo '<a href="/admin/" style="padding: 10px 20px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Admin Home</a>';
echo '<a href="/admin/settings.php" style="padding: 10px 20px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Site Settings</a>';
echo '<a href="/admin/user.php" style="padding: 10px 20px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">User Management</a>';
echo '<a href="/admin/search.php#linkdevelopment" style="padding: 10px 20px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Test #linkdevelopment</a>';
echo '</div>';

echo '<h2>Instructions:</h2>';
echo '<ol>';
echo '<li>Click the links above to test admin functionality</li>';
echo '<li>Check if admin navigation is visible on each page</li>';
echo '<li>Test if anchor links work properly</li>';
echo '</ol>';

echo $OUTPUT->footer();
?>
