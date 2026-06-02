<?php
session_start();
$error = "";

/* Database connection */
$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

/* Run code only after form submit */
if (isset($_POST['name'], $_POST['email'], $_POST['password'], $_POST['dob'], $_POST['pno'])) {

    $name  = $_POST['name'];
    $email = $_POST['email'];

    /* Check email already exists */
    $check = "SELECT * FROM register WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "This email is already registered";
    }

    
    /* Insert if no error */
    if ($error == "") {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $dob = $_POST['dob'];
        $pno = $_POST['pno'];
        $role = "user";

        $sql = "INSERT INTO register(name,email,password,dob,pno,role)
                VALUES('$name','$email','$password','$dob','$pno','$role')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['email']=$email;
            $_SESSION['role']='user';
            header("Location:studentdash.php");
            exit();
        }
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        body{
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
        .form-container{
           background:#fff;
    width:340px;
    margin-left:auto;
    padding:30px;
    margin-top:120px;
    margin-right:120px;
    border-radius:8px;
    box-shadow:0 0px 10px rgba(0,0,0,0.1);
           
        }
        h2{
            text-align: center;
            margin-bottom: 20px;
            color:  #d51515cf;
        }
        input, button{
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button{
            background: #d56565;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover{
            background: #d56565;
}
        .error{
            color: red;
            text-align: center;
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

<div class="form-container">
    <a href="index.html" style="text-decoration:none;"> X </a>
        <h2>Register</h2>

    <?php if (!empty($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form action="" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="date" name="dob" required>
        <input type="text" name="pno" placeholder="Phone Number" required>
        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>