<?php
session_start();
include("../includes/db.php");

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

if(isset($_POST['add_company']))
{
    $company_name = $_POST['company_name'];
    $location = $_POST['location'];
    $package = $_POST['package'];
    $description = $_POST['description'];

    $sql = "INSERT INTO companies(company_name,location,package,description)
            VALUES('$company_name','$location','$package','$description')";

    if(mysqli_query($conn,$sql))
    {
        echo "<h3>Company Added Successfully</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Companies</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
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

    <h1>Add Company</h1>

    <div class="card p-4 shadow mb-4">

        <form method="POST">

            <div class="mb-3">
                <label>Company Name</label>
                <input type="text" name="company_name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Package</label>
                <input type="text" name="package" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <button type="submit" name="add_company" class="btn btn-primary">
                Add Company
            </button>

        </form>

    </div>

    <div class="card p-4 shadow">

        <h2>Company List</h2>

        <table class="table table-bordered table-hover">

            <tr>
                <th>ID</th>
                <th>Company</th>
                <th>Location</th>
                <th>Package</th>
                <th>Action</th>
            </tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM companies");

while($row = mysqli_fetch_assoc($result))
{
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['company_name']; ?></td>
    <td><?php echo $row['location']; ?></td>
    <td><?php echo $row['package']; ?></td>
    <td>
    <a href="delete_company.php?id=<?php echo $row['id']; ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('Delete Company?')">
       Delete
    </a>
</td>
<td>

<a href="edit_company.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_company.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Company?')">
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

</body>
</html>