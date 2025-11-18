-- SQL to create the registrations table for Countrylink registration form
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    installation_type VARCHAR(100) NOT NULL,
    wifi_router VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    plan VARCHAR(100) NOT NULL,
    plan_duration VARCHAR(50) NOT NULL,
    router_deposit VARCHAR(20),
    plan_amount VARCHAR(20),
    total_amount VARCHAR(20),
    id_proof VARCHAR(255),
    address_proof VARCHAR(255),
    created_at DATETIME NOT NULL
);
