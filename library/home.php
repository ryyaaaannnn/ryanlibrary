<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Ryan Library - Home</title>
    <link rel="stylesheet" href="style.css">
    <style>
        
        .main-container {
            background: white;
            margin: 20px;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            min-height: 80vh;
        }
        .welcome-banner {
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <?php include('includes/sidebar.php'); ?>

    <div class="content">
        <div class="top-bar">
            <span>Home / Dashboard</span>
            <strong>San Beda College Alabang</strong>
        </div>

        <div class="main-container">
            <div class="welcome-banner">
                <h2>Welcome to SBCA Library System</h2>
                <p style="color: #666;">Manage your books, members, and transactions.</p>
            </div>

            <div class="dash-row">
                <div class="stat-card">
                    <small style="text-transform: uppercase; color: #7f8c8d;">Total Admin</small>
                    <h2><?php echo $conn->query("SELECT id FROM admin")->num_rows; ?></h2>
                </div>
                <div class="stat-card" style="border-top-color: #27ae60;">
                    <small style="text-transform: uppercase; color: #7f8c8d;">Total Members</small>
                    <h2><?php echo $conn->query("SELECT id FROM members")->num_rows; ?></h2>
                </div>
                <div class="stat-card" style="border-top-color: #f1c40f;">
                    <small style="text-transform: uppercase; color: #7f8c8d;">Total Books</small>
                    <h2><?php echo $conn->query("SELECT id FROM books")->num_rows; ?></h2>
                </div>
            </div>
        </div>
    </div>
</body>
</html>