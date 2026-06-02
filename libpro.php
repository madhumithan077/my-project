<?php
session_start();

// DB connection
$conn = mysqli_connect("localhost", "root", "", "library");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Security check (Librarian only)
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'librarian') {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// Fetch user details
$result = mysqli_query($conn, "
    SELECT name, email, dob, pno 
    FROM register 
    WHERE email='$email'
");
$user = mysqli_fetch_assoc($result);

// Edit mode check
$editMode = false;
if (isset($_GET['edit'])) {
    $editMode = true;
}

// Update profile
if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $dob  = $_POST['dob'];
    $pno  = $_POST['pno'];

    mysqli_query($conn, "
        UPDATE register 
        SET name='$name', dob='$dob', pno='$pno' 
        WHERE email='$email'
    ");

    header("Location: libpro.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

<style>
body{
    margin:0;
    font-family:Segoe UI, sans-serif;
    background:#f2f6fa;
}
.topbar{
    background:linear-gradient(to right,#1e3c72,#2a5298);
    color:white;
    text-align:center;
    padding:15px 25px;
    font-size:22px;
}

.container{
    max-width:600px;
    margin:60px auto;
}

.profile-card{
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 8px 18px rgba(0,0,0,0.12);
}

.profile-card h2{
    color:#2a5298;
    margin-bottom:25px;
}

.profile-row{
    display:flex;
    align-items:center;
    margin-bottom:15px;
}

.profile-row label{
    width:160px;
    font-weight:600;
    color:#333;
}

.profile-row span{
    color:#555;
}

.profile-row input{
    padding:6px;
    width:100%;
}

.btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 18px;
    background:#2a5298;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    border:none;
    cursor:pointer;
}

.btn.cancel{
    background:#2a5298;
}

.btn:hover{
    opacity:0.9;
}
</style>
</head>

<body>
<div class="topbar">Smart Library System</div>
<div class="container">
    <div class="profile-card">
        <h2>My Profile</h2>

        <form method="POST">

        <!-- Name -->
        <div class="profile-row">
            <label>Name:</label>
            <?php if ($editMode) { ?>
                <input type="text" name="name" value="<?= $user['name']; ?>" required>
            <?php } else { ?>
                <span><?= $user['name']; ?></span>
            <?php } ?>
        </div>

        <!-- Email (Read-only) -->
        <div class="profile-row">
            <label>Email:</label>
            <span><?= $user['email']; ?></span>
        </div>

        <!-- DOB -->
        <div class="profile-row">
            <label>Date of Birth:</label>
            <?php if ($editMode) { ?>
                <input type="date" name="dob" value="<?= $user['dob']; ?>" required>
            <?php } else { ?>
                <span><?= $user['dob']; ?></span>
            <?php } ?>
        </div>

        <!-- Phone -->
        <div class="profile-row">
            <label>Phone Number:</label>
            <?php if ($editMode) { ?>
                <input type="text" name="pno" value="<?= $user['pno']; ?>" required>
            <?php } else { ?>
                <span><?= $user['pno']; ?></span>
            <?php } ?>
        </div>

        <!-- Buttons -->
        <?php if ($editMode) { ?>
            <button type="submit" name="update" class="btn">Save Changes</button>
            <a href="libpro.php" class="btn cancel">Cancel</a>
        <?php } else { ?>
            <a href="libpro.php?edit=true" class="btn">Edit Profile</a>
        <?php } ?>

        <a href="libdash.php" class="btn">← Back to Dashboard</a>

        </form>
    </div>
</div>

</body>
</html>