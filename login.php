<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "library_db";

// Connect to DB
$conn = new mysqli($servername, $db_username, $db_password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $name = $_POST['name'];
    $password = $_POST['password'];

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (email, name, password) VALUES ('$email', '$name', '$hashedPassword')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ User registered successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$conn->close();
?>
