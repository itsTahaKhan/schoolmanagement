<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>The Merit School</title>

</head>

<body>

<div class="sidebar">
    <h2>The Merit School</h2>
    <a href="index.php">Dashboard</a>
    <div class="menu-item">
    <a href="#" class="menu-link" id="studentsMenu">Students</a>

    <div class="submenu" id="studentsSubmenu">
        <a href="students.php">All Students</a>
        <a href="#">Add Student</a>
        <a href="#">Student Report</a>
    </div>
</div>
    <a href="#">Attendance</a>
    <a href="#">Results</a>
    <a href="#">Fees</a>
    <a href="#">Notices</a>
    <a href="#">Timetable</a>
    <a href="#">Parents</a>
    <a href="#">Logout</a>
</div>
Navbar
<div class="navbar">
    <h3>Dashboard</h3>
    <div class="user">Admin</div>
</div>
<!-- Main Content -->
<div class="main">

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <h4>Total Students</h4>
            <p>1200</p>
        </div>

        <div class="card">
            <h4>Teachers</h4>
            <p>45</p>
        </div>

        <div class="card">
            <h4>Today Attendance</h4>
            <p>91%</p>
        </div>

        <div class="card">
            <h4>Pending Fees</h4>
            <p>PKR 150,000</p>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="section">
        <h3>Recent Activity</h3>
        <table>
            <tr>
                <th>Name</th>
                <th>Action</th>
                <th>Date</th>
            </tr>
            <tr>
                <td>Ali</td>
                <td>Marked Present</td>
                <td>Today</td>
            </tr>
            <tr>
                <td>Sara</td>
                <td>Paid Fees</td>
                <td>Today</td>
            </tr>
            <tr>
                <td>Ahmed</td>
                <td>New Admission</td>
                <td>Yesterday</td>
            </tr>
        </table>
    </div>

    <!-- Notices -->
    <div class="section">
        <h3>Latest Notices</h3>
        <p>- School will remain closed on Friday</p>
        <p>- Monthly test starting next week</p>
    </div>

</div>
<div class="footer">
    © 2026 SchoolSys — All rights reserved
</div>




<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap 5.3 -->
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap JS (REQUIRED for modal) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<link rel="stylesheet" href="css/styling.css">

<!-- DataTables CDNs -->
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<!-- Custom js -->
<script src='./js/students.js'> </script>

</body>
</html>