<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get student ID from URL
if (!isset($_GET['id'])) {
    die("No student ID provided");
}
$id = intval($_GET['id']);

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $class = $_POST['class'];
    $roll_no = $_POST['roll_no'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $guardian_name = $_POST['guardian_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $admission_date = $_POST['admission_date'];
    $gender = $_POST['gender']; 

    // Handle photo upload
    $photo = $_POST['old_photo']; // default old photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $photo = $targetDir . time() . "_" . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    $sql = "UPDATE students SET 
                name='$name',
                class='$class',
                roll_no='$roll_no',
                dob='$dob',
                address='$address',
                guardian_name='$guardian_name',
                email='$email',
                phone='$phone',
                admission_date='$admission_date',
                gender='$gender',
                photo='$photo'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: search.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}

// Fetch student data
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
    die("Student not found");
}
$student = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Edit Student</h2>
    <form method="POST" enctype="multipart/form-data" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="<?php echo $student['name']; ?>" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Class</label>
            <input type="text" name="class" value="<?php echo $student['class']; ?>" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Roll No</label>
            <input type="text" name="roll_no" value="<?php echo $student['roll_no']; ?>" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">DOB</label>
            <input type="date" name="dob" value="<?php echo $student['dob']; ?>" class="form-control">
        </div>
        <div class="col-md-12">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control"><?php echo $student['address']; ?></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label">Guardian Name</label>
            <input type="text" name="guardian_name" value="<?php echo $student['guardian_name']; ?>" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="<?php echo $student['email']; ?>" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" value="<?php echo $student['phone']; ?>" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Admission Date</label>
            <input type="date" name="admission_date" value="<?php echo $student['admission_date']; ?>" class="form-control">
        </div>
        <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                <option value="male" <?php if($student['gender']=="male") echo "selected"; ?>>male</option>
                <option value="female" <?php if($student['gender']=="female") echo "selected"; ?>>female</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Photo</label><br>
            <?php if(!empty($student['photo'])): ?>
                <img src="<?php echo $student['photo']; ?>" width="80" height="80" class="mb-2 rounded"><br>
            <?php endif; ?>
            <input type="file" name="photo" class="form-control">
            <input type="hidden" name="old_photo" value="<?php echo $student['photo']; ?>">
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="search.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
<?php $conn->close(); ?>
