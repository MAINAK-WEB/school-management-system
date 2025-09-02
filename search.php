<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$searchTerm = "";
if (isset($_POST['search'])) {
    $searchTerm = $_POST['searchTerm'];
    $sql = "SELECT * FROM students 
            WHERE name LIKE '%$searchTerm%' 
            OR class LIKE '%$searchTerm%' 
            OR roll_no LIKE '%$searchTerm%' 
            OR email LIKE '%$searchTerm%' 
            OR phone LIKE '%$searchTerm%'";
} else {
    $sql = "SELECT * FROM students";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Search Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Search Students</h2>
    <form method="POST" action="search.php" class="mb-3">
        <div class="input-group">
            <input type="text" name="searchTerm" value="<?php echo $searchTerm; ?>" 
                   class="form-control" placeholder="Search by Name, Class, Roll No, Email, Phone">
            <button type="submit" name="search" class="btn btn-primary">Search</button>
            <a href="add.php" class="btn btn-success">Add Student</a>
            <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>  
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Class</th>
                <th>Roll No</th>
                <th>DOB</th>
                <th>Address</th>
                <th>Guardian Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Admission Date</th>
                <th>Gender</th>
                <th>Photo</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['class']}</td>
                    <td>{$row['roll_no']}</td>
                    <td>{$row['dob']}</td>
                    <td>{$row['address']}</td>
                    <td>{$row['guardian_name']}</td>
                    <td>{$row['email']}</td>
                    <td>{$row['phone']}</td>
                    <td>{$row['admission_date']}</td>
                    <td>{$row['gender']}</td>
                    <td>";
                        if (!empty($row['photo'])) {
                            echo "<img src='{$row['photo']}' width='60' height='60' class='rounded'>";
                        } else {
                            echo "No Photo";
                        }
                echo "</td>
                    <td>
                        <a href='update.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' 
                           onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='13' class='text-center'>No records found</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>
