<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$sql = "SELECT applications.*,
        jobs.job_role,
        companies.company_name

        FROM applications

        INNER JOIN jobs
        ON applications.job_id = jobs.id

        INNER JOIN companies
        ON jobs.company_id = companies.id

        WHERE applications.student_id='$student_id'";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>My Applications</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="sidebar">

    <h3>Student Panel</h3>

    <a href="dashboard.php">Dashboard</a>
    <a href="jobs.php">Jobs</a>
    <a href="my_applications.php">My Applications</a>
    <a href="../logout.php">Logout</a>

</div>

<div class="main-content">

<h1>My Applications</h1>

<div class="card shadow p-4">

<table class="table table-bordered table-hover">

<tr>
    <th>Company</th>
    <th>Job Role</th>
    <th>Status</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['company_name']; ?></td>

<td><?php echo $row['job_role']; ?></td>

<td>

<?php
if($row['status']=="Selected")
{
    echo '<span class="badge bg-success">Selected</span>';
}
elseif($row['status']=="Rejected")
{
    echo '<span class="badge bg-danger">Rejected</span>';
}
else
{
    echo '<span class="badge bg-warning">Pending</span>';
}
?>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>
</html>