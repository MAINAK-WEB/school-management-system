<?php
session_start();
$conn = new mysqli("localhost", "root", "", "school");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($role == "admin") {
        $sql = "SELECT * FROM users WHERE username='$username' AND role='admin'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            if ($password===$row['password']) {
                $_SESSION['role'] = "admin";
                $_SESSION['admin_id'] = $row['id'];
                header("Location: admin_dashboard.php");
                exit();
            } else {
                $error = "❌ Invalid Password!";
            }
        } else {
            $error = "❌ Admin not found!";
        }
    } else {
        $sql = "SELECT * FROM students WHERE roll_no='$username'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $_SESSION['role'] = "student";
            $_SESSION['student_id'] = $row['id'];
            header("Location: student_dashboard.php");
            exit();
        } else {
            $error = "❌ Student not found!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .login-card h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>School Login</h2>
        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php } ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Login As</label>
                <select name="role" class="form-select" required>
                    <option value="admin">Admin</option>
                    <option value="student">Student</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Username / Roll No</label>
                <input type="text" name="username" class="form-control" placeholder="Enter username / roll no" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password (Only for Admin)</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <p>Don't have account ?<a href="register.php">Create a new account </a></p>
        </form>
    </div>
</body>
</html>