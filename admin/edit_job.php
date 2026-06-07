<?php
include("../includes/db.php");

$id = $_GET['id'];

if(isset($_POST['update']))
{
    $job_role = $_POST['job_role'];
    $eligibility = $_POST['eligibility'];
    $deadline = $_POST['deadline'];

    mysqli_query($conn,"
    UPDATE jobs
    SET job_role='$job_role',
        eligibility='$eligibility',
        deadline='$deadline'
    WHERE id='$id'
    ");

    header("Location: jobs.php");
    exit();
}

$result = mysqli_query($conn,
"SELECT * FROM jobs WHERE id='$id'");

$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Job</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="card p-4 shadow">

<h2>Edit Job</h2>

<form method="POST">

<label>Job Role</label>
<input type="text"
name="job_role"
class="form-control"
value="<?php echo $row['job_role']; ?>">

<br>

<label>Eligibility</label>
<input type="text"
name="eligibility"
class="form-control"
value="<?php echo $row['eligibility']; ?>">

<br>

<label>Deadline</label>
<input type="date"
name="deadline"
class="form-control"
value="<?php echo $row['deadline']; ?>">

<br>

<button type="submit"
name="update"
class="btn btn-primary">
Update Job
</button>

</form>

</div>

</div>

</body>
</html>