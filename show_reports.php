
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="stylesheet" href="css/style.css" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap" rel="stylesheet" />

    <title>CITY WATCH - Reports</title>
</head>

<body>

    <header>
        <nav>
            <div class="nav_logo">
                <h1><a href="index.php">CITY WATCH</a></h1>
            </div>

            <ul class="nav_link">
                <li><a href="show_reports.php">REPORTS</a></li>
                <li><a href="#">USER</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="reports">

            <div class="report_box">

                <h1>Reports List</h1>

                <div class="table_container">

                    <table class="report_table">

                        <thead>
                            <tr>
                                <th>Report ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Incident Date Time</th>
                                <th>Submitted At</th>
                                <th>Latitude</th>
                                <th>Longitude</th>
                                <th>Address</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            require_once("DBconnect.php");

                            $sql = "SELECT * FROM report";
                            $result = mysqli_query($conn, $sql);

                            if (mysqli_num_rows($result) > 0) {

                                while ($row = mysqli_fetch_array($result)) {

                            ?>

                            <tr>
                                <td><?php echo htmlspecialchars($row["ReportID"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Title"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Description"]); ?></td>
                                <td><?php echo htmlspecialchars($row["IncidentDateTime"]); ?></td>
                                <td><?php echo htmlspecialchars($row["SubmittedAt"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Latitude"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Longitude"]); ?></td>
                                <td><?php echo htmlspecialchars($row["AddressText"]); ?></td>
                                <td><?php echo htmlspecialchars($row["Status"]); ?></td>
                            </tr>

                            <?php

                                }

                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>
    </main>

</body>
</html>
