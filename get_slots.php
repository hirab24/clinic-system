<?php
require 'config/db.php';
header('Content-Type: application/json');

$doctorId = intval($_GET['doctor_id'] ?? 0);
$date = $_GET['date'] ?? '';

if (!$doctorId || !$date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$dayOfWeek = date('w', strtotime($date)); // 0=Sunday ... 6=Saturday

// Get doctor's schedule for this day
$stmt = $pdo->prepare("SELECT * FROM doctor_schedules WHERE doctor_id = ? AND day_of_week = ?");
$stmt->execute([$doctorId, $dayOfWeek]);
$schedules = $stmt->fetchAll();

if (empty($schedules)) {
    echo json_encode(['slots' => [], 'message' => 'Doctor is not available on this day']);
    exit;
}

// Get already booked slots (excluding cancelled)
$stmt = $pdo->prepare("SELECT appointment_time FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND status != 'cancelled'");
$stmt->execute([$doctorId, $date]);
$booked = $stmt->fetchAll(PDO::FETCH_COLUMN);
$bookedTimes = array_map(function($t){ return substr($t, 0, 5); }, $booked);

$slots = [];
$now = new DateTime();
$isToday = $date === $now->format('Y-m-d');

foreach ($schedules as $sch) {
    $start = new DateTime($date . ' ' . $sch['start_time']);
    $end = new DateTime($date . ' ' . $sch['end_time']);
    $interval = new DateInterval('PT' . intval($sch['slot_minutes']) . 'M');

    while ($start < $end) {
        $timeStr = $start->format('H:i');

        // Skip past slots if booking for today
        if ($isToday && $start < $now) {
            $start->add($interval);
            continue;
        }

        $slots[] = [
            'time' => $timeStr,
            'label' => $start->format('g:i A'),
            'taken' => in_array($timeStr, $bookedTimes),
        ];
        $start->add($interval);
    }
}

echo json_encode(['slots' => $slots]);
?>
