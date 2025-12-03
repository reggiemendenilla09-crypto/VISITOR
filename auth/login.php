<?php
require_once "../includes/config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: ../public/index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<?php include "../includes/header.php"; ?>
<div class="container">
    <div class="card p-4 mx-auto" style="max-width:420px;">
        <h4>Login</h4>
        <?php 
        if (isset($_GET["success"])) echo "<div class='alert alert-success'>Registered successfully.</div>";
        if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>";
        ?>
        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" class="form-control mb-2" required>

            <label>Password</label>
            <input type="password" name="password" class="form-control mb-3" required>

            <button class="btn btn-primary w-100">Login</button>
        </form>
        <a href="register.php" class="d-block mt-2">No account? Register</a>
    </div>
</div>
</body></html>
