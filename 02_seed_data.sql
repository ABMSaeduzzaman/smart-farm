USE smart_farm_db;

INSERT INTO farmers (full_name, phone, district, upazila, status) VALUES
('Karim Mia', '01711000001', 'Bogura', 'Shibganj', 'ACTIVE'),
('Rafiqul Islam', '01711000002', 'Rajshahi', 'Paba', 'ACTIVE'),
('Salma Begum', '01711000003', 'Jashore', 'Jhikargachha', 'ACTIVE');

INSERT INTO land_plots (farmer_id, plot_name, area_bigha, soil_type) VALUES
(1, 'North Bil Plot', 5.00, 'LOAM'),
(1, 'Canal Side Plot', 3.50, 'SILT'),
(2, 'Mango Orchard Edge', 6.00, 'LOAM'),
(3, 'Flower Belt Plot', 4.00, 'CLAY');

INSERT INTO crops (crop_name, season, avg_days_to_harvest) VALUES
('Potato', 'RABI', 95),
('BRRI Dhan-28', 'RABI', 140),
('Tomato', 'RABI', 85);

INSERT INTO crop_cycles (plot_id, crop_id, sowing_date, expected_harvest_date, status) VALUES
(1, 1, '2026-11-15', '2027-02-20', 'GROWING'),
(2, 3, '2026-10-10', '2027-01-05', 'HARVESTED'),
(3, 2, '2026-11-01', '2027-03-20', 'GROWING'),
(4, 3, '2026-09-20', '2026-12-15', 'HARVESTED');

INSERT INTO input_logs (cycle_id, input_type, quantity, unit, cost, logged_date) VALUES
(1, 'SEED', 250.00, 'kg', 12500.00, '2026-11-15'),
(1, 'FERTILIZER', 180.00, 'kg', 7200.00, '2026-12-01'),
(2, 'SEED', 12.00, 'kg', 4800.00, '2026-10-10'),
(2, 'IRRIGATION', 4.00, 'cycles', 3200.00, '2026-11-10'),
(3, 'FERTILIZER', 220.00, 'kg', 8800.00, '2026-11-20'),
(4, 'PESTICIDE', 10.00, 'liters', 5500.00, '2026-10-25');

INSERT INTO harvests (cycle_id, harvest_date, quantity_kg, grade, available_kg) VALUES
(2, '2026-12-10', 4200.00, 'A', 4200.00),
(4, '2026-12-14', 3100.00, 'A', 3100.00);

INSERT INTO buyers (buyer_name, buyer_type, phone, market_location) VALUES
('Shyam Bazar Agro Traders', 'WHOLESALER', '01811000001', 'Dhaka'),
('FreshMart Retail Supply', 'RETAILER', '01811000002', 'Chattogram');

INSERT INTO shipments (buyer_id, shipment_date, status, total_amount) VALUES
(1, '2026-12-15', 'IN_TRANSIT', 0.00),
(2, '2026-12-16', 'PENDING', 0.00);