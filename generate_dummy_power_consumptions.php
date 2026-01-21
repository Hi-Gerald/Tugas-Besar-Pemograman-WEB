<?php
// Script untuk generate dummy power consumption dari schedules.json

$schedules = json_decode(file_get_contents(__DIR__ . '/schedules.json'), true);
$data = [];

foreach ($schedules as $schedule) {
    $start = strtotime($schedule['date'] . ' ' . $schedule['start_time']);
    $end = strtotime($schedule['date'] . ' ' . $schedule['end_time']);
    for ($t = $start; $t <= $end; $t += 3600) {
        $data[] = [
            'room_name'    => $schedule['room_name'],
            'course_name'  => $schedule['course_name'],
            'date'         => date('Y-m-d', $t),
            'time'         => date('H:i:s', $t),
            'kwh'          => round(mt_rand(100, 150) / 100, 2), // 1.00 - 1.50
            'temperature'  => round(mt_rand(240, 270) / 10, 1),  // 24.0 - 27.0
        ];
    }
}

file_put_contents(__DIR__ . '/dummy_power_consumptions.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Generated " . count($data) . " records to dummy_power_consumptions.json\n";
