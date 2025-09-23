<?php
// Debug Admin Dashboard - Temporary file for testing
require_once('../../config.php');

// Check if user is admin
require_login();
if (!is_siteadmin()) {
    die('Admin access required');
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/theme/remui_kids/debug_admin_dashboard.php');
$PAGE->set_title('Debug Admin Dashboard');
$PAGE->set_heading('Debug Admin Dashboard');

echo $OUTPUT->header();

echo '<h2>Admin Dashboard Debug</h2>';

echo '<h3>Current Page Info:</h3>';
echo '<ul>';
echo '<li><strong>URL:</strong> ' . $PAGE->url . '</li>';
echo '<li><strong>Layout:</strong> ' . $PAGE->pagelayout . '</li>';
echo '<li><strong>Context:</strong> ' . $PAGE->context->get_context_name() . '</li>';
echo '<li><strong>Theme:</strong> ' . $PAGE->theme->name . '</li>';
echo '</ul>';

echo '<h3>Admin Navigation Test:</h3>';

// Test admin navigation
$adminroot = admin_get_root();
if ($adminroot) {
    echo '<p style="color: green;">✓ Admin root loaded successfully</p>';
    
    // Get children
    $children = $adminroot->children;
    if (!empty($children)) {
        echo '<p style="color: green;">✓ Admin tree has ' . count($children) . ' children</p>';
        echo '<ul>';
        foreach ($children as $child) {
            echo '<li><a href="' . $child->action . '">' . $child->text . '</a> (' . $child->key . ')</li>';
        }
        echo '</ul>';
    } else {
        echo '<p style="color: red;">✗ Admin tree has no children</p>';
    }
} else {
    echo '<p style="color: red;">✗ Admin root not loaded</p>';
}

echo '<h3>Navigation Blocks Test:</h3>';

// Check navigation blocks
$blocks = $PAGE->blocks->get_blocks_for_region('side-pre');
if (!empty($blocks)) {
    echo '<p style="color: green;">✓ Found ' . count($blocks) . ' blocks in side-pre region</p>';
    foreach ($blocks as $block) {
        echo '<p>Block: ' . $block->title . ' (Type: ' . $block->blockname . ')</p>';
    }
} else {
    echo '<p style="color: red;">✗ No blocks found in side-pre region</p>';
}

echo '<h3>Settings Navigation Test:</h3>';

// Check settings navigation
$settingsnav = $PAGE->settingsnav;
if ($settingsnav) {
    echo '<p style="color: green;">✓ Settings navigation loaded</p>';
    
    $adminnode = $settingsnav->find('root', navigation_node::TYPE_SITE_ADMIN);
    if ($adminnode) {
        echo '<p style="color: green;">✓ Admin navigation node found</p>';
        echo '<p>Admin node text: ' . $adminnode->text . '</p>';
        echo '<p>Admin node action: ' . $adminnode->action . '</p>';
    } else {
        echo '<p style="color: red;">✗ Admin navigation node not found</p>';
    }
} else {
    echo '<p style="color: red;">✗ Settings navigation not loaded</p>';
}

echo '<h3>Quick Admin Links:</h3>';
echo '<div style="display: flex; gap: 10px; flex-wrap: wrap;">';
echo '<a href="/admin/" style="display: inline-block; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Admin Home</a>';
echo '<a href="/admin/settings.php" style="display: inline-block; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Site Settings</a>';
echo '<a href="/admin/user.php" style="display: inline-block; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">User Management</a>';
echo '<a href="/admin/course/index.php" style="display: inline-block; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Course Management</a>';
echo '<a href="/admin/plugins.php" style="display: inline-block; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Plugins</a>';
echo '<a href="/admin/reports.php" style="display: inline-block; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Reports</a>';
echo '</div>';

echo '<h3>Test Complete</h3>';
echo '<p>If you can see this page and the admin links above, the basic admin functionality is working.</p>';

echo $OUTPUT->footer();
?>
