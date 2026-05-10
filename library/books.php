<?php 
include('db.php'); 

// --- 1. DELETE LOGIC ---
if(isset($_GET['delete_id'])){
    $id = intval($_GET['delete_id']);
    $book_check = $conn->query("SELECT image FROM books WHERE id = $id");
    if($book_check->num_rows > 0) {
        $book = $book_check->fetch_assoc();
        if($book['image'] != 'default_book.png' && file_exists("uploads/".$book['image'])){
            unlink("uploads/".$book['image']);
        }
        $conn->query("DELETE FROM transactions WHERE book_id = $id");
        $conn->query("DELETE FROM books WHERE id = $id");
    }
    header("Location: books.php");
    exit();
}

// --- 2. ADD LOGIC ---
if(isset($_POST['save'])){
    $t = mysqli_real_escape_string($conn, $_POST['title']); 
    $a = mysqli_real_escape_string($conn, $_POST['author']); 
    $i = mysqli_real_escape_string($conn, $_POST['isbn']);
    $image_name = 'default_book.png';
    if(!empty($_FILES['book_image']['name'])){
        $image_name = time() . '_' . $_FILES['book_image']['name'];
        move_uploaded_file($_FILES['book_image']['tmp_name'], "uploads/" . $image_name);
    }
    $conn->query("INSERT INTO books (title, author, isbn, image, status) VALUES ('$t', '$a', '$i', '$image_name', 'Available')");
    header("Location: books.php");
    exit();
}

// --- 3. EDIT LOGIC ---
if(isset($_POST['update_book'])){
    $id = intval($_POST['book_id']);
    $t = mysqli_real_escape_string($conn, $_POST['title']); 
    $a = mysqli_real_escape_string($conn, $_POST['author']); 
    $i = mysqli_real_escape_string($conn, $_POST['isbn']);
    $conn->query("UPDATE books SET title='$t', author='$a', isbn='$i' WHERE id=$id");
    if(!empty($_FILES['book_image']['name'])){
        $image_name = time() . '_' . $_FILES['book_image']['name'];
        if(move_uploaded_file($_FILES['book_image']['tmp_name'], "uploads/" . $image_name)){
            $old = $conn->query("SELECT image FROM books WHERE id=$id")->fetch_assoc();
            if($old['image'] != 'default_book.png' && file_exists("uploads/".$old['image'])) unlink("uploads/".$old['image']);
            $conn->query("UPDATE books SET image='$image_name' WHERE id=$id");
        }
    }
    header("Location: books.php"); exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Books Management - SBCA</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        table { border-collapse: separate; border-spacing: 0 15px; width: 100%; }
        #bookTableBody tr { box-shadow: 0 4px 8px rgba(0,0,0,0.05); background: white; transition: 0.2s; }
        #bookTableBody tr:hover { transform: translateY(-2px); }
        #bookTableBody td { padding: 15px !important; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
        #bookTableBody td:first-child { border-left: 1px solid #eee; border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        #bookTableBody td:last-child { border-right: 1px solid #eee; border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        
        .btn-table { display: inline-block; width: 85px; padding: 8px 0; text-align: center; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; border: none; cursor: pointer; }
        .btn-edit-theme { background: #f39c12; color: white; margin-right: 5px; }
        .btn-delete-theme { background: #ce1126; color: white; }
        
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 10% auto; padding: 30px; width: 40%; border-radius: 10px; }
    </style>
</head>
<body>
    <?php include('includes/sidebar.php'); ?>
    <div class="content">
        <div class="top-bar"><span>Home / Books</span><strong>San Beda College Alabang</strong></div>
        <div class="main-container">
            <div class="card-table" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 40px;">
                <h3 style="color:#ce1126; margin-top:0;">Add New Book</h3>
                <form method="POST" enctype="multipart/form-data" class="add-book-form">
                    <div class="input-group"><label>Title</label><input type="text" name="title" required></div>
                    <div class="input-group"><label>Author</label><input type="text" name="author" required></div>
                    <div class="input-group"><label>ISBN</label><input type="text" name="isbn" required></div>
                    <div class="input-group"><label>Cover</label><input type="file" name="book_image"></div>
                    <button type="submit" name="save" class="btn-action btn-blue" style="height:45px; margin-top:20px;">Save Book</button>
                </form>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <h3>Book Collection</h3>
                <input type="text" id="bookSearch" placeholder="Search..." style="padding:10px; width:300px; border:1px solid #ddd; border-radius:8px;">
            </div>

            <table>
                <thead><tr style="text-align: left; color: #7f8c8d; font-size: 13px;"><th style="padding-left:20px;">Cover</th><th>Title</th><th>Author</th><th>ISBN</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody id="bookTableBody">
                    <?php
                    $res = $conn->query("SELECT * FROM books ORDER BY id DESC");
                    while($row = $res->fetch_assoc()){
                        $img = 'uploads/' . (!empty($row['image']) ? $row['image'] : 'default_book.png');
                        echo "<tr>
                            <td><img src='$img' style='width:50px; height:70px; object-fit:cover; border-radius:4px;'></td>
                            <td style='font-weight:bold;'>{$row['title']}</td>
                            <td>{$row['author']}</td>
                            <td><code>{$row['isbn']}</code></td>
                            <td><span style='color:".($row['status']=='Available'?'#27ae60':'#f39c12')."; font-weight:bold;'>{$row['status']}</span></td>
                            <td style='white-space:nowrap;'>
                                <a href='javascript:void(0)' class='btn-table btn-edit-theme' onclick=\"openEditModal('{$row['id']}', '".addslashes($row['title'])."', '".addslashes($row['author'])."', '{$row['isbn']}')\">Edit</a>
                                <a href='books.php?delete_id={$row['id']}' class='btn-table btn-delete-theme' onclick='return confirm(\"Delete?\")'>Delete</a>
                            </td>
                        </tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="editModal" class="modal"><div class="modal-content">
        <h3 style="color:#ce1126; margin-top:0;">Edit Book</h3><hr>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="book_id" id="edit_id">
            <label>Title</label><input type="text" name="title" id="edit_title" required style="width:100%; padding:10px; margin:10px 0;">
            <label>Author</label><input type="text" name="author" id="edit_author" required style="width:100%; padding:10px; margin:10px 0;">
            <label>ISBN</label><input type="text" name="isbn" id="edit_isbn" required style="width:100%; padding:10px; margin:10px 0;">
            <label>New Cover (Optional)</label><input type="file" name="book_image" style="margin:10px 0;">
            <div style="text-align:right; margin-top:20px;">
                <button type="button" onclick="closeModal()" style="padding:10px 20px; background:#ddd; border:none; border-radius:5px;">Cancel</button>
                <button type="submit" name="update_book" class="btn-action btn-blue">Update</button>
            </div>
        </form>
    </div></div>

    <script>
        function openEditModal(id, t, a, i) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_title').value = t;
            document.getElementById('edit_author').value = a;
            document.getElementById('edit_isbn').value = i;
            document.getElementById('editModal').style.display = "block";
        }
        function closeModal() { document.getElementById('editModal').style.display = "none"; }
        $(document).ready(function(){ $("#bookSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#bookTableBody tr").filter(function() { $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) });
        }); });
    </script>
</body>
</html>