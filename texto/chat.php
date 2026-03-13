<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location:login.php");
}

$current_user=$_SESSION['user_id'];
$other_user=$_GET['user_id'];

$chat=$conn->query("
SELECT * FROM chats 
WHERE (user1_id=$current_user AND user2_id=$other_user)
OR (user1_id=$other_user AND user2_id=$current_user)
");

if($chat->num_rows==0){

$conn->query("
INSERT INTO chats(user1_id,user2_id)
VALUES($current_user,$other_user)
");

$chat_id=$conn->insert_id;

}else{

$data=$chat->fetch_assoc();
$chat_id=$data['chat_id'];

}

if(isset($_POST['message'])){

$msg=$_POST['message'];

$conn->query("
INSERT INTO messages(chat_id,sender_id,receiver_id,message_text)
VALUES($chat_id,$current_user,$other_user,'$msg')
");

}

$conn->query("
UPDATE messages 
SET is_read=1 
WHERE receiver_id=$current_user 
AND sender_id=$other_user
");

$messages=$conn->query("
SELECT * FROM messages
WHERE chat_id=$chat_id
ORDER BY sent_at ASC
");

$user=$conn->query("SELECT username FROM users WHERE user_id=$other_user")->fetch_assoc();
?>

<h2>Chat with <?php echo $user['username']; ?></h2>

<a href="index.php">Back</a>

<hr>

<div style="height:400px;overflow:auto;border:1px solid gray;padding:10px;">

<?php

while($row=$messages->fetch_assoc()){

if($row['sender_id']==$current_user){

echo "<p style='text-align:right;background:#dcf8c6;padding:5px'>".$row['message_text']."<br>".$row['sent_at']."</p>";

}else{

echo "<p style='background:#eee;padding:5px'>".$row['message_text']."<br>".$row['sent_at']."</p>";

}

}

?>

</div>

<form method="POST">

<input type="text" name="message" placeholder="Type message" required>

<button>Send</button>

</form>