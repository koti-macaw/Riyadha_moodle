<?php
// Final Admin Test - Temporary file for testing
require_once('../../config.php');

// Check if user is admin
require_login();
if (!is_siteadmin()) {
    die('Admin access required');
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/theme/remui_kids/test_admin_final.php');
$PAGE->set_title('Final Admin Test');
$PAGE->set_heading('Final Admin Test');

echo $OUTPUT->header();

echo '<h2>Final Admin Navigation Test</h2>';

echo '<h3>Theme Information:</h3>';
echo '<ul>';
echo '<li><strong>Current Theme:</strong> ' . $PAGE->theme->name . '</li>';
echo '<li><strong>Parent Theme:</strong> ' . implode(', ', $PAGE->theme->parents) . '</li>';
echo '<li><strong>Page Layout:</strong> ' . $PAGE->pagelayout . '</li>';
echo '<li><strong>Page Type:</strong> ' . $PAGE->pagetype . '</li>';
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
        echo '<div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 10px 0;">';
        echo '<h4>Admin Navigation Tree:</h4>';
        echo '<ul>';
        foreach ($children as $child) {
            echo '<li><a href="' . $child->action . '" style="color: #FF6B35; text-decoration: none;">' . $child->text . '</a> (' . $child->key . ')</li>';
        }
        echo '</ul>';
        echo '</div>';
    } else {
        echo '<p style="color: red;">✗ Admin tree has no children</p>';
    }
} else {
    echo '<p style="color: red;">✗ Admin root not loaded</p>';
}

echo '<h3>Quick Admin Access:</h3>';
echo '<div style="display: flex; gap: 10px; flex-wrap: wrap; margin: 20px 0;">';
echo '<a href="/admin/" style="display: inline-block; padding: 12px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">🏠 Admin Home</a>';
echo '<a href="/admin/settings.php" style="display: inline-block; padding: 12px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">⚙️ Site Settings</a>';
echo '<a href="/admin/user.php" style="display: inline-block; padding: 12px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">👥 User Management</a>';
echo '<a href="/admin/course/index.php" style="display: inline-block; padding: 12px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">📚 Course Management</a>';
echo '<a href="/admin/plugins.php" style="display: inline-block; padding: 12px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">🧩 Plugins</a>';
echo '<a href="/admin/reports.php" style="display: inline-block; padding: 12px 20px; background: linear-gradient(135deg, #FF6B35, #FF8C42); color: white; text-decoration: none; border-radius: 8px; font-weight: bold;">📊 Reports</a>';
echo '</div>';

echo '<h3>Test Results:</h3>';
echo '<div style="background: #e8f5e8; padding: 15px; border-radius: 8px; border-left: 4px solid #28a745;">';
echo '<p><strong>✅ If you can see this page and the admin links above, the basic admin functionality is working.</strong></p>';
echo '<p><strong>✅ If the admin navigation tree shows above, the admin system is properly loaded.</strong></p>';
echo '<p><strong>✅ Try clicking the admin links above to test navigation.</strong></p>';
echo '</div>';

echo '<h3>Next Steps:</h3>';
echo '<ol>';
echo '<li>Click on "Admin Home" above to test the main admin page</li>';
echo '<li>Check if the admin navigation sidebar appears on the admin page</li>';
echo '<li>If navigation is visible, the issue is resolved!</li>';
echo '<li>If navigation is still not visible, we need to investigate further</li>';
echo '</ol>';

echo $OUTPUT->footer();
?>
