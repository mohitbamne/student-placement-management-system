<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

if(isset($_GET['status']) && isset($_GET['id']))
{
    $status = $_GET['status'];
    $id = $_GET['id'];

    mysqli_query($conn,
    "UPDATE applications
     SET status='$status'
     WHERE id='$id'");
}

$sql = "SELECT applications.*,
        students.name,
        students.branch,
        jobs.job_role,
        companies.company_name

        FROM applications

        INNER JOIN students
        ON applications.student_id = students.id

        INNER JOIN jobs
        ON applications.job_id = jobs.id

        INNER JOIN companies
        ON jobs.company_id = companies.id";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Applications</title>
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

<h1>Student Applications</h1>

<div class="card shadow p-4">

<table class="table table-bordered table-hover">

<tr>
    <th>Student</th>
    <th>Branch</th>
    <th>Company</th>
    <th>Job Role</th>
    <th>Status</th>
    <th>Action</th>
</tr>
<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['branch']; ?></td>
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

<td>

<a href="?id=<?php echo $row['id']; ?>&status=Selected"
class="btn btn-success btn-sm">
Select
</a>

<a href="?id=<?php echo $row['id']; ?>&status=Rejected"
class="btn btn-danger btn-sm">
Reject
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