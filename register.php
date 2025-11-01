<?php 
include('db.php');
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Registration - COVID-19 Info</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/validation.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <header>
        <div class="header-content">
            <h1 class="site-title">COVID-19 Information Portal</h1>
        </div>
    </header>

    <div class="container">
        <section class="auth-form">
            <h2>Create an Account</h2>
            <p class="auth-subtitle">Join our community to stay informed about COVID-19</p>
            
            <?php
            if (isset($_POST['register'])) {
                $username = mysqli_real_escape_string($conn, $_POST['username']);
                $email = mysqli_real_escape_string($conn, $_POST['email']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

                // Check if username or email already exists
                $check_query = "SELECT * FROM users WHERE username='$username' OR email='$email'";
                $result = mysqli_query($conn, $check_query);
                
                if (mysqli_num_rows($result) > 0) {
                    echo "<div class='alert alert-error'>Username or email already exists!</div>";
                } else if (preg_match("/^[\w\-\.]+@([\w-]+\.)+[\w-]{2,4}$/", $email)) {
                    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
                    if (mysqli_query($conn, $sql)) {
                        $_SESSION['registration_success'] = true;
                        header("Location: login.php");
                        exit();
                    } else {
                        echo "<div class='alert alert-error'>Registration failed. Please try again.</div>";
                    }
                } else {
                    echo "<div class='alert alert-error'>Invalid email format.</div>";
                }
            }
            ?>

            <form method="POST" onsubmit="return validateRegisterForm()" class="form-card">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" required 
                           placeholder="Choose a username" class="form-control">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required 
                           placeholder="Enter your email" class="form-control">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required 
                           placeholder="Choose a secure password" class="form-control">
                </div>

                <button type="submit" name="register" class="btn btn-primary btn-block">
                    Create Account
                </button>

                <p class="auth-links">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </form>
        </section>
    </div>
</body>
</html>
?>
</body>
</html>
