<?php
$data = [];
foreach ($appointments as $appointment){
    $item = [
        'title' => $appointment->service->name,
        'start' => $appointment->start_time,
        'end' => $appointment->end_time,
    ];
    $data[] = $item;
}

echo json_encode($data);

//var_dump($appointments->toArray()[0]);
