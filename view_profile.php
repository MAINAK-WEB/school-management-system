<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "school");
$student_id = $_SESSION['student_id'];

// Student details load
$sql = "SELECT * FROM students WHERE id='$student_id'";
$result = $conn->query($sql);
$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #dff6ff;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 2px 12px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .profile-pic {
            text-align: center;
            margin-bottom: 20px;
        }
        .profile-pic img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3498db;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        th {
            width: 30%;
            background: #f1f1f1;
            color: #333;
        }
        td {
            background: #fafafa;
        }
        .back-btn {
            display: block;
            width: fit-content;
            margin: 20px auto 0;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .back-btn:hover {
            background: #2c80b4;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>My Profile</h2>

    <div class="profile-pic">
        <?php if (!empty($student['photo'])): ?>
            <img src="uploads/<?php echo $student['photo']; ?>" alt="Profile Picture">
        <?php else: ?>
            <img src="default.png" alt="Default Picture">
        <?php endif; ?>
    </div>

    <table>
        <tr><th>Roll No</th><td><?php echo $student['roll_no']; ?></td></tr>
        <tr><th>Name</th><td><?php echo $student['name']; ?></td></tr>
        <tr><th>Class</th><td><?php echo $student['class']; ?></td></tr>
        <tr><th>DOB</th><td><?php echo $student['dob']; ?></td></tr>
        <tr><th>Gender</th><td><?php echo $student['gender']; ?></td></tr>
        <tr><th>Address</th><td><?php echo $student['address']; ?></td></tr>
        <tr><th>Guardian</th><td><?php echo $student['guardian_name']; ?></td></tr>
        <tr><th>Admission Date</th><td><?php echo $student['admission_date']; ?></td></tr>
    </table>

    <a href="student_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>