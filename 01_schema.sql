CREATE DATABASE IF NOT EXISTS smart_farm_db;
USE smart_farm_db;

CREATE TABLE farmers (
    farmer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    district VARCHAR(60) NOT NULL,
    upazila VARCHAR(60) NOT NULL,
    status ENUM('ACTIVE', 'INACTIVE') DEFAULT 'ACTIVE',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE land_plots (
    plot_id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    plot_name VARCHAR(80) NOT NULL,
    area_bigha DECIMAL(8,2) NOT NULL CHECK (area_bigha > 0),
    soil_type ENUM('LOAM', 'CLAY', 'SANDY', 'SILT') NOT NULL,
    FOREIGN KEY (farmer_id) REFERENCES farmers(farmer_id)
);

CREATE TABLE crops (
    crop_id INT AUTO_INCREMENT PRIMARY KEY,
    crop_name VARCHAR(80) UNIQUE NOT NULL,
    season ENUM('KHARIF_1', 'KHARIF_2', 'RABI') NOT NULL,
    avg_days_to_harvest INT NOT NULL
);

CREATE TABLE crop_cycles (
    cycle_id INT AUTO_INCREMENT PRIMARY KEY,
    plot_id INT NOT NULL,
    crop_id INT NOT NULL,
    sowing_date DATE NOT NULL,
    expected_harvest_date DATE,
    status ENUM('PLANNED', 'GROWING', 'HARVESTED', 'CANCELLED') DEFAULT 'PLANNED',
    FOREIGN KEY (plot_id) REFERENCES land_plots(plot_id),
    FOREIGN KEY (crop_id) REFERENCES crops(crop_id)
);

CREATE TABLE input_logs (
    input_id INT AUTO_INCREMENT PRIMARY KEY,
    cycle_id INT NOT NULL,
    input_type ENUM('SEED', 'FERTILIZER', 'PESTICIDE', 'IRRIGATION') NOT NULL,
    quantity DECIMAL(10,2) NOT NULL CHECK (quantity > 0),
    unit VARCHAR(20) NOT NULL,
    cost DECIMAL(12,2) NOT NULL CHECK (cost >= 0),
    logged_date DATE NOT NULL,
    FOREIGN KEY (cycle_id) REFERENCES crop_cycles(cycle_id)
);

CREATE TABLE harvests (
    harvest_id INT AUTO_INCREMENT PRIMARY KEY,
    cycle_id INT NOT NULL,
    harvest_date DATE NOT NULL,
    quantity_kg DECIMAL(12,2) NOT NULL CHECK (quantity_kg > 0),
    grade ENUM('A', 'B', 'C') DEFAULT 'A',
    available_kg DECIMAL(12,2) NOT NULL CHECK (available_kg >= 0),
    FOREIGN KEY (cycle_id) REFERENCES crop_cycles(cycle_id)
);

CREATE TABLE buyers (
    buyer_id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_name VARCHAR(120) NOT NULL,
    buyer_type ENUM('WHOLESALER', 'RETAILER', 'EXPORTER') NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    market_location VARCHAR(120) NOT NULL
);

CREATE TABLE shipments (
    shipment_id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    shipment_date DATE NOT NULL,
    status ENUM('PENDING', 'IN_TRANSIT', 'DELIVERED') DEFAULT 'PENDING',
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (buyer_id) REFERENCES buyers(buyer_id)
);

CREATE TABLE shipment_items (
    shipment_item_id INT AUTO_INCREMENT PRIMARY KEY,
    shipment_id INT NOT NULL,
    harvest_id INT NOT NULL,
    quantity_kg DECIMAL(12,2) NOT NULL CHECK (quantity_kg > 0),
    unit_price DECIMAL(10,2) NOT NULL CHECK (unit_price > 0),
    FOREIGN KEY (shipment_id) REFERENCES shipments(shipment_id),
    FOREIGN KEY (harvest_id) REFERENCES harvests(harvest_id)
);