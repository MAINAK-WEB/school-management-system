<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli("localhost", "root", "", "school");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get form data
$name = $_POST['name'];
$class = $_POST['class'];
$roll_no = $_POST['roll_no'];
$dob = $_POST['dob'];
$address = $_POST['address'];
$guardian_name = $_POST['guardian_name'];
$admission_date = $_POST['admission_date'];
$attendance_status = $_POST['attendance_status'];

// Insert into database
$sql = "INSERT INTO students (name, class, roll_no, dob, address, guardian_name, admission_date, attendance_status) 
        VALUES ('$name', '$class', '$roll_no', '$dob', '$address', '$guardian_name', '$admission_date', '$attendance_status')";

if ($conn->query($sql) === TRUE) {
    
    header("Location: index.php");  // redirect to list
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>

