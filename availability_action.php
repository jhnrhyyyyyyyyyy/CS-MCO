<?php
session_start();
require 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'faculty'){
    header('Location: index.php'); 
    exit;
}

$faculty_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $action = $_POST['action'] ?? 'add';

    // ADD new availability
    if($action === 'add'){
        $subject = trim($_POST['subject']);
        $day_of_week = intval($_POST['day_of_week']);
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];
        $slot_duration = intval($_POST['slot_duration']);

        $stmt = $pdo->prepare("INSERT INTO faculty_availability 
            (faculty_id,subject,day_of_week,start_time,end_time,slot_duration) 
            VALUES (?,?,?,?,?,?)");
        $stmt->execute([$faculty_id,$subject,$day_of_week,$start_time,$end_time,$slot_duration]);
        $_SESSION['success'] = 'Availability added';
    }

    // EDIT: prepare form for editing
    elseif($action === 'edit'){
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("SELECT * FROM faculty_availability WHERE id=? AND faculty_id=?");
        $stmt->execute([$id,$faculty_id]);
        $row = $stmt->fetch();
        if($row){
            $_SESSION['edit_availability'] = $row;
        }
    }

    // UPDATE: save changes from edit form
    elseif($action === 'update'){
        $id = intval($_POST['id']);
        $subject = trim($_POST['subject']);
        $day_of_week = intval($_POST['day_of_week']);
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];
        $slot_duration = intval($_POST['slot_duration']);

        $stmt = $pdo->prepare("UPDATE faculty_availability 
                               SET subject=?, day_of_week=?, start_time=?, end_time=?, slot_duration=? 
                               WHERE id=? AND faculty_id=?");
        $stmt->execute([$subject,$day_of_week,$start_time,$end_time,$slot_duration,$id,$faculty_id]);
        $_SESSION['success'] = 'Availability updated';
    }

    // DELETE availability
    elseif($action === 'delete'){
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("DELETE FROM faculty_availability WHERE id=? AND faculty_id=?");
        $stmt->execute([$id,$faculty_id]);
        $_SESSION['success'] = 'Availability deleted';
    }

    header('Location: dashboard.php');
    exit;
}
