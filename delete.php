<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if id is set
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    $sql = "DELETE FROM students WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: search.php?msg=deleted");
        exit();
    } else {
        header("Location: search.php?msg=error");
        exit();
    }
} else {
    header("Location: search.php?msg=invalid");
    exit();
}

$conn->close();
?>
