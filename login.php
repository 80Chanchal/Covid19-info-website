<?php
include('db.php');
session_start();

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
        exit();
    } else {
        $error_message = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - COVID-19 Info</title>
    <link rel="stylesheet" href="css/style.css">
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
            <h2>Welcome Back</h2>
            <p class="auth-subtitle">Login to access COVID-19 information and updates</p>

            <?php
            if (isset($_SESSION['registration_success'])) {
                echo "<div class='alert alert-success'>Registration successful! Please login with your credentials.</div>";
                unset($_SESSION['registration_success']);
            }
            if (isset($error_message)) {
                echo "<div class='alert alert-error'>" . $error_message . "</div>";
            }
            ?>

            <form method="POST" class="form-card">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" required 
                           placeholder="Enter your email" class="form-control">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required 
                           placeholder="Enter your password" class="form-control">
                </div>

                <button type="submit" name="login" class="btn btn-primary btn-block">
                    Login
                </button>

                <p class="auth-links">
                    Don't have an account? <a href="register.php">Register here</a>
                </p>
            </form>
        </section>
    </div>
</body>
</html>
