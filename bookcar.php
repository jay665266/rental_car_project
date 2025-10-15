<?php
$servername = "localhost";
$username = "root"; // Change this if necessary
$password = ""; // Change this if necessary
$dbname = "car";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$car = $_POST['car'];
$pickup_date = $_POST['pickup_date'];
$return_date = $_POST['return_date'];
$location = $_POST['location'];

// Insert into database
$sql = "INSERT INTO bookings (fullname, email, phone, car, pickup_date, return_date, location) 
        VALUES ('$fullname', '$email', '$phone', '$car', '$pickup_date', '$return_date', '$location')";

if ($conn->query($sql) === TRUE) {
    echo "Booking successful!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
