<?php
// register.php - Don Gallo Apartment Rental System
session_start();

$message = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    $conn = new mysqli("localhost", "root", "", "dongallorental");
    
    if (!$conn->connect_error) {
        // Check if username already exists
        $check = $conn->prepare("SELECT user_id FROM user WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Username already exists";
        } else {
            // Insert into user table
            $userStmt = $conn->prepare("INSERT INTO user (username, password, user_type) VALUES (?, ?, 'tenant')");
            $userStmt->bind_param("ss", $username, $password);
            
            if ($userStmt->execute()) {
                $user_id = $userStmt->insert_id;
                
                // Insert into tenant table
                $tenantStmt = $conn->prepare("INSERT INTO tenant (user_id, name, email, phone) VALUES (?, ?, ?, ?)");
                $tenantStmt->bind_param("isss", $user_id, $name, $email, $phone);
                
                if ($tenantStmt->execute()) {
                    $message = "Registration successful! <a href='login.php'>Login here</a>";
                } else {
                    $error = "Error creating tenant profile";
                }
                $tenantStmt->close();
            } else {
                $error = "Error creating user account";
            }
            $userStmt->close();
        }
        $check->close();
        $conn->close();
    } else {
        $error = "Database connection error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Don Gallo Apartment Rental System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="register-container">
        <div class="register-box">
            <h2>Register as Tenant</h2>
            <?php if (!empty($message)): ?>
                <p class="success"><?php echo $message; ?></p>
            <?php else: ?>
            <form method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Phone Number">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
            <?php endif; ?>
            
            <?php if (!empty($error)): ?>
                <p class="error"><?php echo $error; ?></p>
            <?php endif; ?>
            
            <p><a href="login.php">Already have an account? Login</a></p>
            <p><a href="index.php">Back to Home</a></p>
        </div>
    </div>
</body>
</html>