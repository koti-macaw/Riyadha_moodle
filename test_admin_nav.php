<?php
// Test admin navigation - temporary file for testing
require_once('../../config.php');

// Check if user is admin
require_login();
if (!is_siteadmin()) {
    die('Admin access required');
}

$PAGE->set_context(context_system::instance());
$PAGE->set_url('/theme/remui_kids/test_admin_nav.php');
$PAGE->set_title('Test Admin Navigation');
$PAGE->set_heading('Test Admin Navigation');

echo $OUTPUT->header();

echo '<h2>Admin Navigation Test</h2>';

// Include our admin navigation helper
require_once('lib_admin_nav.php');

echo '<h3>Testing Admin Navigation Functions:</h3>';

// Test 1: Force admin navigation
echo '<h4>1. Force Admin Navigation:</h4>';
$admin_nav = theme_remui_kids_force_admin_navigation();
if (!empty($admin_nav)) {
    echo '<div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">';
    echo $admin_nav;
    echo '</div>';
} else {
    echo '<p style="color: red;">✗ Admin navigation not generated</p>';
}

// Test 2: Render admin navigation
echo '<h4>2. Render Admin Navigation:</h4>';
$admin_render = theme_remui_kids_render_admin_navigation();
if (!empty($admin_render)) {
    echo '<div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">';
    echo $admin_render;
    echo '</div>';
} else {
    echo '<p style="color: red;">✗ Admin navigation render failed</p>';
}

// Test 3: Check admin tree
echo '<h4>3. Admin Tree Check:</h4>';
try {
    $adminroot = admin_get_root();
    if ($adminroot) {
        echo '<p style="color: green;">✓ Admin root loaded successfully</p>';
        echo '<p>Admin root class: ' . get_class($adminroot) . '</p>';
        
        // Get children
        $children = $adminroot->children;
        if (!empty($children)) {
            echo '<p style="color: green;">✓ Admin tree has ' . count($children) . ' children</p>';
            echo '<ul>';
            foreach ($children as $child) {
                echo '<li>' . $child->text . ' (' . $child->key . ')</li>';
            }
            echo '</ul>';
        } else {
            echo '<p style="color: red;">✗ Admin tree has no children</p>';
        }
    } else {
        echo '<p style="color: red;">✗ Admin root not loaded</p>';
    }
} catch (Exception $e) {
    echo '<p style="color: red;">✗ Error loading admin root: ' . $e->getMessage() . '</p>';
}

// Test 4: Check navigation
echo '<h4>4. Navigation Check:</h4>';
$settingsnav = $PAGE->settingsnav;
if ($settingsnav) {
    echo '<p style="color: green;">✓ Settings navigation loaded</p>';
    
    $adminnode = $settingsnav->find('root', navigation_node::TYPE_SITE_ADMIN);
    if ($adminnode) {
        echo '<p style="color: green;">✓ Admin navigation node found</p>';
        echo '<p>Admin node text: ' . $adminnode->text . '</p>';
    } else {
        echo '<p style="color: red;">✗ Admin navigation node not found</p>';
    }
} else {
    echo '<p style="color: red;">✗ Settings navigation not loaded</p>';
}

echo '<h3>Test Complete</h3>';
echo '<p><a href="/admin/" style="display: inline-block; padding: 10px; background: #FF6B35; color: white; text-decoration: none; border-radius: 5px;">Go to Admin</a></p>';

echo $OUTPUT->footer();
?>
