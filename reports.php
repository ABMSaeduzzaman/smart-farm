<?php
require_once "config.php";
require_login();

$buyers = $conn->query("
    SELECT b.buyer_name, b.buyer_type, s.shipment_id, s.status, s.total_amount
    FROM buyers b JOIN shipments s ON b.buyer_id = s.buyer_id ORDER BY s.shipment_date DESC
");
render_header("SQL Reports");
?>
<div class="card">
    <h2 class="page-title">Buyer Shipments Summary</h2>
    <table>
        <thead>
            <tr><th>Buyer</th><th>Type</th><th>Shipment ID</th><th>Status</th><th>Total Amount</th></tr>
        </thead>
        <tbody>
            <?php while($r = $buyers->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($r['buyer_name']) ?></strong></td>
                <td><?= htmlspecialchars($r['buyer_type']) ?></td>
                <td>#<?= $r['shipment_id'] ?></td>
                <td><?= htmlspecialchars($r['status']) ?></td>
                <td><?= number_format($r['total_amount'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php render_footer(); ?>