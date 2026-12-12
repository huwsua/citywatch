<?php
$userID = $_SESSION["UserID"];
$notifications = mysqli_query($conn, "SELECT * FROM NOTIFICATION WHERE UserID = $userID ORDER BY CreatedAt DESC, NotificationNo DESC");
$unread = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM NOTIFICATION WHERE UserID = $userID AND IsRead = 0"));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CITY WATCH</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <a class="logo" href="home.php">CITY WATCH</a>
        <div class="links">
            <a href="home.php">HOME</a>
            <?php if ($_SESSION["Role"] == "Citizen") { ?>
                <a href="create_report.php">MAKE REPORT</a>
            <?php } ?>
            <a href="show_reports.php">REPORTS</a>

            <div class="notification">
                <button type="button" onclick="toggleNotifications()">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                        <path d="M10 21h4"/>
                    </svg>
                    <?php if ($unread > 0) { ?>
                        <span class="count"><?php echo $unread; ?></span>
                    <?php } ?>
                </button>

                <div id="dropdown">
                    <h3>Notifications</h3>
                    <?php while ($n = mysqli_fetch_assoc($notifications)) { ?>
                        <div class="item <?php if ($n["IsRead"] == 0) echo "unread"; ?>">
                            <p><?php echo htmlspecialchars($n["Reason"]); ?></p>
                            <small><?php echo $n["CreatedAt"]; ?></small>
                        </div>
                    <?php } ?>

                    <?php if (mysqli_num_rows($notifications) > 0) { ?>
                        <form class="item" action="mark_read.php" method="post">
                            <input type="submit" value="Mark all as read">
                        </form>
                    <?php } else { ?>
                        <p class="item empty">No notifications yet.</p>
                    <?php } ?>
                </div>
            </div>

            <a href="logout.php">LOGOUT</a>
        </div>
    </nav>

    <script>
        function toggleNotifications() {
            let dropdown = document.getElementById("dropdown");
            if (dropdown.style.display == "block") {
                dropdown.style.display = "none";
            } else {
                dropdown.style.display = "block";
            }
        }

        window.onclick = function(event) {
            if (!event.target.closest(".notification")) {
                document.getElementById("dropdown").style.display = "none";
            }
        }
    </script>
