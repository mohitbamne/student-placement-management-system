<?php
include("../includes/db.php");

$id = $_GET['id'];

if(isset($_POST['update']))
{
    $company_name = $_POST['company_name'];
    $location = $_POST['location'];
    $package = $_POST['package'];

    mysqli_query($conn,"
    UPDATE companies
    SET company_name='$company_name',
        location='$location',
        package='$package'
    WHERE id='$id'
    ");

    header("Location: companies.php");
    exit();
}

$result = mysqli_query($conn,
"SELECT * FROM companies WHERE id='$id'");

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Company</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

<div class="card p-4 shadow">

<h2>Edit Company</h2>

<form method="POST">

<label>Company Name</label>
<input type="text"
name="company_name"
class="form-control"
value="<?php echo $row['company_name']; ?>">

<br>

<label>Location</label>
<input type="text"
name="location"
class="form-control"
value="<?php echo $row['location']; ?>">

<br>

<label>Package</label>
<input type="text"
name="package"
class="form-control"
value="<?php echo $row['package']; ?>">

<br>

<button type="submit"
name="update"
class="btn btn-primary">
Update Company
</button>

</form>

</div>

</div>

</body>
</html>