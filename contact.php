<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";      // change if using a different host
$user = "root";           // your DB username
$pass = "";               // your DB password
$db   = "cn"; // your DB name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check if POST data is set
if (isset($_POST['name'], $_POST['email'], $_POST['message'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $message = $_POST['message'];

  $sql = "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)";
  $stmt = $conn->prepare($sql);

  if ($stmt) {
    $stmt->bind_param("sss", $name, $email, $message);
    if ($stmt->execute()) {
      echo "success";
    } else {
      echo "Error executing: " . $stmt->error;
    }
    $stmt->close();
  } else {
    echo "Error preparing statement: " . $conn->error;
  }
} else {
  echo "Missing fields!";
}

$conn->close();
?>
