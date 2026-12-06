
<?php
include 'db.php';

$message = "";

$questions = [
    "What is the name of my pet?",
    "What is my mother's maiden name?",
    "What is the name of my first love?",
    "What is my favorite food?"
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $question = $_POST['recovery_question'] ?? '';
    $answer = strtolower(trim($_POST['recovery_answer'] ?? ''));

    if ($username == "" || $password == "" || $confirm == "" || $answer == "") {
        $message = "Please complete all fields.";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";

    } elseif ($password !== $confirm) {
        $message = "Passwords do not match.";

    } elseif (!in_array($question, $questions, true)) {
        $message = "Please select a valid security question.";

    } else {

        $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Username already exists.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $hashedAnswer = password_hash($answer, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (username, password, recovery_question, recovery_answer)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $username,
                $hashedPassword,
                $question,
                $hashedAnswer
            );

            if ($stmt->execute()) {
                $message = "Registration successful! You can now log in.";
            } else {
                $message = "Registration failed.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - ILIGANZ</title>
</head>
<body>

<h2>ILIGANZ REGISTER</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Confirm Password</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <label>Security Question</label><br>

    <select name="recovery_question" required>
        <option value="">Select a question</option>

        <?php foreach ($questions as $q): ?>
            <option value="<?php echo htmlspecialchars($q); ?>">
                <?php echo htmlspecialchars($q); ?>
            </option>
        <?php endforeach; ?>

    </select><br><br>

    <label>Security Answer</label><br>
    <input type="text" name="recovery_answer" required><br><br>

    <button type="submit">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>
