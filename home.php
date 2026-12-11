<?php
session_start();
require_once("DBconnect.php");

$userID = $_SESSION["UserID"];

// Retrieve notifications belonging to the logged-in user
$sql = "SELECT NotificationNo, Reason, CreatedAt, IsRead
        FROM notification
        WHERE UserID = ?
        ORDER BY CreatedAt DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $userID);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$notifications = [];
$unreadCount = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $notifications[] = $row;

    if ($row["IsRead"] == 0) {
        $unreadCount++;
    }
}
?>

<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&display=swap"
      rel="stylesheet"
    />
    <title>CITY WATCH</title>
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
          <li class="notification">

          <button class="notification_btn" type="button" onclick="toggleNotifications()">
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                  viewBox="0 0 24 24" fill="none" stroke="white"
                  stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                  <path d="M10 21h4"/>
              </svg>

              <?php if ($unreadCount > 0) { ?>
                  <span class="notification_count"><?php echo $unreadCount; ?></span>
              <?php } ?>
          </button>

        <div class="notification_dropdown" id="notificationDropdown">

            <h3>Notifications</h3>

            <?php if (count($notifications) > 0) { ?>

                <?php foreach ($notifications as $notification) { ?>

                    <div class="notification_item <?php
                        echo $notification["IsRead"] == 0 ? "unread" : "read";
                    ?>">

                        <p>
                            <?php echo htmlspecialchars($notification["Reason"]); ?>
                        </p>

                        <small>
                            <?php echo htmlspecialchars($notification["CreatedAt"]); ?>
                        </small>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <p class="no_notifications">
                    No notifications yet.
                </p>

            <?php } ?>

        </div>
    </li>
        </ul>
      </nav>
    </header>
    <main>
      <section class="home">
          <h1 style="color: white; font-weight:400;">Home Contents Will Be Here</h1>
      </section>
    </main>
    <script>

function toggleNotifications() {

    let dropdown = document.getElementById("notificationDropdown");

    if (dropdown.style.display === "block") {
        dropdown.style.display = "none";
    } else {
        dropdown.style.display = "block";
    }

}

window.onclick = function(event) {

    if (!event.target.closest(".notification")) {

        document.getElementById("notificationDropdown").style.display = "none";

    }

}

</script>
  </body>
</html>
