<?php
$mysqli = new mysqli("localhost", "root", "", "success");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Connected successfully\n";

$result = $mysqli->query("SHOW TABLES");
echo "Tables in database:\n";
while ($row = $result->fetch_array()) {
    echo $row[0] . "\n";
}

// Fetch wp_options to see siteurl and home
$result = $mysqli->query("SELECT option_name, option_value FROM wpf4_options WHERE option_name IN ('siteurl', 'home')");
if ($result) {
    echo "Options:\n";
    while ($row = $result->fetch_assoc()) {
        echo $row['option_name'] . " = " . $row['option_value'] . "\n";
    }
} else {
    echo "Query error: " . $mysqli->error;
}

$mysqli->close();
?>
