<?php include('config.php'); 
if(!isset($_SESSION['user_id'])) header("location: login.php"); ?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <title>Recipe Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
</head>
<body class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>سیستەمی بەڕێوەبردنی ڕەچەتەکان</h2>
        <div>
            <a href="add.php" class="btn btn-primary">زیادکردنی ڕەچەتە</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <table id="myTable" class="table table-striped table-bordered shadow shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ناونیشان</th>
                <th>پێکهاتەکان</th>
                <th>ئامادەکردن</th>
                <th>کردارەکان</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM recipes");
            while($row = mysqli_fetch_assoc($res)){
                echo "<tr>
                    <td>{$row['title']}</td>
                    <td>{$row['ingredients']}</td>
                    <td>{$row['instructions']}</td>
                    <td>
                        <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"ئایا دڵنیایت؟\")'>سڕینەوە</a>
                    </td>
                </tr>";
            } ?>
        </tbody>
    </table>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script> $(document).ready(function(){ $('#myTable').DataTable(); }); </script>
</body>
</html>