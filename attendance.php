<?php
$conn = new mysqli("localhost", "root", "", "school");

// যদি ফর্ম সাবমিট হয়
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    foreach ($_POST['attendance'] as $student_id => $status) {
        $conn->query("INSERT INTO attendance (student_id, date, status) 
                      VALUES ($student_id, '$date', '$status')");
    }
    echo "<div class='alert alert-success'>Attendance saved!</div>";
}

// আজকের date ডিফল্ট
$today = date('Y-m-d');
$students = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Attendance Sheet</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Select Date:</label>
            <input type="date" name="date" value="<?php echo $today; ?>" class="form-control" required>
        </div>
        <table class="table table-bordered">
            <tr>
                <th>Name</th>
                <th>Present</th>
                <th>Absent</th>
                <th>Leave</th>
            </tr>
            <?php while($row = $students->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><input type="radio" name="attendance[<?php echo $row['id']; ?>]" value="Present" required></td>
                    <td><input type="radio" name="attendance[<?php echo $row['id']; ?>]" value="Absent"></td>
                    <td><input type="radio" name="attendance[<?php echo $row['id']; ?>]" value="Leave"></td>
                </tr>
            <?php } ?>
        </table>
        <button type="submit" class="btn btn-primary">Save Attendance</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>  
        
    </form>
</div>
</body>
</html>