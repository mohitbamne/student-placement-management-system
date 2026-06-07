<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Placement Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:#f5f7fb;
}

.navbar{
    background:#0f172a;
}

.navbar-brand{
    font-weight:700;
    color:white !important;
}


.hero{
    min-height:85vh;
    display:flex;
    align-items:center;
    background:linear-gradient(rgba(15,23,42,0.85),
    rgba(15,23,42,0.85)),
    url("https://images.unsplash.com/photo-1523240795612-9a054b0db644");
    background-size:cover;
    background-position:center;
    color:white;
}

.hero h1{
    font-size:55px;
    font-weight:700;
}

.hero p{
    font-size:18px;
    margin-top:15px;
}



.section-title{
    text-align:center;
    margin-bottom:40px;
    font-weight:700;
}



.feature-card{
    border:none;
    border-radius:15px;
    transition:.3s;
}

.feature-card:hover{
    transform:translateY(-8px);
}

.stats{
    background:white;
    padding:60px 0;
}

.stat-box h2{
    color:#2563eb;
    font-weight:bold;
}



.footer{
    background:#0f172a;
    color:white;
    padding:20px;
    text-align:center;
    margin-top:50px;
}

</style>

</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark">

<div class="container">

<a class="navbar-brand" href="#">
🎓 Placement Cell
</a>

<div>

<a href="login.php" class="btn btn-primary me-2">
Student Login
</a>

<a href="admin/login.php" class="btn btn-warning">
Admin Login
</a>

</div>

</div>

</nav>


<section class="hero">

<div class="container">

<div class="row">

<div class="col-md-7">

<h1>
Student Placement Management System
</h1>

<p>
A centralized platform for students, recruiters and placement officers
to manage campus recruitment activities efficiently.
</p>

<div class="mt-4">

<a href="login.php"
class="btn btn-primary btn-lg me-2">
Student Portal
</a>

<a href="admin/login.php"
class="btn btn-outline-light btn-lg">
Admin Portal
</a>

</div>

</div>

</div>

</div>

</section>


<section class="container py-5">

<h2 class="section-title">
About Placement Cell
</h2>

<p class="text-center">
The Placement Management System is designed to simplify the campus
recruitment process by providing a single platform for students,
companies and placement administrators. Students can apply for jobs,
track applications and view placement status while administrators can
manage companies and recruitment drives.
</p>

</section>


<section class="container py-5">

<h2 class="section-title">
Portal Features
</h2>

<div class="row">

<div class="col-md-3 mb-4">
<div class="card feature-card shadow p-4 text-center">
<h5>Student Portal</h5>
<p>Registration, Login and Dashboard</p>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card feature-card shadow p-4 text-center">
<h5>Company Management</h5>
<p>Add and Manage Recruiters</p>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card feature-card shadow p-4 text-center">
<h5>Job Management</h5>
<p>Post and Manage Openings</p>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card feature-card shadow p-4 text-center">
<h5>Application Tracking</h5>
<p>Monitor Student Applications</p>
</div>
</div>

</div>

</section>


<section class="container py-5">

<h2 class="section-title">
Top Recruiters
</h2>

<div class="row text-center">

<div class="col-md-3 mb-3">
<div class="card shadow-sm p-3">TCS</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow-sm p-3">Infosys</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow-sm p-3">Wipro</div>
</div>

<div class="col-md-3 mb-3">
<div class="card shadow-sm p-3">Accenture</div>
</div>

</div>

</section>

<section class="stats">

<div class="container">

<div class="row text-center">

<div class="col-md-4 stat-box">
<h2>100+</h2>
<p>Students Registered</p>
</div>

<div class="col-md-4 stat-box">
<h2>25+</h2>
<p>Companies</p>
</div>

<div class="col-md-4 stat-box">
<h2>50+</h2>
<p>Job Opportunities</p>
</div>

</div>

</div>

</section>

<div class="footer">

Student Placement Management System<br>
Department of Computer Science

</div>

</body>
</html>