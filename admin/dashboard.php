<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

$company_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM companies"));
$job_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM jobs"));
$app_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM applications"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="sidebar">

    <h3>Admin Panel</h3>

    <a href="dashboard.php">Dashboard</a>
    <a href="companies.php">Companies</a>
    <a href="jobs.php">Jobs</a>
    <a href="applications.php">Applications</a>
    <a href="../logout.php">Logout</a>

</div>

<div class="main-content">

    <h1>Dashboard Overview</h1>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow p-4">
                <h4>Total Companies</h4>
                <h2><?php echo $company_count; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4">
                <h4>Total Jobs</h4>
                <h2><?php echo $job_count; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow p-4">
                <h4>Total Applications</h4>
                <h2><?php echo $app_count; ?></h2>
            </div>
        </div>

    </div>

</div>

</body>
</html>