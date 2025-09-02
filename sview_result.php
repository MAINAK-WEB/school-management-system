<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "school");
$student_id = $_SESSION['student_id'];

// fetch student result
$sql = "SELECT * FROM results WHERE student_id = '$student_id'";
$result = $conn->query($sql);
$resultData = $result->fetch_assoc();
$total=$resultData['bengali']+$resultData['geography']+$resultData['math']+$resultData['science'];

?>

<!DOCTYPE html>
<html>
<head>
    <title>View Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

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
    <div class="card shadow">
        <div class="card-body">
            <h3 class="text-center mb-4">Your Results</h3>
            
            <?php if ($resultData) { ?>
           <table class="table table-striped table-hover text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>Subject</th>
            <th>Marks</th>
        </tr>
    </thead>
    <tbody>
        <tr class="table-primary"><td>Bengali</td><td><?php echo $resultData['bengali']; ?></td></tr>
        <tr class="table-secondary"><td>Geography</td><td><?php echo $resultData['geography']; ?></td></tr>
      
        <tr class="table-warning"><td>Math</td><td><?php echo $resultData['math']; ?></td></tr>
        <tr class="table-success"><td>Science</td><td><?php echo $resultData['science']; ?></td></tr>
        
        <tr class="table-danger">
            <td><b>Total</b></td>
            <td colspan="5"><b><?php echo $total;?></b></td>
            
        </tr>
    </tbody>
</table>
            <?php } else { ?>
                <div class="alert alert-danger">No results found!</div>
            <?php } ?>
        </div>
    </div>
</div>

</body>
</html>