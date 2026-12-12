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
        <a class="logo" href="index.php">CITY WATCH</a>
    </nav>

    <main>
        <div class="box small">
            <h1>Login</h1>

            <?php if (isset($_GET["error"])) { ?>
                <p class="error">Wrong username or password</p>
            <?php } ?>

            <form action="login.php" method="post">
                <input type="text" id="username" name="username" placeholder="username" required>
                <input type="password" id="password" name="password" placeholder="password" required>
                <input type="submit" value="Submit">
            </form>

            <button type="button" onclick="fillLogin('citizen1', 'citizen123')">Citizen</button>
            <button type="button" onclick="fillLogin('authority1', 'fire123')">Authority</button>
        </div>
    </main>

    <script>
        function fillLogin(username, password) {
            document.getElementById("username").value = username;
            document.getElementById("password").value = password;
        }
    </script>
</body>
</html>
