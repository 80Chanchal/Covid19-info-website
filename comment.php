<?php
include('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$success_message = '';
$error_message = '';

// Handle comment deletion
if (isset($_POST['delete_comment'])) {
    $comment_id = (int)$_POST['comment_id'];
    $user_id = $_SESSION['user_id'];
    
    // Verify the comment belongs to the user before deleting
    $check_sql = "SELECT * FROM comments WHERE comment_id = ? AND user_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($check_stmt, "ii", $comment_id, $user_id);
    mysqli_stmt_execute($check_stmt);
    $result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $delete_sql = "DELETE FROM comments WHERE comment_id = ? AND user_id = ?";
        $delete_stmt = mysqli_prepare($conn, $delete_sql);
        mysqli_stmt_bind_param($delete_stmt, "ii", $comment_id, $user_id);
        
        if (mysqli_stmt_execute($delete_stmt)) {
            $success_message = "Comment deleted successfully!";
        } else {
            $error_message = "Error deleting comment. Please try again.";
        }
        mysqli_stmt_close($delete_stmt);
    } else {
        $error_message = "You can only delete your own comments.";
    }
    mysqli_stmt_close($check_stmt);
}

// Handle new comment submission
if (isset($_POST['submit'])) {
    $user_id = $_SESSION['user_id'];
    $comment = htmlspecialchars($_POST['comment']);

    if (strlen($comment) > 500) {
        $error_message = "Comment is too long. Maximum 500 characters allowed.";
    } elseif (empty($comment)) {
        $error_message = "Comment cannot be empty.";
    } else {
        $comment = mysqli_real_escape_string($conn, $comment);
        $sql = "INSERT INTO comments (user_id, comment_text) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $user_id, $comment);
        
        if (mysqli_stmt_execute($stmt)) {
            $success_message = "Comment posted successfully!";
        } else {
            $error_message = "Error posting comment. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Community Discussion - COVID-19 Info</title>
    <link rel="stylesheet" href="css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <header>
        <div class="header-content">
            <h1 class="site-title">COVID-19 Information Portal</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="comment.php" class="active">Community Discussion</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <div class="container">
        <section class="comment-section">
            <div class="comment-form-container">
                <h2>Share Your Thoughts</h2>
                <p class="section-description">Join the discussion about COVID-19 information and experiences</p>

                <?php if ($success_message): ?>
                    <div class="alert alert-success"><?php echo $success_message; ?></div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <form method="POST" class="comment-form">
                    <div class="form-group">
                        <label for="comment">Your Comment</label>
                        <textarea name="comment" id="comment" required 
                                placeholder="Share your thoughts here..."
                                class="comment-textarea"></textarea>
                        <div class="char-counter">500 characters remaining</div>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary">
                        Post Comment
                    </button>
                </form>
            </div>

            <div class="comments-container">
                <h3>Community Discussion</h3>
                <?php
                $result = mysqli_query($conn, "SELECT comments.comment_id, comments.user_id, users.username, 
                                                    comments.comment_text, comments.comment_date 
                                             FROM comments 
                                             JOIN users ON comments.user_id = users.user_id 
                                             ORDER BY comments.comment_date DESC");
                
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $formatted_date = date('F j, Y g:i a', strtotime($row['comment_date']));
                        $is_own_comment = ($row['user_id'] == $_SESSION['user_id']);
                        
                        echo '<div class="comment-card ' . ($is_own_comment ? 'own-comment' : '') . '">
                                <div class="comment-header">
                                    <div class="comment-info">
                                        <span class="username">' . htmlspecialchars($row['username']) . '</span>
                                        <span class="comment-date">' . $formatted_date . '</span>
                                    </div>
                                    ' . ($is_own_comment ? '
                                    <form method="POST" class="delete-form" onsubmit="return confirm(\'Are you sure you want to delete this comment?\');">
                                        <input type="hidden" name="comment_id" value="' . $row['comment_id'] . '">
                                        <button type="submit" name="delete_comment" class="delete-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M3 6h18M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/>
                                            </svg>
                                        </button>
                                    </form>' : '') . '
                                </div>
                                <div class="comment-text">
                                    ' . nl2br(htmlspecialchars($row['comment_text'])) . '
                                </div>
                            </div>';
                    }
                } else {
                    echo '<div class="no-comments">
                            <p>No comments yet. Be the first to start the discussion!</p>
                          </div>';
                }
                ?>
            </div>
        </section>
    </div>

    <script>
        // Character counter for comment textarea
        document.querySelector('.comment-textarea').addEventListener('input', function() {
            const maxLength = 500;
            const remaining = maxLength - this.value.length;
            const counter = document.querySelector('.char-counter');
            counter.textContent = `${remaining} characters remaining`;
            
            if (remaining < 50) {
                counter.style.color = '#dc3545';
            } else {
                counter.style.color = '#666';
            }
        });
    </script>
</body>
</html>
</body>
</html>
