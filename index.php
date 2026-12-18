<?php
require_once "config.php";
if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT user_id, full_name, password_hash FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($user = $res->fetch_assoc()) {
        if (password_verify($password, $user["password_hash"])) {
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["user_name"] = $user["full_name"];
            header("Location: home.php");
            exit;
        }
    }
    $error = "Invalid email or password.";
}

render_header("Farm Manager Login", false);
?>
<div class="auth-card">
    <h2>Farm Manager Login</h2>
    <?php if ($error): ?><div class="alert alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (isset($_GET["registered"])): ?><div class="alert alert-ok">Registration successful! Please log in.</div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required placeholder="manager@smartfarm.local">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button class="btn-primary" type="submit">Login</button>
    </form>
    <div class="auth-footer">
        Don't have an account? <a href="register.php">Register here</a>
    </div>
</div>
</body></html>