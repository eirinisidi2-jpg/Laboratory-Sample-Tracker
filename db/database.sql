USE sampledb;

CREATE TABLE samples(
    id INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    sample_type VARCHAR(100) NOT NULL,
    collection_date DATE NOT NULL,
    status VARCHAR(50) NOT NULL,
    received_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );



USE sampledb;

CREATE TABLE users(
    user_id INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(500) NOT NULL
);
