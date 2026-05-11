<?php include('config.php');
if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM recipes WHERE id=$id");
}
header("location: index.php");
?>