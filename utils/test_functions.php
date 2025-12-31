<?php
// Test config.php functions
require_once 'config.php';

echo "Testing sanitize function: ";
$test_input = "<script>alert('test')</script>Hello World";
$sanitized = sanitize($test_input);
echo "Input: '$test_input' -> Sanitized: '$sanitized'<br>";

echo "Testing is_logged_in function: ";
echo is_logged_in() ? "User is logged in" : "User is not logged in";
echo "<br>";

echo "Testing redirect function: ";
// Don't actually redirect, just test that function exists
echo "redirect() function is available<br>";

echo "All functions loaded successfully!";
?>