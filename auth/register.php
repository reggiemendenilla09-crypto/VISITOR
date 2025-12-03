<?php
require_once "../includes/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $full_name = trim($_POST["full_name"]);

    if ($username && $password) {
        $check = $pdo->prepare("SELECT id FROM users WHERE username=?");
        $check->execute([$username]);

        if ($check->fetch()) {
            $error = "Username already taken.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, full_name) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hash, $full_name]);
            header("Location: login.php?success=1");
            exit;
        }
    } else {
        $error = "All fields required.";
    }
}
?>

<?php include "../includes/header.php"; ?>
<div class="container">
    <div class="card p-4 mx-auto" style="max-width:420px;">
        <h4>Register</h4>
        <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" class="form-control mb-2" required>

            <label>Username</label>
            <input type="text" name="username" class="form-control mb-2" required>

            <label>Password</label>
            <input type="password" name="password" class="form-control mb-3" required>

            <button class="btn btn-primary w-100">Register</button>
        </form>
        <a href="login.php" class="d-block mt-2">Already registered? Login</a>
    </div>
</div>
</body></html>
