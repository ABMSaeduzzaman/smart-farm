<?php
require_once "config.php";
require_login();

$rows = $conn->query("
    SELECT h.harvest_id, c.crop_name, f.full_name AS farmer_name, h.quantity_kg, h.available_kg, h.grade
    FROM harvests h
    JOIN crop_cycles cc ON h.cycle_id = cc.cycle_id
    JOIN crops c ON cc.crop_id = c.crop_id
    JOIN land_plots lp ON cc.plot_id = lp.plot_id
    JOIN farmers f ON lp.farmer_id = f.farmer_id
");
render_header("Harvest Stock");
?>
<div class="card">
    <h2 class="page-title">Harvest Stock Status</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Crop</th><th>Farmer</th><th>Harvested (kg)</th><th>Available (kg)</th><th>Grade</th></tr>
        </thead>
        <tbody>
            <?php while($r = $rows->fetch_assoc()): ?>
            <tr>
                <td>#<?= $r['harvest_id'] ?></td>
                <td><strong><?= htmlspecialchars($r['crop_name']) ?></strong></td>
                <td><?= htmlspecialchars($r['farmer_name']) ?></td>
                <td><?= $r['quantity_kg'] ?></td>
                <td><?= $r['available_kg'] ?></td>
                <td>Grade <?= htmlspecialchars($r['grade']) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php render_footer(); ?>