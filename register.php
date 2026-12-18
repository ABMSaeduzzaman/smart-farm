<?php
require_once "config.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $role = trim($_POST["role"] ?? "Farm Manager");
    $password = $_POST["password"] ?? "";

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, role, password_hash) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $email, $role, $hash);

    if ($stmt->execute()) {
        header("Location: index.php?registered=1");
        exit;
    } else {
        $error = "Email already registered or invalid input.";
    }
}

render_header("Register Account", false);
?>
<div class="auth-card">
    <h2>Account Registration</h2>
    <?php if ($error): ?><div class="alert alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Full Name</label><input type="text" name="full_name" required></div>
        <div class="form-group"><label>Email Address</label><input type="email" name="email" required></div>
        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="Farm Manager">Farm Manager</option>
                <option value="Agronomist">Agronomist</option>
                <option value="Logistics Officer">Logistics Officer</option>
            </select>
        </div>
        <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
        <button class="btn-primary" type="submit">Register</button>
    </form>
    <div class="auth-footer">
        Already have an account? <a href="index.php">Login here</a>
    </div>
</div>
</body></html>