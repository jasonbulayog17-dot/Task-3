<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "hr";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM `view_employee_overview`;";
    $result = $conn->query($sql);
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Views</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Changa+One:ital@0;1&family=Outfit:wght@100..900&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: "Outfit", sans-serif;
            font-weight: 500;
            margin: 0;
            padding: 0;
        }

        html, body {
            background-color: #f2f2f2;
            color: #242424;
            padding: 24px;
        }

        table tr th {
            font-weight: 600;
        }

        table tr td {
            font-weight: 400;
        } 
    </style>
</head>
<body>
    <h1>Employee Overview</h1>

    <table class="table table-bordered">
        <tr>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Job Title</th>
            <th>Employment Date</th>
            <th>Manager Name</th>
            <th>Department Name</th>
            <th>Address</th>
        </tr>

        <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo 
                    "<tr>
                        <td>{$row['employee_id']}</td>
                        <td>{$row['full_name']}</td>
                        <td>{$row['job_title']}</td>
                        <td>{$row['employment_date']}</td>
                        <td>{$row['manager_name']}</td>
                        <td>{$row['department_name']}</td>
                        <td>{$row['address']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No Records Yet</td></tr>";
            }
            $conn->close();
        ?>
    </table>
</body>
</html>