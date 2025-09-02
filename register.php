<?php  
$servername = "localhost";  
$username = "root";  
$password = "";  
$dbname = "school";  

// Database connect  
$conn = new mysqli($servername, $username, $password, $dbname);  
if ($conn->connect_error) {  
    die("Connection failed: " . $conn->connect_error);  
}  

// যদি form submit হয়  
if ($_SERVER["REQUEST_METHOD"] == "POST") {  
    $name = $_POST['name'];  
    $email = $_POST['email'];  
    $phone = $_POST['phone'];  
    $class = $_POST['class'];  
    $roll_no = $_POST['roll_no'];  
    $dob = $_POST['dob'];  
    $address = $_POST['address'];  
    $guardian_name = $_POST['guardian_name'];  
    $admission_date = $_POST['admission_date'];  
    $attendance_status = $_POST['attendance_status'];  
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // password hash  

    // Photo upload  
    $photo = "";  
    if (!empty($_FILES['photo']['name'])) {  
        $target_dir = "uploads/";  
        if (!is_dir($target_dir)) {  
            mkdir($target_dir, 0777, true);  
        }  
        $photo = $target_dir . basename($_FILES["photo"]["name"]);  
        move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);  
    }  

    $sql = "INSERT INTO students (name, email, phone, photo, class, roll_no, dob, address, guardian_name, admission_date, attendance_status, password)  
            VALUES ('$name', '$email', '$phone', '$photo', '$class', '$roll_no', '$dob', '$address', '$guardian_name', '$admission_date', '$attendance_status', '$password')";  

    if ($conn->query($sql) === TRUE) {  
        echo "<script>alert('Student added successfully!'); window.location='add.php';</script>";  
    } else {  
        echo "Error: " . $conn->error;  
    }  
}  

$conn->close();  
?>  

<!DOCTYPE html>  
<html>  
<head>  
    <meta charset="UTF-8">  
    <title>Add Student</title>  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  
</head>  
<body>  
<div class="container mt-4">  
    <h2>Add New Student</h2>  
    <form method="POST" action="add.php" enctype="multipart/form-data">  

        <div class="mb-3">  
            <label>Name:</label>  
            <input type="text" name="name" class="form-control" required>  
        </div>  

        <div class="mb-3">  
            <label>Email:</label>  
            <input type="email" name="email" class="form-control" required>  
        </div>  

        <div class="mb-3">  
            <label>Phone:</label>  
            <input type="text" name="phone" class="form-control" required>  
        </div>  

        <div class="mb-3">  
            <label>Photo:</label>  
            <input type="file" name="photo" class="form-control">  
        </div>  

        <div class="mb-3">  
            <label>Class:</label>  
            <input type="text" name="class" class="form-control" required>  
        </div>  

        <div class="mb-3">  
            <label>Roll No:</label>  
            <input type="text" name="roll_no" class="form-control" required>  
        </div>  

        <div class="mb-3">  
            <label>Date of Birth:</label>  
            <input type="date" name="dob" class="form-control">  
        </div>  

        <div class="mb-3">  
            <label>Address:</label>  
            <input type="text" name="address" class="form-control">  
        </div>  

        <div class="mb-3">  
            <label>Guardian Name:</label>  
            <input type="text" name="guardian_name" class="form-control">  
        </div>  

        <div class="mb-3">  
            <label>Admission Date:</label>  
            <input type="date" name="admission_date" class="form-control">  
        </div>  

        <div class="mb-3">  
             <label>Selcet Gender:</label>  
            <select name="attendance_status" class="form-control">  
                <option value="male">male</option>  
                <option value="female">female</option>  
            </select>  
        </div>  

        <div class="mb-3">  
            <label>Password (for student login):</label>  
            <input type="password" name="password" class="form-control" required>  
        </div>  

        <button type="submit" class="btn btn-success">Add Student</button>  
        <a href="Login.php" class="btn btn-secondary">Cancel</a>  
    </form>  
</div>  
</body>  
</html>