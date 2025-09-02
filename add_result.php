<?php
$conn = new mysqli("localhost", "root", "", "school");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Save results
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $bengali = $_POST['bengali'];
    $geography = $_POST['geography'];
    $math = $_POST['math'];
    $science = $_POST['science'];

    $sql = "INSERT INTO results (student_id, bengali, geography, math, science) 
            VALUES ('$student_id', '$bengali', '$geography', '$math', '$science')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Result Added Successfully'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Fetch students
$students = $conn->query("SELECT id, name FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Student Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Add Student Results</h2>
    <form method="POST">
        
        <div class="mb-3">
            
            <label>Select Student:</label>
            <select name="student_id" class="form-control" required>
                <option value="">--Select--</option>
                <?php while($row = $students->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= $row['id'] ?> - <?= $row['name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3"><label>Bengali:</label><input type="number" name="bengali" class="form-control" required></div>
        <div class="mb-3"><label>Geography:</label><input type="number" name="geography" class="form-control" required></div>
        <div class="mb-3"><label>Math:</label><input type="number" name="math" class="form-control" required></div>
        <div class="mb-3"><label>Science:</label><input type="number" name="science" class="form-control" required></div>
        <button type="submit" class="btn btn-primary">Save Result</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
<?php $conn->close(); ?>