<?php
require_once 'auth.php';

// This single function call protects the page.
protect_page();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Protected Page</title>
</head>
<body>
    <h1>Welcome!</h1>
    <p>This is a protected page. You can only see this if you are logged in.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
