
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION['username']);
?>

<!DOCTYPE html>
<html>
<head>
    <title> Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
        }

        header {
            background: #222;
            color: white;
            padding: 20px 40px;
        }

        main {
            max-width: 850px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .welcome, .info {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .menu {
            display: flex;
            gap: 15px;
            margin: 25px 0;
            flex-wrap: wrap;
        }

        .menu a {
            display: inline-block;
            background: #222;
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .menu a:hover {
            background: #555;
        }

        .menu .logout {
            background: #b22222;
        }

        .menu .logout:hover {
            background: #8b0000;
        }

        @media(max-width: 500px) {
            .menu {
                flex-direction: column;
            }

            .menu a {
                text-align: center;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>ILIGANZ</h2>
</header>

<main>

    <div class="welcome">
        <h1>Welcome, <?php echo $username; ?>!</h1>
        <p>You are successfully logged in.</p>
    </div>

    <h2>Navigation</h2>

    <div class="menu">

        <a href="http://localhost/iliganz/dashboard.php">
            Home
        </a>

        <a href="http://localhost/iliganz/disable.php">
            Reset Password
        </a>

        <a href="http://localhost/iliganz/logout.php" class="logout">
            Logout
        </a>

    </div>

    <div class="info">
        <h2>Account Information</h2>

        <p>
            <strong>Username:</strong>
            <?php echo $username; ?>
        </p>

        <p><strong>Account Status:</strong> Active</p>

        <p><strong>Login Status:</strong> Logged In</p>
    </div>

</main>

</body>
</html>
