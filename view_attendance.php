<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "school");
$student_id = $_SESSION['student_id'];

// Student Attendance load
$sql = "SELECT date, status FROM attendance WHERE student_id='$student_id' ORDER BY date ASC";
$result = $conn->query($sql);

// total attendance calculation
$total = 0;
$present = 0;
while ($row = $result->fetch_assoc()) {
    $total++;
    if ($row['status'] == 'Present') {
        $present++;
    }
    $attendanceData[] = $row;
}
$percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#a2bfea;">

<!-- ✅ Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">🎓 Student Panel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="view_profile.php">📌 Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="sview_result.php">📊 Result</a></li>
        <li class="nav-item"><a class="nav-link active" href="view_attendance.php">📅 Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="student_dashboard.php">⬅️ Back</a></li>
        <li class="nav-item"><a class="nav-link btn btn-danger text-white px-3 ms-2" href="login.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Attendance Table -->
<div class="container mt-4 p-4 bg-light rounded shadow">
    <h2 class="text-center mb-4">📅 My Attendance</h2>

    <?php if (!empty($attendanceData)) { ?>
    <table class="table table-bordered table-striped text-center">
        <thead class="table-primary">
            <tr>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($attendanceData as $row) { ?>
            <tr>
                <td><?php echo $row['date']; ?></td>
                <td>
                    <?php if ($row['status'] == 'Present') { ?>
                        <span class="badge bg-success">Present</span>
                    <?php } else { ?>
                        <span class="badge bg-danger">Absent</span>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- ✅ Attendance Summary -->
    <div class="alert alert-info text-center mt-4">
        <strong>Total Days:</strong> <?php echo $total; ?> | 
        <strong>Present:</strong> <?php echo $present; ?> | 
        <strong>Absent:</strong> <?php echo $total - $present; ?> <br>
        <strong>Attendance %:</strong> <?php echo $percentage; ?>%
    </div>

    <?php } else { ?>
        <div class="alert alert-warning text-center">No attendance records found.</div>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
