<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT jobs.*, companies.company_name
        FROM jobs
        INNER JOIN companies
        ON jobs.company_id = companies.id";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Available Jobs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="sidebar">
    <input type="text" placeholder="Search Company">

    <h3>Student Panel</h3>

    <a href="dashboard.php">Dashboard</a>
    <a href="jobs.php">Jobs</a>
    <a href="my_applications.php">My Applications</a>
    <a href="../logout.php">Logout</a>

</div>

<div class="main-content">

<h1>Available Jobs</h1>

<div class="card shadow p-4">

<table class="table table-bordered table-hover">

<tr>
    <th>Company</th>
    <th>Role</th>
    <th>Eligibility</th>
    <th>Deadline</th>
    <th>Action</th>
</tr>
<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['company_name']; ?></td>

<td><?php echo $row['job_role']; ?></td>

<td><?php echo $row['eligibility']; ?></td>

<td><?php echo $row['deadline']; ?></td>

<td>

<a href="apply.php?job_id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">
Apply
</a>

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