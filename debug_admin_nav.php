<?php
// Debug admin navigation - temporary file for testing
require_once('../../config.php');

// Check if user is admin
require_login();
if (!is_siteadmin()) {
    die('Admin access required');
}

echo "<h2>Admin Navigation Debug</h2>";

// Check if admin tree is loaded
echo "<h3>Admin Tree Status:</h3>";
if (class_exists('navigation_node')) {
    echo "✓ navigation_node class exists<br>";
    
    // Try to get admin tree
    try {
        $adminroot = admin_get_root();
        echo "✓ admin_get_root() works<br>";
        echo "Admin root class: " . get_class($adminroot) . "<br>";
    } catch (Exception $e) {
        echo "✗ admin_get_root() failed: " . $e->getMessage() . "<br>";
    }
} else {
    echo "✗ navigation_node class not found<br>";
}

// Check current page
echo "<h3>Current Page Info:</h3>";
echo "Page type: " . $PAGE->pagetype . "<br>";
echo "Page layout: " . $PAGE->pagelayout . "<br>";
echo "Page URL: " . $PAGE->url->out() . "<br>";

// Check if admin navigation block exists
echo "<h3>Admin Navigation Block:</h3>";
$blocks = $PAGE->blocks->get_blocks_for_region('side-pre');
if (!empty($blocks)) {
    echo "✓ Blocks found in side-pre region:<br>";
    foreach ($blocks as $block) {
        echo "- " . $block->title . " (class: " . get_class($block) . ")<br>";
    }
} else {
    echo "✗ No blocks found in side-pre region<br>";
}

// Check admin navigation specifically
echo "<h3>Admin Navigation Check:</h3>";
$adminnav = $PAGE->blocks->get_blocks_for_region('side-pre');
$found_admin_nav = false;
foreach ($adminnav as $block) {
    if (strpos(get_class($block), 'navigation') !== false) {
        $found_admin_nav = true;
        echo "✓ Admin navigation block found: " . get_class($block) . "<br>";
        break;
    }
}

if (!$found_admin_nav) {
    echo "✗ Admin navigation block not found<br>";
}

echo "<h3>Test Complete</h3>";
echo "<p><a href='/admin/'>Go to Admin</a></p>";
?>
