
<?php

// Test whether the PHP application file exists
if (file_exists("index.php")) {
    echo "TEST PASSED: index.php exists.\n";
} else {
    echo "TEST FAILED: index.php is missing.\n";
    exit(1);
}

// Test whether the PHP application contains the expected message
$content = file_get_contents("index.php");

if (strpos($content, "Welcome to PHP Continuous Integration!") !== false) {
    echo "TEST PASSED: Application message found.\n";
} else {
    echo "TEST FAILED: Application message not found.\n";
    exit(1);
}

echo "ALL TESTS PASSED!\n";

?>
