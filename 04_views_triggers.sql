USE smart_farm_db;

DELIMITER //

CREATE TRIGGER trg_after_shipment_item_insert
AFTER INSERT ON shipment_items
FOR EACH ROW
BEGIN
    UPDATE harvests
    SET available_kg = available_kg - NEW.quantity_kg
    WHERE harvest_id = NEW.harvest_id;

    UPDATE shipments
    SET total_amount = (
        SELECT COALESCE(SUM(quantity_kg * unit_price), 0)
        FROM shipment_items
        WHERE shipment_id = NEW.shipment_id
    )
    WHERE shipment_id = NEW.shipment_id;
END //

DELIMITER ;

CREATE OR REPLACE VIEW vw_cycle_profitability AS
SELECT
    cc.cycle_id,
    f.full_name AS farmer_name,
    c.crop_name,
    lp.area_bigha,
    COALESCE(inv.total_cost, 0) AS total_input_cost,
    COALESCE(rev.total_revenue, 0) AS total_sales_revenue,
    COALESCE(rev.total_revenue, 0) - COALESCE(inv.total_cost, 0) AS net_profit_or_loss
FROM crop_cycles cc
JOIN land_plots lp ON cc.plot_id = lp.plot_id
JOIN farmers f ON lp.farmer_id = f.farmer_id
JOIN crops c ON cc.crop_id = c.crop_id
LEFT JOIN (
    SELECT cycle_id, SUM(cost) AS total_cost
    FROM input_logs
    GROUP BY cycle_id
) inv ON cc.cycle_id = inv.cycle_id
LEFT JOIN (
    SELECT h.cycle_id, SUM(si.quantity_kg * si.unit_price) AS total_revenue
    FROM harvests h
    JOIN shipment_items si ON h.harvest_id = si.harvest_id
    GROUP BY h.cycle_id
) rev ON cc.cycle_id = rev.cycle_id;