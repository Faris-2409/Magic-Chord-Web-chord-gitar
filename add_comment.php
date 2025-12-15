<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "not_logged_in";
    exit;
}

$comment = $_POST['comment'];

$user_id = $_SESSION['user_id'];
$sql = "INSERT INTO comments (id, user_id, comment_text) VALUES (NULL,'$user_id', '$comment')";
if (mysqli_query($conn, $sql)) {
    echo "success";
} else {
    echo "error";
}
?>
