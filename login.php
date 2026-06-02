<?php
session_start();
$error="";
if(isset($_POST['email'])&&isset($_POST['password'])&&isset($_POST['role'])){
// Database connection
$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$email = $_POST['email'];
$password = $_POST['password'];
$role=$_POST['role'];

// Fetch user by email
$sql = "SELECT * FROM register WHERE email='$email' and role='$role'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    
    $user = mysqli_fetch_assoc($result);

    // Verify password
    if (password_verify($password, $user['password'])) {

        // Save login session
        $_SESSION['name'] = $user['name'];
        $_SESSION['role']=$user['role'];
        $_SESSION['email']=$user['email'];

        // Route users
        if ($user['role'] == "user") {
        header("Location:studentdash.php");
        exit;
        } elseif ($user['role'] == "librarian") {
            header("Location:libdash.php");
            exit;
           }elseif($user['role']=="admin")
        {
            header("Location:admindash.php");
            exit;
        }

    } else {
        $error="Incorrect Password!";
    
    }

} else {
    $error="Invalid role or email!";
}

mysqli_close($conn);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Smart Library Login</title>
<style>
    body {
       font-family: Arial;
background:#f4f6f9;
margin:0;
height:100vh;

    }
    .topbar{
        
    background: #d51515cf;
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
}
    .login-container {
        background:#fff;
    width:370px;
    margin-left:auto;
    padding:30px;
    margin-top:120px;
    margin-right:80px;
    border-radius:8px;
    box-shadow:0 0px 10px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #d51515cf;
    }
    input, button {
        width: 100%;
        padding: 12px 15px;
        margin: 8px 0;
        border-radius: 5px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }
    button {
        background: #d56565;
        color: white;
        border: none;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover {
        background:  #d56565;
    }
    .error{
        color: red;
        margin-bottom: 10px;
    }
    select{
        width:100%;
        padding:8px;
        margin-bottom:10px;
    }
</style>
</head>
<body style="
background-image:url('register.jpeg');
background-size:cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;">
<div class="topbar">Smart Library System</div>
    
    <div class="login-container">
       <a href="index.html" style="text-decoration:none;"> X </a><h2>Login</h2>
        <?php if($error !=""){ ?>
            <div class="error"><?php echo $error;?></div>
            <?php } ?>


        <form action="" method="POST">
            <form action="" method="POST">

   
    <select name="role" required>
        <option value="">-- Select Role --</option>
        <option value="admin">Admin</option>
        <option value="librarian">Librarian</option>
        <option value="user">User</option>
    </select>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

