<?php
$conn = new mysqli("localhost", "root", "", "school");
$sql = "
  SELECT r.*, s.name,
         (r.bengali + r.geography + r.math + r.science) AS total,
         (r.bengali + r.geography + r.math + r.science) / 4 AS percentage
  FROM results r
  JOIN students s ON r.student_id = s.id
  ORDER BY s.name
";
$results = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>View Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
   
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="view_profile.php">📌 View Profile</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="sview_result.php">📊 View Result</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="view_attendance.php">📅 Attendance</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-danger text-white px-3 ms-2" href="login.php">Logout</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-danger text-white px-3 ms-2" href="student_dashboard.php">Back</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    
<div class="container mt-4">
    <h2> Results</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Bengali</th>
                <th>Geography</th>
                <th>Math</th>
                <th>Science</th>
                <th>Total</th>
                <th>Percentage</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $results->fetch_assoc()): ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['bengali'] ?></td>
                <td><?= $row['geography'] ?></td>
                <td><?= $row['math'] ?></td>
                <td><?= $row['science'] ?></td>
                <td><?= $row['total'] ?></td>
                <td><?= number_format($row['percentage'], 2) ?>%</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>  
    
</div>
</body>
</html>