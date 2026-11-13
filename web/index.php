<?php
$host = "db";
$user = "appuser";
$password = "localdevpassword";
$database = "appdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

echo "<h1>PHP + MySQL Docker Project</h1>";
echo "<h2>Database Connected Successfully!</h2>";

$conn->close();
?>
