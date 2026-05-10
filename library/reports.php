<?php 
include('db.php'); 

// Fetch totals for report cards
$total_books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$total_members = $conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];
$borrowed_now = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status = 'Borrowed'")->fetch_assoc()['total'];
$total_returned = $conn->query("SELECT COUNT(*) as total FROM transactions WHERE status = 'Returned'")->fetch_assoc()['total'];

// Fetch penalty settings for potential revenue report
$settings = $conn->query("SELECT * FROM settings WHERE id = 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports - San Beda Alabang</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .main-container {
            background: white;
            margin: 20px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            min-height: 80vh;
        }
        .report-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .report-card {
            padding: 20px;
            border-radius: 8px;
            color: white;
            text-align: center;
        }
        .bg-blue { background: #3498db; }
        .bg-green { background: #27ae60; }
        .bg-orange { background: #f39c12; }
        .bg-purple { background: #8e44ad; }
        
        .section-title {
            border-bottom: 2px solid #f1f2f6;
            padding-bottom: 10px;
            margin-bottom: 20px;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    
    <?php include('includes/sidebar.php'); ?>

    <div class="content">
        <div class="top-bar">
            <span>System / Analytics & Reports</span>
            <strong>San Beda College Alabang</strong>
        </div>

        <div class="main-container">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
                <h2>Library Analytics</h2>
                <button onclick="window.print()" class="btn-action btn-blue">Print Full Report</button>
            </div>

            <div class="report-grid">
                <div class="report-card bg-blue">
                    <small>Total Books</small>
                    <h1><?php echo $total_books; ?></h1>
                </div>
                <div class="report-card bg-green">
                    <small>Active Members</small>
                    <h1><?php echo $total_members; ?></h1>
                </div>
                <div class="report-card bg-orange">
                    <small>Currently Borrowed</small>
                    <h1><?php echo $borrowed_now; ?></h1>
                </div>
                <div class="report-card bg-purple">
                    <small>Total Returns</small>
                    <h1><?php echo $total_returned; ?></h1>
                </div>
            </div>

            <h3 class="section-title">Recent Transactions</h3>
            <div class="card-table">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Member</th>
                            <th>Book</th>
                            <th>Transaction Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recent = $conn->query("SELECT t.*, m.name, b.title 
                                               FROM transactions t 
                                               JOIN members m ON t.member_id = m.id 
                                               JOIN books b ON t.book_id = b.id 
                                               ORDER BY t.id DESC LIMIT 5");
                        if ($recent->num_rows > 0) {
                            while($row = $recent->fetch_assoc()) {
                                $date = ($row['status'] == 'Returned') ? $row['return_date'] : $row['borrow_date'];
                                echo "<tr>
                                    <td>".date('M d, Y', strtotime($date))."</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['title']}</td>
                                    <td><strong>{$row['status']}</strong></td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align:center;'>No recent activity.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>