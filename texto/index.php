<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
header("Location:login.php");
}

$current_user = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>

<title>TEXTO</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body{
font-family: Arial;
margin:0;
background:#ece5dd;
}

.container{
display:flex;
height:100vh;
}

/* LEFT CONTACTS */

.contacts{
width:30%;
background:#fff;
border-right:1px solid #ccc;
overflow-y:auto;
}

.contacts h2{
background:#075e54;
color:white;
padding:15px;
margin:0;
display:flex;
justify-content:space-between;
align-items:center;
}

.logout-btn{
background:red;
color:white;
padding:5px 10px;
border-radius:5px;
text-decoration:none;
font-size:14px;
}

.user{
padding:15px;
border-bottom:1px solid #eee;
cursor:pointer;
}

.user:hover{
background:#f5f5f5;
}

.user a{
text-decoration:none;
color:black;
font-weight:bold;
}

/* unread badge */

.badge{
background:red;
color:white;
padding:3px 8px;
border-radius:50%;
font-size:12px;
margin-left:8px;
}

/* RIGHT CHAT AREA */

.chat-area{
width:70%;
display:flex;
flex-direction:column;
}

.chat-header{
background:#075e54;
color:white;
padding:15px;
display:flex;
justify-content:space-between;
align-items:center;
}

.call-icons i{
margin-left:15px;
cursor:pointer;
font-size:18px;
}

.messages{
flex:1;
padding:20px;
overflow-y:auto;
}

.message{
margin:10px 0;
max-width:60%;
padding:10px;
border-radius:10px;
}

.sent{
background:#dcf8c6;
margin-left:auto;
}

.received{
background:white;
}

.send-box{
padding:15px;
background:#f0f0f0;
display:flex;
}

.send-box input{
width:85%;
padding:10px;
border:none;
border-radius:5px;
}

.send-box button{
padding:10px 15px;
background:#25d366;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
margin-left:10px;
}

</style>

</head>

<body>

<div class="container">

<!-- CONTACTS -->

<div class="contacts">

<h2>
TEXTO
<a href="logout.php" class="logout-btn">Logout</a>
</h2>

<?php

$sql="SELECT * FROM users WHERE user_id != $current_user";
$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

$other_user = $row['user_id'];

/* unread message count */

$unread_sql = "SELECT COUNT(*) as unread FROM messages
WHERE sender_id=$other_user
AND receiver_id=$current_user
AND is_read=0";

$unread_result = $conn->query($unread_sql);
$unread_row = $unread_result->fetch_assoc();
$unread = $unread_row['unread'];

echo "<div class='user'>
<a href='index.php?chat=".$row['user_id']."'>".$row['username'];

if($unread > 0){
echo "<span class='badge'>$unread</span>";
}

echo "</a></div>";

}

?>

</div>

<!-- CHAT AREA -->

<div class="chat-area">

<?php

if(isset($_GET['chat'])){

$receiver=$_GET['chat'];

/* mark messages as read */

$update="UPDATE messages 
SET is_read=1 
WHERE sender_id=$receiver 
AND receiver_id=$current_user";

$conn->query($update);

$user_query="SELECT username FROM users WHERE user_id=$receiver";
$user_result=$conn->query($user_query);
$user=$user_result->fetch_assoc();

?>

<div class="chat-header">

<div>
Chat with <?php echo $user['username']; ?>
</div>

<div class="call-icons">
<i class="fa fa-phone"></i>
<i class="fa fa-video"></i>
</div>

</div>

<div class="messages">

<?php

$sql="SELECT * FROM messages
WHERE (sender_id=$current_user AND receiver_id=$receiver)
OR (sender_id=$receiver AND receiver_id=$current_user)
ORDER BY sent_at";

$result=$conn->query($sql);

while($row=$result->fetch_assoc()){

if($row['sender_id']==$current_user){
echo "<div class='message sent'>".$row['message_text']."</div>";
}else{
echo "<div class='message received'>".$row['message_text']."</div>";
}

}

?>

</div>

<div class="send-box">

<form action="send_message.php" method="POST" style="width:100%; display:flex;">

<input type="hidden" name="receiver_id" value="<?php echo $receiver; ?>">

<input type="text" name="message" placeholder="Type a message..." required>

<button>Send</button>

</form>

</div>

<?php } ?>

</div>

</div>

</body>
</html>