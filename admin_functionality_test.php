<?php
// Comprehensive Admin Functionality Test
require_once('../../config.php');

// Check if user is admin
require_login();
if (!is_siteadmin()) {
    die('Admin access required');
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/theme/remui_kids/admin_functionality_test.php');
$PAGE->set_title('Admin Functionality Test');
$PAGE->set_heading('Admin Functionality Test');

echo $OUTPUT->header();

echo '<h2>🔍 Admin Functionality Test</h2>';

echo '<div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;">';
echo '<h3>Current Status Check:</h3>';

// Test 1: Admin Navigation Display
echo '<h4>1. Admin Navigation Display:</h4>';
$adminroot = admin_get_root();
if ($adminroot) {
    echo '<p style="color: green;">✅ Admin root loaded successfully</p>';
    $children = $adminroot->children;
    if (!empty($children)) {
        echo '<p style="color: green;">✅ Admin tree has ' . count($children) . ' children</p>';
    } else {
        echo '<p style="color: red;">❌ Admin tree has no children</p>';
    }
} else {
    echo '<p style="color: red;">❌ Admin root not loaded</p>';
}

// Test 2: Navigation Blocks
echo '<h4>2. Navigation Blocks:</h4>';
$blocks = $PAGE->blocks->get_blocks_for_region('side-pre');
if (!empty($blocks)) {
    echo '<p style="color: green;">✅ Found ' . count($blocks) . ' blocks in side-pre region</p>';
} else {
    echo '<p style="color: red;">❌ No blocks found in side-pre region</p>';
}

// Test 3: Settings Navigation
echo '<h4>3. Settings Navigation:</h4>';
$settingsnav = $PAGE->settingsnav;
if ($settingsnav) {
    echo '<p style="color: green;">✅ Settings navigation loaded</p>';
    $adminnode = $settingsnav->find('root', navigation_node::TYPE_SITE_ADMIN);
    if ($adminnode) {
        echo '<p style="color: green;">✅ Admin navigation node found</p>';
    } else {
        echo '<p style="color: red;">❌ Admin navigation node not found</p>';
    }
} else {
    echo '<p style="color: red;">❌ Settings navigation not loaded</p>';
}

echo '</div>';

echo '<h3>🧪 Specific Functionality Tests:</h3>';

echo '<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin: 20px 0;">';

// Test Admin Home
echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h4>🏠 Admin Home</h4>';
echo '<p>Test the main admin dashboard</p>';
echo '<a href="/admin/" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Admin Home</a>';
echo '</div>';

// Test Site Settings
echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h4>⚙️ Site Settings</h4>';
echo '<p>Test site configuration</p>';
echo '<a href="/admin/settings.php" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Site Settings</a>';
echo '</div>';

// Test User Management
echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h4>👥 User Management</h4>';
echo '<p>Test user administration</p>';
echo '<a href="/admin/user.php" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to User Management</a>';
echo '</div>';

// Test Anchor Links
echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h4>🔗 Anchor Links Test</h4>';
echo '<p>Test the specific anchor link you mentioned</p>';
echo '<a href="/admin/search.php#linkdevelopment" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Test #linkdevelopment</a>';
echo '</div>';

// Test Course Management
echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h4>📚 Course Management</h4>';
echo '<p>Test course administration</p>';
echo '<a href="/admin/course/index.php" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Course Management</a>';
echo '</div>';

// Test Plugins
echo '<div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">';
echo '<h4>🧩 Plugins</h4>';
echo '<p>Test plugin management</p>';
echo '<a href="/admin/plugins.php" style="display: inline-block; padding: 10px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">Go to Plugins</a>';
echo '</div>';

echo '</div>';

echo '<h3>📋 Test Instructions:</h3>';
echo '<div style="background: #e8f5e8; padding: 20px; border-radius: 10px; border-left: 4px solid #28a745;">';
echo '<ol>';
echo '<li><strong>Click each test button above</strong> to verify functionality</li>';
echo '<li><strong>Check if pages load correctly</strong> and navigation is visible</li>';
echo '<li><strong>Test the anchor link</strong> to see if it scrolls to the correct section</li>';
echo '<li><strong>Report which specific functionality</strong> is not working</li>';
echo '</ol>';
echo '</div>';

echo '<h3>🔧 Debug Information:</h3>';
echo '<div style="background: #f8f9fa; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 12px;">';
echo '<p><strong>Current URL:</strong> ' . $PAGE->url . '</p>';
echo '<p><strong>Page Layout:</strong> ' . $PAGE->pagelayout . '</p>';
echo '<p><strong>Page Type:</strong> ' . $PAGE->pagetype . '</p>';
echo '<p><strong>Theme:</strong> ' . $PAGE->theme->name . '</p>';
echo '<p><strong>Parent Theme:</strong> ' . implode(', ', $PAGE->theme->parents) . '</p>';
echo '</div>';

echo $OUTPUT->footer();
?>
