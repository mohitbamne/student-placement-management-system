<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$job_id = $_GET['job_id'];

$sql = "INSERT INTO applications(student_id,job_id)
        VALUES('$student_id','$job_id')";

if(mysqli_query($conn,$sql))
{
    echo "Application Submitted Successfully";
}
else
{
    echo mysqli_error($conn);
}
?>

<br><br>

<a href="jobs.php">
Back to Jobs
</a>