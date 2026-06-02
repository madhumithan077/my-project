<?php
$conn = mysqli_connect("localhost","root","","library");

if(isset($_POST['entry']))
{
    $email = $_POST['email'];

    $sql = "INSERT INTO entry_log(user_email,entry_date,entry_time)
            VALUES('$email',CURDATE(),CURTIME())";

    mysqli_query($conn,$sql);
    $msg = "Entry Successfully";
}

if(isset($_POST['exit']))
{
    $email = $_POST['email'];

    $sql = "UPDATE entry_log
            SET exit_time = CURTIME()
            WHERE user_email='$email'
            AND entry_date = CURDATE()
            AND exit_time IS NULL";

    mysqli_query($conn,$sql);
    if(mysqli_affected_rows($conn)>0)
        {
    $msg = "Exited Successfully";
        }
    else{
        $msg="User has not entered";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Library Entry</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
margin:0;
justify-content:center;
align-items:center;
height:100vh;
}
.topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
    
}

.container{
 background:#fff;
    width:520px;
    margin:40px auto;
    padding:20px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

h2{
margin-bottom:20px;
color:#2a5298;
}

input{
width:90%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
padding:10px 20px;
margin:5px;
border:none;
border-radius:5px;
cursor:pointer;
}

.entry{
background:#28a745;
color:white;
}

.exit{
background:#dc3545;
color:white;
}

.msg{
color:green;
margin-bottom:10px;
}

</style>

</head>

<body>
    <div class="topbar">Smart Library System</div>
<center>
<div class="container">

<h2>User Entry</h2>

<?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

<form method="post">

<input type="email" name="email" placeholder="Enter User Email" required>

<br>

<button type="submit" name="entry" class="entry">Entry</button>

<button type="submit" name="exit" class="exit">Exit</button>
<a href="libdash.php" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a><br>

</form>

</div>

</body>
</html>