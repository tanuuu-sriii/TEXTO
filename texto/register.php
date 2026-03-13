<?php
include "config.php";

if(isset($_POST['register'])){

$username = $_POST['username'];
$phone = $_POST['phone'];
$email = $_POST['email'];

$sql = "INSERT INTO users(username,phone,email) VALUES('$username','$phone','$email')";

if($conn->query($sql)){
$success = "Account Created! Login Now";
}else{
$error = "Error creating user";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>TEXTO Register</title>

<style>

body{
font-family:Arial;
background:#128C7E;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.register-box{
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

.success{
color:green;
}

</style>

</head>

<body>

<div class="register-box">

<h1>TEXTO</h1>

<p>Create Account</p>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
<?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="text" name="phone" maxlength="10" placeholder="Phone Number" required>

<input type="email" name="email" placeholder="Email">

<button name="register">Create Account</button>

</form>

<br>

<a href="login.php">Already have account? Login</a>

</div>

</body>
</html>