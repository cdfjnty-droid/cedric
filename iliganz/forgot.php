
<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $question = $_POST['recovery_question'] ?? '';
    $answer = strtolower(trim($_POST['recovery_answer'] ?? ''));
    $new_password = $_POST['new_password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (
            $question == $user['recovery_question'] &&
            password_verify($answer, $user['recovery_answer'])
        ) {

            if (strlen($new_password) < 8) {
                $message = "Password must be at least 8 characters.";
            } else {

                $hashed_password = password_hash(
                    $new_password,
                    PASSWORD_DEFAULT
                );

                $update = $conn->prepare(
                    "UPDATE users SET password = ? WHERE username = ?"
                );

                $update->bind_param("ss", $hashed_password, $username);

                if ($update->execute()) {
                    $message = "Password successfully changed!";
                } else {
                    $message = "Failed to reset password.";
                }

                $update->close();
            }

        } else {
            $message = "Incorrect security question or answer.";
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
    <title>Forgot Password - Iliganz</title>
</head>
<body>

<h2>Forgot Password</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <p>Username:</p>
    <input type="text" name="username" required>

    <p>Security Question:</p>
    <select name="recovery_question" required>
        <option value="">Select your question</option>
        <option value="What is the name of my pet?">What is the name of my pet?</option>
        <option value="What is my mother's maiden name?">What is my mother's maiden name?</option>
        <option value="What is the name of my first love?">What is the name of my first love?</option>
        <option value="What is my favorite food?">What is my favorite food?</option>
    </select>

    <p>Security Answer:</p>
    <input type="text" name="recovery_answer" required>

    <p>New Password:</p>
    <input type="password" name="new_password" minlength="8" required>

    <br><br>

    <button type="submit">Reset Password</button>

</form>

<p><a href="login.php">Back to Login</a></p>

</body>
</html>
