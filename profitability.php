<?php
require_once "config.php";
require_login();

$profit = $conn->query("SELECT * FROM vw_cycle_profitability");
render_header("Cycle Profitability");
?>
<div class="card">
    <h2 class="page-title">Crop Cycle Profitability</h2>
    <table>
        <thead>
            <tr>
                <th>Cycle ID</th><th>Farmer</th><th>Crop</th><th>Area (Bigha)</th>
                <th>Input Cost</th><th>Sales Revenue</th><th>Net Profit / Loss</th>
            </tr>
        </thead>
        <tbody>
            <?php while($r = $profit->fetch_assoc()): ?>
            <tr>
                <td>#<?= $r['cycle_id'] ?></td>
                <td><strong><?= htmlspecialchars($r['farmer_name']) ?></strong></td>
                <td><?= htmlspecialchars($r['crop_name']) ?></td>
                <td><?= $r['area_bigha'] ?></td>
                <td><?= number_format($r['total_input_cost'], 2) ?></td>
                <td><?= number_format($r['total_sales_revenue'], 2) ?></td>
                <td>
                    <span class="badge <?= $r['net_profit_or_loss'] >= 0 ? 'profit' : 'loss' ?>">
                        <?= ($r['net_profit_or_loss'] >= 0 ? '+' : '') . number_format($r['net_profit_or_loss'], 2) ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php render_footer(); ?>