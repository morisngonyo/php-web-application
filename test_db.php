<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "crud_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
echo "✅ Connected to database successfully!";

$result = $conn->query("SELECT * FROM users");
if ($result) {
    echo "<br>Found " . $result->num_rows . " users in database.";
} else {
    echo "<br>Query failed: " . $conn->error;
}
?>
