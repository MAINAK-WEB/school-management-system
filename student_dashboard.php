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
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #a2bfeaff;
            margin: 10;
            padding: 0;
        }
        .navbar {
            background: #256fb9ff;
            padding: 15px;
            color: white;
            text-align: center;
            font-size: 20px;
        }
        .container {
            
            margin: 30px auto;
            max-width: 900px;
            background:#C2F9FF;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #34495e;
        }
        .info {
            margin: 20px;
            font-size: 18px;
        }
        .card {
            background: #ecf0f1;
            padding: 15px;
            margin: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 18px;
            transition: 0.3s;
        }
        .card:hover {
            background: #dcdde1;
            transform: scale(1.05);
        }
        a {
            text-decoration: none;
            color: #2c3e50;
        }
        .logout {
            background: #e74c3c;
            padding: 10px 20px;
            color: white;
            border-radius: 5px;
            float: right;
            margin-right: 20px;
        }
        .logout:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>

<div class="navbar">
    Welcome, <?php echo $student['name']; ?> 🎓
    <a href="Login.php" class="logout">Logout</a>
</div>

<div class="container">
    <h2>Student Dashboard</h2>

    <div class="info">
        <p><b>Name:</b> <?php echo $student['name']; ?></p>
        <p><b>Roll No:</b> <?php echo $student['roll_no']; ?></p>
        <p><b>Class:</b> <?php echo $student['class']; ?></p>
    </div>

    <div class="card"><a href="view_profile.php">📌 View Profile</a></div>
    <div class="card"><a href="sview_result.php">📊 View Result</a></div>
    <div class="card"><a href="view_attendance.php">📅 View Attendance</a></div>
</div>

</body>
</html>