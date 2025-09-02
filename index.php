<?php
$conn = new mysqli("localhost", "root", "", "school");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$result = $conn->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>School Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Student List</h2>
    <nav class="navbar bg-body-tertiary">
  <form class="container-fluid justify-content-start">
    <a href="add.php" button class="btn btn-outline-success me-2" type="button">+ Add Studen</a></button>
    <a href="search.php"button class="btn btn-outline-success me-2" type="button">SEARCH</a></button>
    <a href="add_result.php" button class="btn btn-outline-success me-2" type="button">Add Result</a></button>
    <a href="view_results.php" button class="btn btn-outline-success me-2" type="button">View Result</a></button>
    <a href="upadte.php"button class="btn btn-outline-success me-2" type="button">UPDATE</a></button>
    <a href="attendance.php"button class="btn btn-outline-success me-2" type="button">attendance</a></button>
    <a href="attendance_report.php"button class="btn btn-outline-success me-2" type="button">atendance_report</a></button>
    <a href="add_admin.php"button class="btn btn-outline-success me-2" type="button">add admin</a></button>
    
  </form>
</nav>
    
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Name</th><th>Class</th><th>Roll No</th>
                <th>DOB</th><th>Address</th><th>Guardian</th>
                <th>Admission Date</th><th>Attendance</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['class']}</td>
                    <td>{$row['roll_no']}</td>
                    <td>{$row['dob']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['guardian_name']}</td>
                    <td>{$row['admission_date']}</td>
                    <td>{$row['gender']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='9' class='text-center'>No students found</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>
