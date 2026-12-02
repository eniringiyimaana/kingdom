<?php
session_start();
require 'db.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['username'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Get user ID from URL
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch user data
$stmt = $conn->prepare("SELECT id, username, full_name FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header('Location: users.php');
    exit;
}

// Handle form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $new_password = $_POST['new_password'];
    
    // Validate input
    if (empty($username) || empty($full_name)) {
        $error = "Username and full name are required";
    } else {
        // Check if username exists (excluding current user)
        $check = $conn->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
        $check->bind_param("si", $username, $user_id);
        $check->execute();
        $check->store_result();
        
        if ($check->num_rows > 0) {
            $error = "Username already exists";
        } else {
            // Update user
            if (!empty($new_password)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, password = ?, full_name = ? WHERE id = ?");
                $stmt->bind_param("sssi", $username, $hashed_password, $full_name, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username = ?, full_name = ? WHERE id = ?");
                $stmt->bind_param("ssi", $username, $full_name, $user_id);
            }
            
            if ($stmt->execute()) {
                header("Location: users.php");
                exit;
            } else {
                $error = "Error updating user: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User | Bugwere Kingdom</title>
    <style>
        /* Same styles as users.php */
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit User
                <span class="user-info">
                    Logged in as <?php echo htmlspecialchars($_SESSION['full_name']); ?>
                    <a href="logout.php" class="logout">Logout</a>
                </span>
            </h1>
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="user-form">
            <h2>Edit User Details</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>New Password (leave blank to keep current)</label>
                    <input type="password" name="new_password">
                </div>
                <button type="submit" class="btn">Update User</button>
                <a href="users.php" class="btn" style="background: #6c757d; margin-left: 10px;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>