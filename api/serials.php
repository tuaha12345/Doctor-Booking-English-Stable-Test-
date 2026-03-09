<?php
// api/serials.php — Public endpoint for landing page serial board

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/database.php';

$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 1;
$date      = date('Y-m-d');

$db = getDB();

// Get doctor info
$doc = $db->prepare("SELECT * FROM doctors WHERE id = ? AND active = 1 LIMIT 1");
$doc->bind_param('i', $doctor_id);
$doc->execute();
$doctor = $doc->get_result()->fetch_assoc();

// Get today's booked serials
$stmt = $db->prepare("
    SELECT serial_number, patient_name, created_at
    FROM appointments
    WHERE doctor_id = ? AND appointment_date = ? AND status = 'booked'
    ORDER BY serial_number ASC
");
$stmt->bind_param('is', $doctor_id, $date);
$stmt->execute();
$result = $stmt->get_result();

$serials = [];
while ($row = $result->fetch_assoc()) {
    $serials[] = [
        'serial'  => $row['serial_number'],
        'name'    => $row['patient_name'],
        'time'    => date('h:i A', strtotime($row['created_at']))
    ];
}

echo json_encode([
    'success'     => true,
    'date'        => date('d M Y'),
    'day'         => date('l'),
    'total'       => count($serials),
    'next_serial' => count($serials) + 1,
    'serials'     => $serials,
    'doctor'      => $doctor
]);

$db->close();
