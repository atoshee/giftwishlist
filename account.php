<?php
session_start();
include 'connect.php';

// If not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$error = "";

// Get user details
$user_query = "SELECT * FROM Userr WHERE user_id = '$user_id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

// Handle account update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_account'])) {
    $new_name = mysqli_real_escape_string($conn, $_POST['name']);
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_password = mysqli_real_escape_string($conn, $_POST['password']);
    
    if (!empty($new_password)) {
        // Update with new password
        $update_sql = "UPDATE Userr SET name='$new_name', email='$new_email', password='$new_password' WHERE user_id='$user_id'";
    } else {
        // Update without changing password
        $update_sql = "UPDATE Userr SET name='$new_name', email='$new_email' WHERE user_id='$user_id'";
    }
    
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['user_name'] = $new_name;
        $message = "✅ Account updated successfully!";
        // Refresh user data
        $user_result = mysqli_query($conn, $user_query);
        $user = mysqli_fetch_assoc($user_result);
    } else {
        $error = "❌ Error updating account: " . mysqli_error($conn);
    }
}

// Handle account deletion
if (isset($_POST['delete_account'])) {
    // First delete all user's wishlists (cascade will handle WishlistItem)
    $delete_sql = "DELETE FROM Userr WHERE user_id='$user_id'";
    
    if (mysqli_query($conn, $delete_sql)) {
        session_destroy();
        echo "<script>alert('Your account has been deleted.'); window.location.href='index.html';</script>";
        exit();
    } else {
        $error = "❌ Error deleting account: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Account - Wish A DREAM</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #0a0a0a;
            margin: 0;
            font-family: 'Raleway', sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 100px auto;
            padding: 20px;
        }
        .account-card {
            background: rgba(0,0,0,0.7);
            border-radius: 10px;
            padding: 30px;
        }
        .account-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .account-header h1 {
            color: #E1D4C1;
            margin-bottom: 10px;
        }
        .account-header p {
            color: #aaa;
        }
        .avatar {
            width: 80px;
            height: 80px;
            background: #E1D4C1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            font-weight: bold;
            color: #1a1a1a;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            color: #E1D4C1;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            background: #2a2a2a;
            border: 1px solid #333;
            border-radius: 5px;
            color: white;
            font-size: 16px;
        }
        .input-group input:focus {
            border-color: #E1D4C1;
            outline: none;
        }
        .input-group input:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin: 5px;
        }
        .btn-save {
            background: #4CAF50;
            color: white;
        }
        .btn-edit {
            background: #2196F3;
            color: white;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-back {
            background: #555;
            color: white;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .success {
            background: #4CAF50;
            color: white;
        }
        .error {
            background: #f44336;
            color: white;
        }
        .info-text {
            color: #aaa;
            font-size: 14px;
            margin-top: 5px;
        }
        .delete-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #333;
            text-align: center;
        }
        .delete-warning {
            color: #ff9800;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .navbar {
            background: rgba(0,0,0,0.9);
            padding: 15px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .nav-content {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
        }
        .nav-link {
            color: #E1D4C1;
            text-decoration: none;
        }
        .form-row {
            display: flex;
            gap: 15px;
        }
        .form-row .input-group {
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="nav-content">
            <a href="dashboard.php" class="nav-link">← Back to Dashboard</a>
        </div>
    </div>

    <div class="container">
        <div class="account-card">
            <div class="account-header">
                <div class="avatar">
                    <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                </div>
                <h1>My Account</h1>
                <p>View and manage your profile</p>
            </div>

            <?php if($message): ?>
                <div class="message success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if($error): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" id="accountForm">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>
                </div>
                
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                </div>
                
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" placeholder="Leave blank to keep current password" disabled>
                    <div class="info-text">🔒 Password is hidden for security</div>
                </div>

                <div style="text-align: center;">
                    <button type="button" class="btn btn-edit" id="editBtn" onclick="enableEdit()">✏️ Edit Account</button>
                    <button type="submit" name="update_account" class="btn btn-save" id="saveBtn" style="display:none;">💾 Save Changes</button>
                    <button type="button" class="btn btn-back" id="cancelBtn" style="display:none;" onclick="cancelEdit()">Cancel</button>
                </div>
            </form>

            <div class="delete-section">
                <div class="delete-warning">
                    ⚠️ Warning: Deleting your account will permanently remove:
                    <ul style="margin-top: 10px; text-align: left;">
                        <li>All your wishlists</li>
                        <li>All items in your wishlists</li>
                        <li>Your profile information</li>
                    </ul>
                </div>
                <form method="POST" onsubmit="return confirmDelete()">
                    <button type="submit" name="delete_account" class="btn btn-danger">🗑️ Delete My Account</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function enableEdit() {
            document.getElementById('name').disabled = false;
            document.getElementById('email').disabled = false;
            document.getElementById('password').disabled = false;
            document.getElementById('editBtn').style.display = 'none';
            document.getElementById('saveBtn').style.display = 'inline-block';
            document.getElementById('cancelBtn').style.display = 'inline-block';
        }
        
        function cancelEdit() {
            document.getElementById('name').disabled = true;
            document.getElementById('email').disabled = true;
            document.getElementById('password').disabled = true;
            document.getElementById('editBtn').style.display = 'inline-block';
            document.getElementById('saveBtn').style.display = 'none';
            document.getElementById('cancelBtn').style.display = 'none';
            // Reload page to reset values
            location.reload();
        }
        
        function confirmDelete() {
            return confirm("⚠️ ARE YOU SURE?\n\nThis will permanently delete your account and ALL your wishlists. This action cannot be undone!\n\nClick OK to delete your account.");
        }
    </script>
</body>
</html>