<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "recipe_db");
if (!$conn) {
    die("پەیوەندی سەرکەوتوو نەبوو: " . mysqli_connect_error());
}
?>