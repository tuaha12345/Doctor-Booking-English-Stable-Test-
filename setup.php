<?php
// setup.php — Run ONCE

$host = 'localhost';
$user = 'root';       // Change to your MySQL username
$pass = '';           // Change to your MySQL password

$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

$sql_db = "CREATE DATABASE IF NOT EXISTS doctor_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
$conn->query($sql_db);
$conn->select_db('doctor_booking');

$sql_doctors = "CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    specialty VARCHAR(255),
    active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql_doctors);

$sql_appointments = "CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT DEFAULT 1,
    patient_name VARCHAR(255) NOT NULL,
    patient_phone VARCHAR(20) NOT NULL,
    serial_number INT NOT NULL,
    appointment_date DATE NOT NULL,
    status ENUM('booked','cancelled','completed') DEFAULT 'booked',
    vapi_call_id VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
)";
$conn->query($sql_appointments);

// Insert a default doctor
$sql_doc = "INSERT IGNORE INTO doctors (id, name, specialty) VALUES (1, 'Dr. Default', 'General')";
$conn->query($sql_doc);

echo "✅ Database setup complete!<br>";
echo "✅ Tables created: doctors, appointments<br>";
echo "✅ Default doctor inserted.<br><br>";
echo "<strong>Now open: <a href='admin/'>Admin Dashboard</a></strong>";

$conn->close();
