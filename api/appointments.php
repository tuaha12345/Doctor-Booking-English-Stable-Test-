<?php
// api/appointments.php — Get appointments list (for admin dashboard)

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/database.php';

$doctor_id = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 1;
$date      = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$action    = isset($_GET['action']) ? $_GET['action'] : 'list';

$db = getDB();

if ($action === 'cancel' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $db->prepare("UPDATE appointments SET status='cancelled' WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    echo json_encode(['success' => true, 'message' => 'Cancelled']);
    $db->close();
    exit();
}

// List appointments
$stmt = $db->prepare("
    SELECT a.*, d.name as doctor_name
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    WHERE a.doctor_id = ? AND a.appointment_date = ?
    ORDER BY a.serial_number ASC
");
$stmt->bind_param('is', $doctor_id, $date);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

echo json_encode([
    'success'      => true,
    'date'         => $date,
    'total'        => count($appointments),
    'appointments' => $appointments
]);

$db->close();
