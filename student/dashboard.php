<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$student = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM students WHERE id='$student_id'")
);

$total_jobs = mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM jobs")
);

$applied_jobs = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM applications
WHERE student_id='".$student['id']."'
")
);

$selected_jobs = mysqli_num_rows(
mysqli_query($conn,"
SELECT * FROM applications
WHERE student_id='".$student['id']."'
AND status='Selected'
")
);
?>
<?php echo $student['name']; ?>
<!DOCTYPE html>
<html>
<head>

<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="sidebar">
    <a href="my_applications.php">My Applications</a>

<h3>Student Panel</h3>

<a href="dashboard.php">Dashboard</a>
<a href="jobs.php">Jobs</a>
<a href="my_applications.php">My Applications</a>
<a href="../logout.php">Logout</a>

</div>

<div class="main-content">

<h1>
Welcome,
<?php echo $student['name']; ?>
</h1>

<div class="row mt-4">

<div class="col-md-4">
<div class="card shadow p-4">
<h5>Total Jobs</h5>
<h2><?php echo $total_jobs; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-4">
<h5>Applied Jobs</h5>
<h2><?php echo $applied_jobs; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card shadow p-4">
<h5>Selected Jobs</h5>
<h2><?php echo $selected_jobs; ?></h2>
</div>
</div>

</div>

</div>

</body>
</html>