<?php
require_once("auth.php");
require_once("header.php");
?>
    <main>
        <div class="box">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION["Name"]); ?></h1>

            <p class="center">
                <?php echo $_SESSION["Role"]; ?>
                <?php if ($_SESSION["Role"] == "Authority") echo " - " . $_SESSION["OrgName"]; ?>
            </p>

            <div class="cards">
                <?php if ($_SESSION["Role"] == "Citizen") { ?>
                    <a href="create_report.php">Make Report</a>
                <?php } ?>
                <a href="show_reports.php">Reports</a>
            </div>
        </div>
    </main>
</body>
</html>
