<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_job']))
{
    $company_id = $_POST['company_id'];
    $job_role = $_POST['job_role'];
    $eligibility = $_POST['eligibility'];
    $deadline = $_POST['deadline'];

    $sql = "INSERT INTO jobs(company_id,job_role,eligibility,deadline)
            VALUES('$company_id','$job_role','$eligibility','$deadline')";

    if(mysqli_query($conn,$sql))
    {
        echo "<h3>Job Added Successfully</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
<title>Jobs Management</title>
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

<h1>Add Job</h1>

<div class="card shadow p-4 mb-4">

<form method="POST">

<div class="mb-3">
<label>Company</label>

<select name="company_id" class="form-control" required>

<option value="">Select Company</option>

<?php
$result = mysqli_query($conn,"SELECT * FROM companies");

while($row = mysqli_fetch_assoc($result))
{
?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['company_name']; ?>
</option>
<?php
}
?>

</select>
</div>

<div class="mb-3">
<label>Job Role</label>
<input type="text" name="job_role" class="form-control" required>
</div>

<div class="mb-3">
<label>Eligibility</label>
<input type="text" name="eligibility" class="form-control" required>
</div>

<div class="mb-3">
<label>Deadline</label>
<input type="date" name="deadline" class="form-control" required>
</div>

<button type="submit"
name="add_job"
class="btn btn-success">
Add Job
</button>

</form>

</div>
<div class="card shadow p-4">

<h2>Job List</h2>

<table class="table table-bordered table-hover">

<tr>
    <th>ID</th>
    <th>Company</th>
    <th>Role</th>
    <th>Eligibility</th>
    <th>Deadline</th>
    <th>Action</th>
</tr>

<?php

$sql = "SELECT jobs.*, companies.company_name
        FROM jobs
        INNER JOIN companies
        ON jobs.company_id = companies.id";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['company_name']; ?></td>
<td><?php echo $row['job_role']; ?></td>
<td><?php echo $row['eligibility']; ?></td>
<td><?php echo $row['deadline']; ?></td>
<td>
    <a href="delete_job.php?id=<?php echo $row['id']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Delete Job?')">
       Delete
    </a>
</td>
<td>

<a href="edit_job.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_job.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Job?')">
Delete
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