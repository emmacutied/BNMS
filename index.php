<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BNMS Dashboard</title>
    <link rel="stylesheet" href="assets.css">
</head>
<body>

<div class="container">

    <div class="sidebar">
        <h3>BNMS<br><small>Barangay Nutrition</small></h3>
        <ul>
            <li class="active">Dashboard</li>
            <li>Residents Profiling</li>
            <li>Record Archive</li>
            <li>Monthly Assessment</li>
            <li>Intervention</li>
            <li>Report Generation</li>
            <li>User Management</li>
            <li>Log Out</li>
        </ul>
    </div>

    <div class="content">

        <div class="cards">
            <div class="card blue">
                <p>Total Residents</p>
                <h2><?= $total ?></h2>
            </div>
            <div class="card green">
                <p>Normal Status</p>
                <h2><?= $normal ?></h2>
            </div>
            <div class="card orange">
                <p>Underweight</p>
                <h2><?= $underweight ?></h2>
            </div>
            <div class="card purple">
                <p>Monthly Assessment</p>
                <h2>Active</h2>
            </div>
        </div>

        <div class="middle">
            <div class="box">
                <h4>Nutritional Status Distribution</h4>
                <p>Normal</p><div class="bar green"></div>
                <p>Underweight</p><div class="bar orange"></div>
                <p>Overweight</p><div class="bar gray"></div>
            </div>

            <div class="box">
                <h4>Quick Statistics</h4>
                <p>Male</p><div class="bar blue"></div>
                <p>Female</p><div class="bar pink"></div>
            </div>
        </div>

        <div class="table-box">
            <h4>Recent Assessment</h4>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Classification</th>
                    <th>Date Assessed</th>
                    <th>Assessed By</th>
                </tr>

                <?php
                $res = $conn->query("SELECT * FROM residents ORDER BY date_assessed DESC LIMIT 5");
                while($row = $res->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['age'] ?></td>
                    <td class="badge"><?= $row['classification'] ?></td>
                    <td><?= $row['date_assessed'] ?></td>
                    <td><?= $row['assessed_by'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </div>
</div>

<script src="assets.js"></script>
</body>
</html>
