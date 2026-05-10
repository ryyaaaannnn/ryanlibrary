<?php 
include('db.php'); 

// --- 1. ADD ---
if(isset($_POST['btn_save'])) {
    $sid = mysqli_real_escape_string($conn, $_POST['school_id']);
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $conn->query("INSERT INTO members (school_id, name, type) VALUES ('$sid', '$name', '$type')");
    header("Location: members.php"); exit();
}

// --- 2. EDIT ---
if(isset($_POST['update_member'])) {
    $id = intval($_POST['member_id']);
    $sid = mysqli_real_escape_string($conn, $_POST['school_id']);
    $name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $conn->query("UPDATE members SET school_id='$sid', name='$name', type='$type' WHERE id=$id");
    header("Location: members.php"); exit();
}

// --- 3. DELETE ---
if(isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM members WHERE id = $id");
    header("Location: members.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Members - SBCA</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        table { border-collapse: separate; border-spacing: 0 15px; width: 100%; }
        #memberTableBody tr { box-shadow: 0 4px 8px rgba(0,0,0,0.05); background: white; transition: 0.2s; }
        #memberTableBody tr:hover { transform: translateY(-2px); }
        #memberTableBody td { padding: 20px 15px !important; border-top: 1px solid #eee; border-bottom: 1px solid #eee; }
        #memberTableBody td:first-child { border-left: 1px solid #eee; border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        #memberTableBody td:last-child { border-right: 1px solid #eee; border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        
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
        <div class="top-bar"><span>Home / Members</span><strong>San Beda College Alabang</strong></div>
        <div class="main-container">
            <div class="card-table" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 40px;">
                <h3 style="color:#ce1126; margin-top:0;">Register Member</h3>
                <form method="POST" style="display:flex; gap:15px; align-items:flex-end;">
                    <div style="flex:1;"><label>School ID</label><input type="text" name="school_id" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"></div>
                    <div style="flex:2;"><label>Full Name</label><input type="text" name="fullname" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"></div>
                    <div style="flex:1;"><label>Type</label><select name="type" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;"><option>Student</option><option>Faculty</option><option>Staff</option></select></div>
                    <button type="submit" name="btn_save" class="btn-action btn-blue" style="height:42px;">Save</button>
                </form>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; padding:0 10px;">
                <h3>Directory</h3><input type="text" id="mSearch" placeholder="Search..." style="padding:10px; width:300px; border:1px solid #ddd; border-radius:8px;">
            </div>

            <table>
                <thead><tr style="text-align:left; color:#7f8c8d; font-size:13px;"><th style="padding-left:20px;">ID</th><th>Name</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody id="memberTableBody">
                    <?php $res = $conn->query("SELECT * FROM members ORDER BY id DESC");
                    while($row = $res->fetch_assoc()) {
                        echo "<tr>
                            <td><code>{$row['school_id']}</code></td>
                            <td style='font-weight:bold;'>{$row['name']}</td>
                            <td><span style='background:#f1f2f6; padding:4px 8px; border-radius:4px;'>{$row['type']}</span></td>
                            <td><span style='background:#e8f5e9; color:#2e7d32; padding:5px 12px; border-radius:20px; font-weight:bold; font-size:11px;'>Active</span></td>
                            <td style='white-space:nowrap;'>
                                <a href='javascript:void(0)' class='btn-table btn-edit-theme' onclick=\"openMModal('{$row['id']}', '{$row['school_id']}', '".addslashes($row['name'])."', '{$row['type']}')\">Edit</a>
                                <a href='members.php?delete_id={$row['id']}' class='btn-table btn-delete-theme' onclick='return confirm(\"Delete?\")'>Delete</a>
                            </td>
                        </tr>";
                    } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="mModal" class="modal"><div class="modal-content">
        <h3>Edit Member</h3><hr>
        <form method="POST">
            <input type="hidden" name="member_id" id="m_id">
            <label>School ID</label><input type="text" name="school_id" id="m_sid" style="width:100%; padding:10px; margin:10px 0;">
            <label>Name</label><input type="text" name="fullname" id="m_name" style="width:100%; padding:10px; margin:10px 0;">
            <label>Type</label><select name="type" id="m_type" style="width:100%; padding:10px; margin:10px 0;"><option>Student</option><option>Faculty</option><option>Staff</option></select>
            <div style="text-align:right;"><button type="button" onclick="closeM()" style="padding:10px 20px; background:#ddd; border:none; border-radius:5px;">Cancel</button> <button type="submit" name="update_member" class="btn-action btn-blue">Update</button></div>
        </form>
    </div></div>

    <script>
        function openMModal(id, sid, n, t) { document.getElementById('m_id').value = id; document.getElementById('m_sid').value = sid; document.getElementById('m_name').value = n; document.getElementById('m_type').value = t; document.getElementById('mModal').style.display = "block"; }
        function closeM() { document.getElementById('mModal').style.display = "none"; }
        $(document).ready(function(){ $("#mSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#memberTableBody tr").filter(function() { $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1) });
        }); });
    </script>
</body>
</html>