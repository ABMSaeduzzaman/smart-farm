<?php
require_once "config.php";
require_login();

$msg = "";
$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $shipment_id = (int)$_POST["shipment_id"];
    $harvest_id = (int)$_POST["harvest_id"];
    $qty = (float)$_POST["quantity_kg"];
    $price = (float)$_POST["unit_price"];

    $stmt = $conn->prepare("INSERT INTO shipment_items (shipment_id, harvest_id, quantity_kg, unit_price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iidd", $shipment_id, $harvest_id, $qty, $price);
    if ($stmt->execute()) {
        $msg = "Shipment item added! Triggers updated stock & revenue.";
    } else {
        $err = "Error: " . $conn->error;
    }
}
render_header("Add Shipment Item");
?>
<div class="card" style="max-width: 520px; margin: 0 auto;">
    <h2 class="page-title">Record Shipment Item</h2>
    <?php if ($msg): ?><div class="alert alert-ok"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if ($err): ?><div class="alert alert-err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Shipment ID</label><input type="number" name="shipment_id" value="1" required></div>
        <div class="form-group"><label>Harvest ID</label><input type="number" name="harvest_id" value="1" required></div>
        <div class="form-group"><label>Quantity (kg)</label><input type="number" step="0.01" name="quantity_kg" value="250" required></div>
        <div class="form-group"><label>Unit Price</label><input type="number" step="0.01" name="unit_price" value="45" required></div>
        <button class="btn-primary" type="submit">Submit Shipment</button>
        <a class="btn-secondary" href="home.php">Back to Dashboard</a>
    </form>
</div>
<?php render_footer(); ?>