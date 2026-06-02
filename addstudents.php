<?php
session_start();
$error = "";

/* Database connection */
$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
$message = "";

// When form is submitted
if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $dob = $_POST['dob'];
    $pno=$_POST['pno'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "user";
    $check = "SELECT * FROM register WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $error = "This email is already registered";
    }

    // Insert librarian
    $sql = "INSERT INTO register(name, email, password, dob, pno, role) 
            VALUES ('$name', '$email', '$password', '$dob','$pno', '$role')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p style='color:green;'>User Added Successfully!</p>";
    } else {
        $message = "<p style='color:red;'>This email is already existed!</p>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        h2{
           color:#2a5298;
        }
        body{
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f2f5;
            margin:0;
        }
         .topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
}
        .form-container{
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 350px;
            margin-top:120px;
        }
        h2{
            text-align: center;
            margin-bottom: 20px;
        }
        input, button{
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button{
            background:  #2a5298;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover{
            background: #2a5298;
        }
        .error{
            color: red;
            text-align: center;
        }
    </style>
</head>

<body>
<div class="topbar">Smart Library System</div><center>
<div class="form-container">
    <h2>Register</h2>
    <?php echo $message; ?>

    <?php if (!empty($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form action="" method="post">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="date" name="dob" required>
        <input type="text" name="pno" placeholder="Phone Number" required>
        <button type="submit" name="add">Register</button>
    </form>
    <center><a href="libdash.php" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background: #2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a><br>
    </center>
</div>

</body>
</html>