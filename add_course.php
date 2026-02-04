<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseName = trim($_POST['course_name']);
    $courseCredit = intval($_POST['course_credit']);
    
    if (!empty($courseName) && $courseCredit > 0) {
        if (!isset($_SESSION['course_list'])) {
            $_SESSION['course_list'] = [];
        }
        
        $_SESSION['course_list'][] = [
            'id' => uniqid(),
            'name' => $courseName,
            'credit' => $courseCredit
        ];
        
        $_SESSION['flash_messages']['success'][] = "เพิ่มรายวิชา {$courseName} สำเร็จ";
    } else {
        $_SESSION['flash_messages']['error'][] = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
}

header('Location: manage_courses.php');
exit;
?>
