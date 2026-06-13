<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Clinic Portal</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">PHP Lab04 Secure Portal</div>
        <div class="navbar-nav">
            <a href="/">Home</a>
            <a href="/appointments">Appointments</a>
            <a href="/appointments/create">Create Appointment</a>
            <a href="/dashboard">Dashboard</a>
            <?php if(is_logged_in()): ?>
                <form action="/logout" method="POST" style="display:inline">
                    <button type="submit" style="background:none; color:#cbd5e1; border:none; cursor:pointer">Logout</button>
                </form>
            <?php else: ?>
                <a href="/login">Login</a>
            <?php endif; ?>
        </div>
    </nav>
    <div class="container">
        <?php
        $viewFile = isset($path) ? __DIR__ . "/$path.php" : null;
        if ($viewFile && file_exists($viewFile)) {
            include $viewFile;
        } else {
            echo '<p>View not found.</p>';
        }
        ?>
    </div>
</body>
</html>