<?php
session_start();
include "config.php";

if(isset($_POST['login'])){

$phone = $_POST['phone'];

$sql = "SELECT * FROM users WHERE phone='$phone'";
$result = $conn->query($sql);

if($result->num_rows > 0){

$user = $result->fetch_assoc();

$_SESSION['user_id'] = $user['user_id'];
$_SESSION['username'] = $user['username'];

header("Location:index.php");

}else{
$error="User not found";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>TEXTO Login</title>

<style>

body{
font-family:Arial;
background:#128C7E;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.login-box{
background:white;
padding:40px;
border-radius:10px;
width:300px;
text-align:center;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h1{
color:#075E54;
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#25D366;
border:none;
color:white;
font-size:16px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#1ebc57;
}

a{
text-decoration:none;
color:#075E54;
}

.error{
color:red;
}

</style>

</head>

<body>

<div class="login-box">

<h1>TEXTO</h1>

<p>Login with Phone</p>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<input type="text" name="phone" placeholder="Enter Phone Number" required>

<button name="login">Login</button>

</form>

<br>

<a href="register.php">Create Account</a>

</div>

</body>
</html>