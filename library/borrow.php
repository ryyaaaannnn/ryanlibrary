<?php 
include('db.php'); 

/* --- THE LOGIC: Checks settings and saves the transaction --- */
if (isset($_POST['process_transaction'])) {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];
    $borrow_date = date('Y-m-d');

    $set_res = $conn->query("SELECT allowable_days FROM settings LIMIT 1");
    $settings = $set_res->fetch_assoc();
    $days = (isset($settings['allowable_days'])) ? (int)$settings['allowable_days'] : 3;

    $due_date = date('Y-m-d', strtotime($borrow_date . " + $days days"));

    // 1. Start a transaction to ensure both updates happen together
    $conn->begin_transaction();

    try {
        // Insert the transaction record
        $sql_trans = "INSERT INTO transactions (member_id, book_id, borrow_date, due_date, status) 
                      VALUES ('$member_id', '$book_id', '$borrow_date', '$due_date', 'Borrowed')";
        
        // Update the book status to 'Borrowed' so it disappears from the list
        $sql_book = "UPDATE books SET status = 'Borrowed' WHERE id = '$book_id'";

        if ($conn->query($sql_trans) && $conn->query($sql_book)) {
            $conn->commit();
            echo "<script>alert('Transaction Processed! Due Date: $due_date'); window.location='borrowed_list.php';</script>";
        } else {
            throw new Exception($conn->error);
        }
    } catch (Exception $e) {
        $conn->rollback();
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Issue Book - Library</title>
    <link rel="stylesheet" href="style.css">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <style>
        .issue-container { 
            max-width: 800px; 
            margin: 50px auto; 
            text-align: center; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .issue-container h1 { font-size: 32px; margin-bottom: 40px; font-weight: bold; }
        
        .form-group { text-align: left; margin-bottom: 30px; width: 100%; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 12px; color: #333; font-size: 16px; }
        
        .select2-container--default .select2-selection--single {
            height: 50px !important; 
            padding: 10px !important;
            border: 1px solid #ccc !important;
            border-radius: 5px !important;
            font-size: 16px !important;
        }
        
        .select2-container {
            width: 100% !important; 
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px !important;
        }

        .btn-process { 
            width: 100%; 
            padding: 18px; 
            background: #ce1126; 
            color: white; 
            border: none; 
            font-size: 20px; 
            font-weight: bold;
            cursor: pointer; 
            margin-top: 10px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn-process:hover { background: #a00d1e; }
    </style>
</head>
<body>

<?php include('includes/sidebar.php'); ?>

<div class="content">
    <div class="issue-container">
        <h1>Issue Book</h1>

        <form action="" method="POST">
            <div class="form-group">
                <label>Search Member (Name or School ID)</label>
                <select name="member_id" class="searchable-select" required>
                    <option value="">Select an option</option>
                    <?php
                    $members = $conn->query("SELECT id, name, school_id FROM members ORDER BY name ASC");
                    while($m = $members->fetch_assoc()) {
                        echo "<option value='{$m['id']}'>{$m['school_id']} - {$m['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Search Book (Title or ISBN)</label>
                <select name="book_id" class="searchable-select" required>
                    <option value="">Select an option</option>
                    <?php
                    /* --- KEY CHANGE: Added WHERE status = 'Available' --- */
                    $books = $conn->query("SELECT id, title FROM books WHERE status = 'Available' ORDER BY title ASC");
                    while($b = $books->fetch_assoc()) {
                        echo "<option value='{$b['id']}'>{$b['title']}</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="process_transaction" class="btn-process">
                Process Transaction
            </button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.searchable-select').select2({
            width: 'resolve'
        });
    });
</script>

</body>
</html>
