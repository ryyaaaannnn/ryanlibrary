<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Returned Books - San Beda Alabang</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .main-container {
            background: white;
            margin: 20px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            min-height: 80vh;
        }
        .status-returned {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #e8f5e9; /* Light Green */
            color: #2e7d32;      /* Dark Green */
            text-transform: uppercase;
        }
        /* Search Wrapper consistent with your other pages */
        .search-wrapper {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-wrapper input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 300px;
            outline: none;
        }
    </style>
</head>
<body>
    
    <?php include('includes/sidebar.php'); ?>

    <div class="content">
        <div class="top-bar">
            <span>Transaction Information / Returned Books</span>
            <strong>San Beda College Alabang</strong>
        </div>

        <div class="main-container">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin:0; color:var(--sbu-red);">Returned Books History</h3>
                <button onclick="window.print()" class="btn-action btn-blue">Download Report</button>
            </div>

            <div class="search-wrapper">
                <span>Search History:</span>
                <input type="text" id="historySearch" placeholder="Search by name, ID, or book...">
            </div>

            <div class="card-table">
                <table>
                    <thead>
                        <tr>
                            <th>School ID</th>
                            <th>Borrower Name</th>
                            <th>Book Title</th>
                            <th>Date Borrowed</th>
                            <th>Date Returned</th>
                            <th style="text-align:center;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="historyTableBody">
                        <?php
                        // Sorted by return_date DESC (Latest returns first)
                        $sql = "SELECT t.*, m.name, m.school_id, b.title 
                                FROM transactions t 
                                JOIN members m ON t.member_id = m.id 
                                JOIN books b ON t.book_id = b.id 
                                WHERE t.status = 'Returned'
                                ORDER BY t.return_date DESC";
                        
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td><?php echo $row['school_id']; ?></td>
                                    <td style="font-weight:bold;"><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['title']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['borrow_date'])); ?></td>
                                    <td style="color:var(--sbu-red); font-weight:500;">
                                        <?php echo date('M d, Y', strtotime($row['return_date'])); ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <span class='status-returned'>Returned</span>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center; padding:40px; color:#999;'>No return history found in the system.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            // Live search logic
            $("#historySearch").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#historyTableBody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
</body>
</html>