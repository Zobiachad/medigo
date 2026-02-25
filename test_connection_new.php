<?php
try {
    // Use your updated database connection details
    $conn = new PDO("mysql:host=localhost;dbname=medigo", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connection successful!";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
