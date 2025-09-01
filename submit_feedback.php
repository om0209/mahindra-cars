<?php
// Establish database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "feedback";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form data
$firstname = $_POST['firstname'];
$middlename = $_POST['middlename'];
$lastname = $_POST['lastname'];
$bdate = $_POST['bdate'];
$gender = $_POST['gender'];
$message = $_POST['message'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$email = $_POST['email'];
$password = $_POST['password'];

// Insert data into database
$sql = "INSERT INTO feedback (firstname, middlename, lastname, bdate, gender, message, phone, address, email, password)
VALUES ('$firstname', '$middlename', '$lastname', '$bdate', '$gender', '$message', '$phone', '$address', '$email', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "Feedback submitted successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
