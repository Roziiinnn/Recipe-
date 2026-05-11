<?php include('config.php');
if(isset($_POST['add'])){
    $t = $_POST['t']; $ing = $_POST['ing']; $ins = $_POST['ins'];
    $uid = $_SESSION['user_id'];
    mysqli_query($conn, "INSERT INTO recipes (title, ingredients, instructions, user_id) VALUES ('$t', '$ing', '$ins', '$uid')");
    header("location: index.php");
} ?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <div class="card p-4 shadow mx-auto" style="max-width:600px;">
        <h3>زیادکردنی ڕەچەتەی نوێ</h3>
        <form method="post">
            <input type="text" name="t" placeholder="ناونیشانی خواردن" class="form-control mb-3" required>
            <textarea name="ing" placeholder="پێکهاتەکان" class="form-control mb-3" rows="3"></textarea>
            <textarea name="ins" placeholder="چۆنیەتی ئامادەکردن" class="form-control mb-3" rows="5"></textarea>
            <button name="add" class="btn btn-success w-100">پاشەکەوتکردن</button>
            <a href="index.php" class="btn btn-link w-100 mt-2 text-decoration-none">گەڕانەوە</a>
        </form>
    </div>
</body>
</html>