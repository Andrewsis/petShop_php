<?php
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<main class="container account-page">
    <div class="account-card">
        <i class="fa-solid fa-circle-user account-icon"></i>
        
        <h1 class="account-title">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
        <p class="account-text">This is your personal account area.</p>
        
        <a href="logout.php" class="btn-danger">Logout</a>
    </div>
</main>

<?php include 'footer.php'; ?>