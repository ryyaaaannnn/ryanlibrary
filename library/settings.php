<?php 
include('db.php'); 
// Fetch current settings
$set_res = $conn->query("SELECT * FROM settings WHERE id = 1");
$settings = $set_res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Settings - CDM Library</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include('includes/sidebar.php'); ?>

    <div class="content">
        <div class="top-bar"><span>System / Settings</span></div>
        <div class="main-container">
            <div class="card-table" style="max-width: 500px;">
                <h3>Library Configuration</h3>
                <hr>
                <form method="POST" action="update_settings.php">
                    <div style="margin-bottom: 15px;">
                        <label>Penalty per day (Php)</label>
                        <input type="number" step="0.01" class="form-control" name="penalty" 
                               value="<?php echo $settings['penalty_rate']; ?>" style="width:100%; padding:8px;">
                    </div>
                    <div style="margin-bottom: 15px;">
                        <label>Allowable Days for Borrowing</label>
                        <input type="number" class="form-control" name="days" 
                               value="<?php echo $settings['allowable_days']; ?>" style="width:100%; padding:8px;">
                    </div>
                    <button type="submit" class="btn-action btn-blue">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>