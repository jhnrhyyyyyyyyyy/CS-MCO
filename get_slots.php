<?php
require 'db.php';
header('Content-Type: application/json; charset=utf-8');

$faculty_id = isset($_GET['faculty_id']) ? intval($_GET['faculty_id']) : 0;
if ($faculty_id<=0){ echo json_encode(['error'=>'missing faculty_id']); exit; }

$stmt = $pdo->prepare('SELECT * FROM faculty_availability WHERE faculty_id=? ORDER BY day_of_week,start_time');
$stmt->execute([$faculty_id]);
$rows = $stmt->fetchAll();

$dayNames=[1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];
$slots=[];

foreach($rows as $r){
    $day=intval($r['day_of_week']);
    $start=strtotime($r['start_time']);
    $end=strtotime($r['end_time']);
    $duration=intval($r['slot_duration']);
    for($t=$start; $t+$duration*60<=$end; $t+=$duration*60){
        $slot_start=date('H:i:s',$t);
        $slot_end=date('H:i:s',$t+$duration*60);
        $slots[]=[
            'day_of_week'=>$day,
            'day_name'=>$dayNames[$day]??'Day'.$day,
            'start_time'=>$r['start_time'],
            'end_time'=>$r['end_time'],
            'slot_start'=>$slot_start,
            'slot_end'=>$slot_end,
            'subject'=>$r['subject']
        ];
    }
}
echo json_encode($slots);
exit;
