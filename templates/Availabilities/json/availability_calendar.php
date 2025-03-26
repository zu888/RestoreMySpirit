<?php
$data = [];
foreach ($availabilities as $availability){
    $item = [
        'title' => $availability->customer->first_name,
        'start' => $availability->start_time,
        'end' => $availability->end_time,
    ];
    $data[] = $item;
}

echo json_encode($data);
//var_dump($appointments->toArray()[0]);
