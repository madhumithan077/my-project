<?php
$conn = mysqli_connect("localhost","root","","library");

if(isset($_POST['exit']))
{
    $email = $_POST['email'];

    $sql = "UPDATE entry_log 
            SET exit_time = CURTIME()
            WHERE user_email='$email' 
            AND entry_date = CURDATE()
            AND exit_time IS NULL";

    mysqli_query($conn,$sql);
    echo "Exit time recorded";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Library Exit</title>
</head>

<body>

<h2>Library Exit</h2>

<form method="post">
User Email:
<input type="email" name="email" required>

<br><br>

<button type="submit" name="exit">Mark Exit</button>

</form>

</body>
</html>