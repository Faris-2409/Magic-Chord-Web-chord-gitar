<?php
include 'config.php';
session_start();

$id = $_POST['id'];
$user_id = $_SESSION['user_id'];

$sql = "DELETE FROM comments WHERE id='$id' AND user_id='$user_id'";
if (mysqli_query($conn, $sql)) {
    echo "success";
} else {
    echo "error";
}
?>
