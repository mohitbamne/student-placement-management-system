<?php
include("includes/db.php");

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $branch = $_POST['branch'];
    $cgpa = $_POST['cgpa'];

    $sql = "INSERT INTO students(name,email,password,branch,cgpa)
            VALUES('$name','$email','$password','$branch','$cgpa')";

    if(mysqli_query($conn,$sql))
    {
        echo "<h3>Registration Successful</h3>";
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration Form</h2>

<form method="POST">

    Name:<br>
    <input type="text" name="name" required>
    <br><br>

    Email:<br>
    <input type="email" name="email" required>
    <br><br>

    Password:<br>
    <input type="password" name="password" required>
    <br><br>

    Branch:<br>
    <input type="text" name="branch" required>
    <br><br>

    CGPA:<br>
    <input type="text" name="cgpa" required>
    <br><br>

    <input type="submit" name="register" value="Register">

</form>

</body>
</html>