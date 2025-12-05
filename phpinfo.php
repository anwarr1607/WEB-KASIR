<?php
echo "<h2>PHP Info Test</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";

// Test HTML output
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Test</title>
</head>
<body>
    <h1>HTML Test</h1>
    <p>Jika Anda melihat ini dengan styling, PHP berfungsi normal.</p>
    <div style="background: green; color: white; padding: 10px;">
        ✅ HTML dan CSS berfungsi
    </div>
</body>
</html>