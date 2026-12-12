<?php
session_start();
require_once("DBconnect.php");

if (isset($_POST["username"]) && isset($_POST["password"])) {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM USER WHERE Email = '$username'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["PasswordHash"])) {
        $userID = $user["UserID"];
        $_SESSION["UserID"] = $userID;
        $_SESSION["Name"] = $user["FirstName"] . " " . $user["LastName"];

        $citizen = mysqli_query($conn, "SELECT * FROM CITIZEN WHERE UserID = $userID");

        if (mysqli_num_rows($citizen) > 0) {
            $_SESSION["Role"] = "Citizen";
        } else {
            $result = mysqli_query($conn, "SELECT ORGANIZATION.OrgID, ORGANIZATION.Name
                                           FROM AUTHORITY_REP
                                           JOIN ORGANIZATION ON ORGANIZATION.OrgID = AUTHORITY_REP.OrgID
                                           WHERE AUTHORITY_REP.UserID = $userID");
            $org = mysqli_fetch_assoc($result);

            $_SESSION["Role"] = "Authority";
            $_SESSION["OrgID"] = $org["OrgID"] ?? 0;
            $_SESSION["OrgName"] = $org["Name"] ?? "";
        }

        header("Location: home.php");
        exit();
    }
}

header("Location: index.php?error=1");
?>
