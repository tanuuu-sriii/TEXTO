<?php
session_start();
include "config.php";

$sender = $_SESSION['user_id'];
$receiver = $_POST['receiver_id'];
$message = $_POST['message'];

/* insert message with unread status */

$sql = "INSERT INTO messages(sender_id,receiver_id,message_text,is_read)
VALUES('$sender','$receiver','$message',0)";

$conn->query($sql);

/* redirect back to chat */

header("Location:index.php?chat=$receiver");
?>