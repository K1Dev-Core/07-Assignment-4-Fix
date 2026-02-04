<?php
session_start();

if (!isset($_SESSION['courses'])) {
    $_SESSION['courses'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_grade'])) {
    $courseId = $_POST['course_id'];
    $grade = $_POST['grade'];
    
    if (!empty($courseId) && !empty($grade)) {
        $courseFound = false;
        if (isset($_SESSION['course_list'])) {
            foreach ($_SESSION['course_list'] as $course) {
                if ($course['id'] === $courseId) {
                    $courseFound = true;
                    
                    $existingIndex = -1;
                    foreach ($_SESSION['courses'] as $index => $existingCourse) {
                        if ($existingCourse['id'] === $courseId) {
                            $existingIndex = $index;
                            break;
                        }
                    }
                    
                    if ($existingIndex !== -1) {
                        $_SESSION['courses'][$existingIndex]['grade'] = $grade;
                        $_SESSION['flash_messages']['success'][] = "อัพเดตเกรดรายวิชา {$course['name']} เป็น {$grade} สำเร็จ";
                    } else {
                        $_SESSION['courses'][] = [
                            'id' => $course['id'],
                            'name' => $course['name'],
                            'credit' => $course['credit'],
                            'grade' => $grade
                        ];
                        $_SESSION['flash_messages']['success'][] = "เพิ่มเกรดรายวิชา {$course['name']} เป็น {$grade} สำเร็จ";
                    }
                    break;
                }
            }
        }
        
        if (!$courseFound) {
            $_SESSION['flash_messages']['error'][] = "ไม่พบรายวิชาที่เลือก";
        }
    } else {
        $_SESSION['flash_messages']['error'][] = "กรุณาเลือกรายวิชาและเกรดให้ครบถ้วน";
    }
    
    header('Location: add_grade.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มเกรด - ระบบคำนวณ GPA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <header class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-2 sm:px-4 lg:px-6 py-3 sm:py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-lg sm:text-xl lg:text-2xl font-bold"><i class="fas fa-graduation-cap mr-1 sm:mr-2"></i><span class="hidden sm:inline">ระบบคำนวณ GPA</span><span class="sm:hidden">GPA</span></h1>
                <button id="mobileMenuBtn" class="md:hidden text-white p-1 sm:p-2">
                    <i class="fas fa-bars text-lg sm:text-xl"></i>
                </button>
                <nav id="mainNav" class="hidden md:flex gap-2 sm:gap-3 lg:gap-4 xl:gap-6">
                    <a href="index.php" class="text-emerald-300 hover:text-emerald-200 transition text-xs sm:text-sm lg:text-base"><i class="fas fa-home mr-1"></i><span class="hidden lg:inline">หน้าหลัก</span><span class="lg:hidden">หน้า</span></a>
                    <a href="manage_courses.php" class="text-emerald-300 hover:text-emerald-200 transition text-xs sm:text-sm lg:text-base"><i class="fas fa-book mr-1"></i><span class="hidden lg:inline">จัดการรายวิชา</span><span class="lg:hidden">วิชา</span></a>
                    <a href="add_grade.php" class="font-bold text-emerald-100 hover:text-emerald-200 transition underline-offset-4 underline text-xs sm:text-sm lg:text-base"><i class="fas fa-plus-circle mr-1"></i><span class="hidden lg:inline">เพิ่มเกรด</span><span class="lg:hidden">เกรด</span></a>
                    <a href="gpa_calculator.php" class="text-emerald-300 hover:text-emerald-200 transition text-xs sm:text-sm lg:text-base"><i class="fas fa-calculator mr-1"></i><span class="hidden lg:inline">คำนวณ GPA</span><span class="lg:hidden">GPA</span></a>
                </nav>
            </div>
            <nav id="mobileNav" class="hidden md:hidden mt-3 sm:mt-4 space-y-1 sm:space-y-2">
                <a href="index.php" class="block py-2 sm:py-3 px-3 sm:px-4 rounded hover:bg-emerald-700 transition text-sm"><i class="fas fa-home mr-2"></i>หน้าหลัก</a>
                <a href="manage_courses.php" class="block py-2 sm:py-3 px-3 sm:px-4 rounded hover:bg-emerald-700 transition text-sm"><i class="fas fa-book mr-2"></i>จัดการรายวิชา</a>
                <a href="add_grade.php" class="block py-2 sm:py-3 px-3 sm:px-4 rounded hover:bg-emerald-700 transition text-sm"><i class="fas fa-plus-circle mr-2"></i>เพิ่มเกรด</a>
                <a href="gpa_calculator.php" class="block py-2 sm:py-3 px-3 sm:px-4 rounded hover:bg-emerald-700 transition text-sm"><i class="fas fa-calculator mr-2"></i>คำนวณ GPA</a>
            </nav>
        </div>
    </header>
    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            const mobileNav = document.getElementById('mobileNav');
            mobileNav?.classList.toggle('hidden');
        });
    </script>

    <main class="container mx-auto px-2 sm:px-4 lg:px-6 py-4 sm:py-6 lg:py-12 flex-grow">
        <?php require_once 'views/components/FlashMessages.php'; ?>
        
        <div class="bg-white rounded-lg shadow-xl overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white py-4 sm:py-6 lg:py-8 px-3 sm:px-4 lg:px-6">
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center">เพิ่มเกรด</h2>
            </div>

            <div class="p-3 sm:p-4 lg:p-8">
                <?php if (empty($_SESSION['course_list'])): ?>
                    <div class="text-center py-8">
                        <i class="fas fa-inbox text-6xl text-gray-400 mb-4"></i>
                        <p class="text-xl text-gray-600 mb-4">ยังไม่มีรายวิชา</p>
                        <a href="manage_courses.php" class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold py-2 px-6 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition">
                            <i class="fas fa-plus mr-2"></i>เพิ่มรายวิชาก่อน
                        </a>
                    </div>
                <?php else: ?>
                    <form method="POST" class="mb-8">
                        <input type="hidden" name="add_grade" value="1">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-gray-700 text-xs sm:text-sm font-bold mb-1 sm:mb-2" for="course_id">
                                    <i class="fas fa-book mr-1"></i>เลือกรายวิชา
                                </label>
                                <select id="course_id" name="course_id" required
                                        class="shadow appearance-none border rounded w-full py-1 sm:py-2 px-2 sm:px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-emerald-500 text-xs sm:text-sm">
                                    <option value="">-- เลือกรายวิชา --</option>
                                    <?php foreach ($_SESSION['course_list'] as $course): ?>
                                        <option value="<?= $course['id'] ?>">
                                            <?= htmlspecialchars($course['name']) ?> (<?= $course['credit'] ?> หน่วยกิต)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-xs sm:text-sm font-bold mb-1 sm:mb-2" for="grade">
                                    <i class="fas fa-star mr-1"></i>เกรด
                                </label>
                                <select id="grade" name="grade" required
                                        class="shadow appearance-none border rounded w-full py-1 sm:py-2 px-2 sm:px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-emerald-500 text-xs sm:text-sm">
                                    <option value="">-- เลือกเกรด --</option>
                                    <option value="A">A (4.0)</option>
                                    <option value="B+">B+ (3.5)</option>
                                    <option value="B">B (3.0)</option>
                                    <option value="C+">C+ (2.5)</option>
                                    <option value="C">C (2.0)</option>
                                    <option value="D+">D+ (1.5)</option>
                                    <option value="D">D (1.0)</option>
                                    <option value="F">F (0.0)</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-3 sm:mt-4">
                            <button type="submit" 
                                    class="w-full lg:w-auto bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold py-2 sm:py-2 px-3 sm:px-4 lg:px-6 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition text-xs sm:text-sm"
                                <i class="fas fa-plus mr-2"></i>เพิ่มเกรด
                            </button>
                        </div>
                    </form>

                    <?php if (!empty($_SESSION['courses'])): ?>
                        <h3 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4 text-gray-800">
                            <i class="fas fa-list mr-2"></i>รายวิชาที่มีเกรดแล้ว
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-book mr-1"></i>รายวิชา
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-star mr-1"></i>หน่วยกิต
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-graduation-cap mr-1"></i>เกรด
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($_SESSION['courses'] as $course): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                                <?= htmlspecialchars($course['name']) ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                                <?= $course['credit'] ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    <?= match($course['grade']) {
                                                        'A' => 'bg-green-100 text-green-800',
                                                        'B+' => 'bg-blue-100 text-blue-800',
                                                        'B' => 'bg-indigo-100 text-indigo-800',
                                                        'C+' => 'bg-yellow-100 text-yellow-800',
                                                        'C' => 'bg-orange-100 text-orange-800',
                                                        'D+' => 'bg-red-100 text-red-800',
                                                        'D' => 'bg-red-200 text-red-800',
                                                        'F' => 'bg-red-300 text-red-900',
                                                        default => 'bg-gray-100 text-gray-800'
                                                    } ?>">
                                                    <?= $course['grade'] ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="mt-4 sm:mt-6 flex flex-col sm:flex-row justify-between gap-2 sm:gap-0">
                    <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition text-center text-sm sm:text-base"><i class="fas fa-arrow-left mr-2"></i>กลับหน้าหลัก</a>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <a href="manage_courses.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition text-center text-sm sm:text-base"><i class="fas fa-book mr-2"></i>จัดการรายวิชา</a>
                        <a href="gpa_calculator.php" class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition text-center text-sm sm:text-base"><i class="fas fa-calculator mr-2"></i>คำนวณ GPA</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-gray-800 text-white py-4 mt-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-sm">&copy; 2026 ระบบคำนวณ GPA. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
