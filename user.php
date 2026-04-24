<?php
session_start();
include 'connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fName = mysqli_real_escape_string($conn, $_POST['fName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM Userr WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $error = "Email already registered!";
    } else {
        // Insert into Userr
        $sql = "INSERT INTO Userr (name, email, password) VALUES ('$fName', '$email', '$password')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $fName;
            echo "<script>alert('Sign up successful!'); window.location.href='dashboard.php';</script>";
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Sign Up - Wish A DREAM</title>
    <link rel="stylesheet" href="user-style.css">
</head>
<body>
<div class="container">
    <h1 class="form-title">Sign Up</h1>
    
    <?php if($error): ?>
        <p style="color: red; text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="post" action="user.php">
        <div class="input-group">
            <input type="text" name="fName" placeholder="Full Name" required>
        </div>
        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" class="btn">Sign Up</button>    
    </form>
    
    <div class="links">
        <p>Already have an account?</p>
        <button onclick="location.href='login.php'">Sign In</button>
    </div>
</div>
</body>
</html>