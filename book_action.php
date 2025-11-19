<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD']!=='POST' || !isset($_SESSION['user_id'])){
    header('Location:index.php'); exit;
}

$student_id = intval($_POST['student_id']);
$faculty_id = intval($_POST['faculty_id'] ?? 0);
$selected_slot = $_POST['selected_slot'] ?? '';
$notes = trim($_POST['notes'] ?? '');

if(!$faculty_id || !$selected_slot){
    $_SESSION['error']='Please choose faculty and a slot';
    header('Location: dashboard.php'); exit;
}

$parts = explode('|',$selected_slot);
if(count($parts)<3){ $_SESSION['error']='Invalid slot selected'; header('Location: dashboard.php'); exit; }

$day_of_week=intval($parts[0]);
$slot_start=$parts[1];
$slot_end=$parts[2];

function nextDateOfWeek($weekday){
    $todayNum=intval(date('N'));
    $daysAhead=($weekday-$todayNum+7)%7;
    if($daysAhead===0) $daysAhead=7;
    return date('Y-m-d', strtotime("+{$daysAhead} days"));
}

$date = nextDateOfWeek($day_of_week);
$start_datetime = $date.' '.$slot_start;
$end_datetime = $date.' '.$slot_end;

$stmt=$pdo->prepare('SELECT COUNT(*) AS cnt FROM bookings WHERE faculty_id=? AND status="approved" AND ((start_datetime<? AND end_datetime>?) OR (start_datetime>=? AND start_datetime<?))');
$stmt->execute([$faculty_id,$end_datetime,$start_datetime,$start_datetime,$end_datetime]);
$row=$stmt->fetch();
if($row && intval($row['cnt'])>0){ $_SESSION['error']='Selected slot conflicts with an approved booking'; header('Location: dashboard.php'); exit; }

$stmt=$pdo->prepare('INSERT INTO bookings (student_id,faculty_id,start_datetime,end_datetime,notes) VALUES (?,?,?,?,?)');
$stmt->execute([$student_id,$faculty_id,$start_datetime,$end_datetime,$notes]);
header('Location: dashboard.php'); exit;
?>
