<?php include('db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Borrowed Books - San Beda Alabang</title>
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
        /* Search Bar Styling */
        .search-container {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 300px;
            outline: none;
            transition: 0.3s;
        }
        .search-input:focus {
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }
        .status-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    
    <?php include('includes/sidebar.php'); ?>

    <div class="content">
        <div class="top-bar">
            <span>Monitoring / Borrowed Books</span>
            <strong>San Beda College Alabang</strong>
        </div>

        <div class="main-container">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h2>Borrowed Books Monitoring</h2>
                <button onclick="window.print()" class="btn-action btn-red">Print List</button>
            </div>

            <div class="search-container">
                <span>Search:</span>
                <input type="text" id="tableSearch" class="search-input" placeholder="Type name, ID, or book title...">
            </div>

            <div class="card-table">
                <table>
                    <thead>
                        <tr>
                            <th>School ID</th>
                            <th>Borrower Name</th>
                            <th>Book Title</th>
                            <th>Date Borrowed</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="borrowedTable">
                        <?php
                        $sql = "SELECT t.*, m.name, m.school_id, b.title 
                                FROM transactions t 
                                JOIN members m ON t.member_id = m.id 
                                JOIN books b ON t.book_id = b.id 
                                WHERE t.status = 'Borrowed'
                                ORDER BY t.borrow_date DESC";
                        
                        $res = $conn->query($sql);

                        if($res->num_rows > 0) {
                            while($row = $res->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$row['school_id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>{$row['title']}</td>
                                    <td>" . date('M d, Y', strtotime($row['borrow_date'])) . "</td>
                                    <td>" . date('M d, Y', strtotime($row['due_date'])) . "</td>
                                    <td><span class='status-pill'>Borrowed</span></td>
                                    <td>
                                        <a href='return_book.php?id={$row['id']}' class='btn-action btn-blue'>Return Book</a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center; padding:30px;'>No borrowed books found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $("#tableSearch").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#borrowedTable tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });
    </script>
</body>
</html>