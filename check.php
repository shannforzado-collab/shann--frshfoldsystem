<?php
echo "<h1>PHP Configuration Check</h1>";
echo "PHP Version: " . phpversion() . "<br>";

// Check for password functions
if (function_exists('password_hash')) {
    echo "<p style='color:green'>✅ password_hash() exists</p>";
} else {
    echo "<p style='color:red'>❌ password_hash() does NOT exist. Please upgrade PHP to 5.5+ or enable password_compat</p>";
}

if (function_exists('password_verify')) {
    echo "<p style='color:green'>✅ password_verify() exists</p>";
} else {
    echo "<p style='color:red'>❌ password_verify() does NOT exist</p>";
}

// List loaded extensions
echo "<h3>Loaded Extensions:</h3>";
echo "<ul>";
$extensions = get_loaded_extensions();
sort($extensions);
foreach ($extensions as $ext) {
    echo "<li>$ext</li>";
}
echo "</ul>";
?>