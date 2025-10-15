<?php
$host = "localhost"; // or your server
$user = "root";
$password = ""; // your MySQL password
$dbname = "re"; // your database name

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$license = $_POST['license'];
$aadhar = $_POST['aadhar'];
$dob = $_POST['dob'];
$address = $_POST['address'];

// Check if user exists
$check = $conn->prepare("SELECT * FROM car_rental_users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "Email already registered!";
} else {
    $stmt = $conn->prepare("INSERT INTO car_rental_users (fullname, email, phone, password, license, aadhar, dob, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $fullname, $email, $phone, $password, $license, $aadhar, $dob, $address);

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

$conn->close();
?>
