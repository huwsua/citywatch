
<?php
session_start();
require_once('DBconnect.php');

if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user
            WHERE userid = ? AND passwordhash = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ss", $username, $password);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        // Store the logged-in user's ID
        $_SESSION["UserID"] = $row["UserID"];

        header("Location: home.php");
        exit();

    } else {

        header("Location: index.php");
        exit();

    }
}
?>
