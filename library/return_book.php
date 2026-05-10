<?php
include('db.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $date_today = date('Y-m-d');


    $trans = $conn->query("SELECT book_id FROM transactions WHERE id = $id")->fetch_assoc();
    $book_id = $trans['book_id'];


    $conn->query("UPDATE transactions SET status = 'Returned', return_date = '$date_today' WHERE id = $id");


    $conn->query("UPDATE books SET status = 'Available' WHERE id = $book_id");

    header("Location: borrowed_list.php");
}
?>