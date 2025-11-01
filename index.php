<?php 
include('db.php');
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>COVID-19 Information Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="home-page">
    <header class="main-header">
        <div class="header-content">
            <h1 class="site-title">COVID-19 Information Portal</h1>
            <nav>
                <a href="index.php" class="active"><i class="fas fa-home"></i> Home</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="comment.php"><i class="fas fa-comments"></i> Community</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="hero-section">
        <div class="hero-content">
            <h2>Stay Informed, Stay Safe</h2>
            <p>Get the latest updates and information about COVID-19</p>
        </div>
    </div>

    <div class="container">
        <div class="dashboard">
            <?php
            $sql = "SELECT * FROM covid_updates ORDER BY update_date DESC LIMIT 1";
            $result = mysqli_query($conn, $sql);
            if ($row = mysqli_fetch_assoc($result)) {
                echo '
                <div class="stats-grid">
                    <div class="stat-card total-cases">
                        <i class="fas fa-virus"></i>
                        <h3>Total Cases</h3>
                        <p class="stat-number">' . number_format($row['total_cases']) . '</p>
                    </div>
                    <div class="stat-card recovered">
                        <i class="fas fa-heart"></i>
                        <h3>Recovered</h3>
                        <p class="stat-number">' . number_format($row['recovered']) . '</p>
                    </div>
                    <div class="stat-card active-cases">
                        <i class="fas fa-procedures"></i>
                        <h3>Active Cases</h3>
                        <p class="stat-number">' . number_format($row['total_cases'] - $row['recovered'] - $row['deaths']) . '</p>
                    </div>
                    <div class="stat-card deaths">
                        <i class="fas fa-circle-exclamation"></i>
                        <h3>Deaths</h3>
                        <p class="stat-number">' . number_format($row['deaths']) . '</p>
                    </div>
                </div>
                <div class="last-updated">
                    <i class="fas fa-clock"></i> Last Updated: ' . date('F j, Y g:i a', strtotime($row['update_date'])) . '
                </div>';
            } else {
                echo '<div class="no-data">
                        <i class="fas fa-exclamation-circle"></i>
                        <p>No data available at the moment.</p>
                      </div>';
            }
            ?>
        </div>

        <div class="info-sections">
            <section class="info-card prevention">
                <h3><i class="fas fa-shield-virus"></i> Prevention Tips</h3>
                <ul>
                    <li><i class="fas fa-hands-wash"></i> Wash your hands regularly</li>
                    <li><i class="fas fa-head-side-mask"></i> Wear a mask in crowded places</li>
                    <li><i class="fas fa-people-arrows"></i> Maintain social distancing</li>
                    <li><i class="fas fa-pump-medical"></i> Get vaccinated when eligible</li>
                </ul>
            </section>

            <section class="info-card symptoms">
                <h3><i class="fas fa-thermometer"></i> Common Symptoms</h3>
                <ul>
                    <li><i class="fas fa-temperature-high"></i> Fever</li>
                    <li><i class="fas fa-head-side-cough"></i> Dry cough</li>
                    <li><i class="fas fa-tired"></i> Fatigue</li>
                    <li><i class="fas fa-lungs-virus"></i> Difficulty breathing</li>
                </ul>
            </section>

            <section class="info-card emergency">
                <h3><i class="fas fa-first-aid"></i> Emergency Signs</h3>
                <ul>
                    <li><i class="fas fa-lungs"></i> Severe breathing difficulty</li>
                    <li><i class="fas fa-heart-circle-exclamation"></i> Chest pain or pressure</li>
                    <li><i class="fas fa-face-dizzy"></i> Confusion</li>
                    <li><i class="fas fa-hospital"></i> Seek immediate medical attention if you experience these symptoms</li>
                </ul>
            </section>
        </div>

        <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="cta-section">
            <h3>Join Our Community</h3>
            <p>Register to participate in discussions and stay updated with the latest information.</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register Now</a>
                <a href="login.php" class="btn btn-secondary"><i class="fas fa-sign-in-alt"></i> Login</a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <footer class="main-footer">
        <div class="footer-content">
            <p>© <?php echo date('Y'); ?> COVID-19 Information Portal - Stay Safe, Stay Informed</p>
            <div class="social-links">
                <a href="#" title="Follow us on Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" title="Follow us on Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" title="Follow us on Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>
