
<?php
include 'db.php';

$message = "";
$question = "";
$username = "";
$showReset = false;

// STEP 1: Find the username and security question
if (isset($_POST['find_user'])) {

    $username = trim($_POST['username'] ?? '');

    $stmt = $conn->prepare(
        "SELECT recovery_question FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();
        $question = $user['recovery_question'];
        $showReset = true;

    } else {
        $message = "Username not found.";
    }

    $stmt->close();
}

// STEP 2: Verify answer and update password
if (isset($_POST['reset_password'])) {

    $username = trim($_POST['username'] ?? '');
    $answer = strtolower(trim($_POST['recovery_answer'] ?? ''));
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT recovery_question, recovery_answer FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();
        $question = $user['recovery_question'];

        if (!password_verify($answer, $user['recovery_answer'])) {

            $message = "Incorrect security answer.";
            $showReset = true;

        } elseif (strlen($newPassword) < 8) {

            $message = "Password must be at least 8 characters.";
            $showReset = true;

        } elseif ($newPassword !== $confirmPassword) {

            $message = "Passwords do not match.";
            $showReset = true;

        } else {

            $hashedPassword = password_hash(
                $newPassword,
                PASSWORD_DEFAULT
            );

            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE username = ?"
            );

            $update->bind_param("ss", $hashedPassword, $username);

            if ($update->execute()) {
                $message = "Password successfully changed! You can now log in.";
            } else {
                $message = "Password update failed.";
                $showReset = true;
            }

            $update->close();
        }

    } else {
        $message = "Username not found.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - ILIGANZ</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 40px 15px;
        }

        .container {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0 18px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #222;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #555;
        }

        .message {
            color: #b22222;
        }

        a {
            color: #222;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Reset Password</h2>

    <?php if ($message != ""): ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if (!$showReset && !isset($_POST['reset_password'])): ?>

        <form method="POST">

            <label>Enter Username</label>

            <input type="text" name="username" required>

            <button type="submit" name="find_user">
                Find Account
            </button>

        </form>

    <?php elseif ($showReset): ?>

        <form method="POST">

            <input type="hidden" name="username"
                value="<?php echo htmlspecialchars($username); ?>">

            <label>Security Question</label>

            <p>
                <?php echo htmlspecialchars($question); ?>
            </p>

            <label>Security Answer</label>

            <input type="text" name="recovery_answer" required>

            <label>New Password</label>

            <input type="password" name="new_password" required>

            <label>Confirm New Password</label>

            <input type="password" name="confirm_password" required>

            <button type="submit" name="reset_password">
                Change Password
            </button>

        </form>

    <?php endif; ?>

    <p><a href="login.php">Back to Login</a></p>

</div>

</body>
</html>
