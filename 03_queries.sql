USE smart_farm_db;

-- 1. প্রতি crop_cycle-এ মোট ইনপুট খরচ
SELECT
    cc.cycle_id,
    f.full_name AS farmer_name,
    c.crop_name,
    COALESCE(SUM(il.cost), 0) AS total_input_cost
FROM crop_cycles cc
JOIN land_plots lp ON cc.plot_id = lp.plot_id
JOIN farmers f ON lp.farmer_id = f.farmer_id
JOIN crops c ON cc.crop_id = c.crop_id
LEFT JOIN input_logs il ON cc.cycle_id = il.cycle_id
GROUP BY cc.cycle_id, f.full_name, c.crop_name;

-- 2. গুদামে/হাতে বাকি থাকা ফসলের পরিমাণ
SELECT
    h.harvest_id,
    c.crop_name,
    f.full_name AS farmer_name,
    h.quantity_kg AS harvested_kg,
    h.available_kg,
    h.grade
FROM harvests h
JOIN crop_cycles cc ON h.cycle_id = cc.cycle_id
JOIN crops c ON cc.crop_id = c.crop_id
JOIN land_plots lp ON cc.plot_id = lp.plot_id
JOIN farmers f ON lp.farmer_id = f.farmer_id;

-- 3. Buyer অনুযায়ী মোট শিপমেন্ট ভ্যালু ও স্ট্যাটাস
SELECT
    b.buyer_name,
    b.buyer_type,
    s.shipment_id,
    s.status,
    s.total_amount
FROM buyers b
JOIN shipments s ON b.buyer_id = s.buyer_id
ORDER BY s.shipment_date DESC;