<?php
// api/book-appointment.php
// Vapi tool webhook (production safe)

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../config/database.php';

/* ────────────────────────
   Log raw request (debug)
──────────────────────── */
$raw = file_get_contents('php://input');
file_put_contents(
    __DIR__ . '/../logs/vapi_requests.log',
    date('Y-m-d H:i:s') . " | " . $raw . "\n\n",
    FILE_APPEND
);

$body = json_decode($raw, true);

/* ────────────────────────
   Defaults
──────────────────────── */
$name        = null;
$phone       = null;
$doctor_id   = 1;
$toolCallId  = '';
$today       = date('Y-m-d');

/* ────────────────────────
   Direct test format
──────────────────────── */
if (isset($body['name'])) {
    $name      = $body['name'];
    $phone     = $body['phone'] ?? '';
    $doctor_id = $body['doctor_id'] ?? 1;
}

/* ────────────────────────
   Vapi tool call format
──────────────────────── */
if (isset($body['message']['toolCalls'])) {
    foreach ($body['message']['toolCalls'] as $toolCall) {
        if (
            isset($toolCall['function']['name']) &&
            $toolCall['function']['name'] === 'book_appointment'
        ) {
            $args = $toolCall['function']['arguments'];
            if (is_string($args)) {
                $args = json_decode($args, true);
            }

            $name        = $args['name']        ?? null;
            $phone       = $args['phone']       ?? null;
            $doctor_id   = $args['doctor_id']   ?? 1;
            $toolCallId  = $toolCall['id']      ?? '';
        }
    }
}

/* ────────────────────────
   Validation
──────────────────────── */
if (empty($name) || empty($phone)) {
    echo json_encode([
        'results' => [[
            'toolCallId' => $toolCallId,
            'result'     => 'নাম এবং ফোন নম্বর দেওয়া আবশ্যক।'
        ]]
    ]);
    exit();
}

/* ────────────────────────
   Sanitize
──────────────────────── */
$name      = trim(strip_tags($name));
$phone     = preg_replace('/[^0-9]/', '', $phone);
$doctor_id = (int)$doctor_id;

/* ✅ Bangladeshi phone validation */
if (!preg_match('/^01[3-9][0-9]{8}$/', $phone)) {
    echo json_encode([
        'results' => [[
            'toolCallId' => $toolCallId,
            'result'     => 'অনুগ্রহ করে একটি সঠিক বাংলাদেশি ফোন নম্বর দিন।'
        ]]
    ]);
    exit();
}

$db = getDB();

/* ────────────────────────
   Duplicate check
──────────────────────── */
$check = $db->prepare("
    SELECT serial_number
    FROM appointments
    WHERE patient_phone = ?
      AND doctor_id = ?
      AND appointment_date = ?
      AND status = 'booked'
    LIMIT 1
");
$check->bind_param('sis', $phone, $doctor_id, $today);
$check->execute();
$existing = $check->get_result()->fetch_assoc();

if ($existing) {
    $serial = $existing['serial_number'];
    $db->close();

    echo json_encode([
        'results' => [[
            'toolCallId' => $toolCallId,
            'result'     => "আপনার আজকের সিরিয়াল ইতিমধ্যেই নেওয়া আছে। আপনার সিরিয়াল নম্বর {$serial}।"
        ]]
    ]);
    exit();
}

/* ────────────────────────
   Transaction-safe serial
──────────────────────── */
$db->begin_transaction();

try {

    $maxQuery = $db->prepare("
        SELECT MAX(serial_number) AS max_serial
        FROM appointments
        WHERE doctor_id = ?
          AND appointment_date = ?
        FOR UPDATE
    ");
    $maxQuery->bind_param('is', $doctor_id, $today);
    $maxQuery->execute();
    $maxResult = $maxQuery->get_result()->fetch_assoc();

    $serial = ((int)($maxResult['max_serial'] ?? 0)) + 1;

    $vapi_call_id = $body['message']['call']['id'] ?? null;

    $insert = $db->prepare("
        INSERT INTO appointments
        (doctor_id, patient_name, patient_phone, serial_number, appointment_date, vapi_call_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $insert->bind_param(
        'ississ',
        $doctor_id,
        $name,
        $phone,
        $serial,
        $today,
        $vapi_call_id
    );

    $insert->execute();

    $db->commit();

} catch (Exception $e) {
    $db->rollback();
    $db->close();

    echo json_encode([
        'results' => [[
            'toolCallId' => $toolCallId,
            'result'     => 'দুঃখিত, সাময়িক সমস্যার কারণে বুকিং সম্পন্ন করা যায়নি।'
        ]]
    ]);
    exit();
}

$db->close();

/* ────────────────────────
   Success response
──────────────────────── */
echo json_encode([
    'results' => [[
        'toolCallId' => $toolCallId,
        'result'     => "✅ বুকিং সম্পন্ন হয়েছে। {$name}, আপনার সিরিয়াল নম্বর {$serial}। সময়মতো আসবেন। ধন্যবাদ।"
    ]]
]);