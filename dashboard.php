
<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.html");
    exit;
}

$username = htmlspecialchars($_SESSION["username"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Dashboard</title>

    <link rel="stylesheet" href="dashboard.css">
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">

        <h2 class="logo">MyDashboard</h2>

        <nav>
            <a href="#" class="active">🏠 Dashboard</a>
            <a href="#profile">👤 My Profile</a>
            <a href="#activity">📋 Activity</a>
            <a href="#settings">⚙️ Settings</a>
        </nav>

        <a href="logout.php" class="logout">
            🚪 Logout
        </a>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <!-- Topbar -->
        <header class="topbar">
            <h2>Dashboard</h2>

            <div class="user-info">
                <span>👤 <?php echo $username; ?></span>
            </div>
        </header>

        <!-- Welcome Section -->
        <section class="welcome">
            <h1>
                Welcome, <?php echo $username; ?>!
            </h1>

            <p>
                Welcome to your personal dashboard.
                Manage your account here.
            </p>
        </section>

        <!-- Statistics Cards -->
        <section class="cards">

            <div class="card">
                <h3>Account Status</h3>
                <h2>Active</h2>
                <p>Your account is active</p>
            </div>

            <div class="card">
                <h3>User ID</h3>
                <h2>
                    <?php echo (int)$_SESSION["user_id"]; ?>
                </h2>
                <p>Your unique account ID</p>
            </div>

            <div class="card">
                <h3>Login Status</h3>
                <h2>Online</h2>
                <p>You are logged in</p>
            </div>

        </section>

        <!-- Profile Section -->
        <section class="profile" id="profile">

            <h2>My Profile</h2>

            <div class="profile-details">

                <p>
                    <strong>Username:</strong>
                    <?php echo $username; ?>
                </p>

                <p>
                    <strong>User ID:</strong>
                    <?php echo (int)$_SESSION["user_id"]; ?>
                </p>

                <p>
                    <strong>Account Status:</strong>
                    Active
                </p>

            </div>

        </section>

        <!-- Activity Section -->
        <section class="activity" id="activity">

            <h2>Recent Activity</h2>

            <p>✓ You successfully logged into your account.</p>

            <p>✓ Your dashboard is ready.</p>

        </section>

        <!-- Footer -->
        <footer>
            © 2026 MyDashboard | All Rights Reserved
        </footer>

    </main>

</div>

</body>
</html>
