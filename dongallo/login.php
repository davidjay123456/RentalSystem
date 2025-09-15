<?php
// login.php - Don Gallo Apartment Rental System
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] == 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: tenant_dashboard.php");
    }
    exit();
}

$error = '';

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $conn = new mysqli("localhost", "root", "", "dongallorental");
    
    if (!$conn->connect_error) {
        $stmt = $conn->prepare("SELECT user_id, password, user_type FROM user WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['username'] = $username;
                
                if ($user['user_type'] == 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: tenant_dashboard.php");
                }
                exit();
            } else {
                $error = "Invalid username or password";
            }
        } else {
            $error = "Invalid username or password";
        }
        $stmt->close();
        $conn->close();
    } else {
        $error = "Database connection error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Don Gallo Apartment Rental System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Don Gallo Login</h2>
            <form method="POST">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            <?php if (!empty($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            <p><a href="register.php">Register as Tenant</a></p>
            <p><a href="index.php">Back to Home</a></p>
        </div>
    </div>
</body>
</html>