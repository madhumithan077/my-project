<?php
session_start();

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

// DB connection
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
    $role = "librarian";
    $check = "SELECT * FROM register WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        $message= "This email is already registered";
    }

    // Insert librarian
    $sql = "INSERT INTO register (name, email, password, dob, pno, role) 
            VALUES ('$name', '$email', '$password', '$dob','$pno', '$role')";

    if (mysqli_query($conn, $sql)) {
        $message = "<p style='color:green;'>Librarian Added Successfully!</p>";
    } else {
        $message = "<p style='color:red;'>Tis email is already existed!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Librarian</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f2f6fa;
            margin:0;
           
        }
        .topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
    
}
        .box {
            background: #fff;
            padding: 30px;
            width: 350px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border-radius: 8px;
            margin-top:100px;
        }
        input, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            background: #2a5298;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background:#2a5298;
        }
        h2 {
            color: #2a5298;
            text-align: center;
        }
    </style>

</head>
<body>
    <div class="topbar">Smart Library System</div>
<center>
<div class="box">
    <h2>Add Librarian</h2>

    <?php echo $message; ?>

    <form method="POST">
        

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <label for="dob"></label>
        <input type="date" name="dob" placeholder="Date of Birth" required>
        <input type="pno" name="pno" placeholder="pno" required>


        <button type="submit" name="add">Add Librarian</button>
        
    </form>


<br><center><a href="admindash.php" style="
    display:inline-block;
    margin-bottom:15px;
    padding:8px 15px;
    background:#2a5298;
    color:white;
    text-decoration:none;
    border-radius:4px;
">
🏠 Dashboard
</a></center></div>

</body>
</html>