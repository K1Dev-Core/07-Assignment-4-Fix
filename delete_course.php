<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_id'])) {
    $courseId = $_POST['course_id'];
    
    if (isset($_SESSION['courses'])) {
        $courseUsed = false;
        foreach ($_SESSION['courses'] as $course) {
            if ($course['id'] === $courseId) {
                $courseUsed = true;
                break;
            }
        }
        
        if ($courseUsed) {
            $_SESSION['flash_messages']['error'][] = "ไม่สามารถลบรายวิชานี้ได้เนื่องจากมีการบันทึกเกรดแล้ว";
        } else {
            if (isset($_SESSION['course_list'])) {
                $_SESSION['course_list'] = array_filter($_SESSION['course_list'], function($course) use ($courseId) {
                    return $course['id'] !== $courseId;
                });
                $_SESSION['flash_messages']['success'][] = "ลบรายวิชาสำเร็จ";
            }
        }
    } else {
        if (isset($_SESSION['course_list'])) {
            $_SESSION['course_list'] = array_filter($_SESSION['course_list'], function($course) use ($courseId) {
                return $course['id'] !== $courseId;
            });
            $_SESSION['flash_messages']['success'][] = "ลบรายวิชาสำเร็จ";
        }
    }
}

header('Location: manage_courses.php');
exit;
?>
