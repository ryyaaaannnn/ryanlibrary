<?php
include('db.php');

if (isset($_POST['borrow_btn'])) {
    $member_id = $_POST['member_id'];
    $book_id = $_POST['book_id'];

    // 1. Fetch settings - forced check
    $set_res = $conn->query("SELECT allowable_days FROM settings LIMIT 1");
    $settings = $set_res->fetch_assoc();
    
    // 2. Assign the days. 
    // We use (int) to force it to be a number.
    $days_to_add = (isset($settings['allowable_days']) && $settings['allowable_days'] > 0) 
                   ? (int)$settings['allowable_days'] 
                   : 3; 

    // --- DEBUGGING LINE (Temporary) ---
    // Uncomment the line below if it still shows 3 days to see what's happening
    // die("Days found in DB: " . $days_to_add); 

    // 3. Calculate the date
    $borrow_date = date('Y-m-d'); 
    $due_date = date('Y-m-d', strtotime($borrow_date . " + $days_to_add days"));

    // 4. Save the transaction
    $sql = "INSERT INTO transactions (member_id, book_id, borrow_date, due_date, status) 
            VALUES ('$member_id', '$book_id', '$borrow_date', '$due_date', 'Borrowed')";

    if ($conn->query($sql)) {
        header("Location: borrowed_list.php?success=1");
    } else {
        echo "SQL Error: " . $conn->error;
    }
}
?>