<?php
session_start();
$conn = new mysqli("localhost", "root", "", "school");

// যদি login না থাকে বা role admin না হয়
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access Denied! Admin only.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // password hash use করা উচিত
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashedPassword', 'admin')";
    if ($conn->query($sql)) {
        echo "<div class='success-msg'>✅ New Admin Added Successfully!</div>";
    } else {
        echo "<div class='error-msg'>❌ Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Admin</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        margin: 0;
        padding: 0;
        display: flex;
        height: 100vh;
        justify-content: center;
        align-items: center;
    }
    .container {
        background: #fff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        width: 350px;
        text-align: center;
    }
    h2 {
        margin-bottom: 20px;
        color: #333;
    }
    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 12px;
        margin: 10px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
    }
    input[type="text"]:focus, input[type="password"]:focus {
        border-color: #2575fc;
        box-shadow: 0 0 6px rgba(37,117,252,0.4);
    }
    button {
        width: 100%;
        padding: 12px;
        margin-top: 15px;
        background: #2575fc;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: #1a5ed8;
    }
    .success-msg, .error-msg {
        margin: 15px 0;
        padding: 10px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: bold;
    }
    .success-msg {
        background: #e6ffed;
        color: #2e7d32;
        border: 1px solid #2e7d32;
    }
    .error-msg {
        background: #ffebee;
        color: #c62828;
        border: 1px solid #c62828;
    }
</style>
</head>
<body>
    <div class="container">
        <h2>Add New Admin</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Enter New Admin Username" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Add Admin</button>
             
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>  
        </form>
    </div>
</body>
</html>
