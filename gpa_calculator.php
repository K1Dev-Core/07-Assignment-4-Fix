<?php
session_start();

function getGradePoint($grade) {
    return match($grade) {
        'A' => 4.0,
        'B+' => 3.5,
        'B' => 3.0,
        'C+' => 2.5,
        'C' => 2.0,
        'D+' => 1.5,
        'D' => 1.0,
        'F' => 0.0,
        default => 0.0
    };
}

$totalCredits = 0;
$totalWeightedPoints = 0;
$gpa = 0.0;

if (isset($_SESSION['courses']) && !empty($_SESSION['courses'])) {
    foreach ($_SESSION['courses'] as $course) {
        $credits = $course['credit'];
        $gradePoint = getGradePoint($course['grade']);
        $weightedPoints = $credits * $gradePoint;
        
        $totalCredits += $credits;
        $totalWeightedPoints += $weightedPoints;
    }
    
    if ($totalCredits > 0) {
        $gpa = $totalWeightedPoints / $totalCredits;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>คำนวณ GPA - ระบบคำนวณ GPA</title>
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
                    <a href="add_grade.php" class="text-emerald-300 hover:text-emerald-200 transition text-xs sm:text-sm lg:text-base"><i class="fas fa-plus-circle mr-1"></i><span class="hidden lg:inline">เพิ่มเกรด</span><span class="lg:hidden">เกรด</span></a>
                    <a href="gpa_calculator.php" class="font-bold text-emerald-100 hover:text-emerald-200 transition underline-offset-4 underline text-xs sm:text-sm lg:text-base"><i class="fas fa-calculator mr-1"></i><span class="hidden lg:inline">คำนวณ GPA</span><span class="lg:hidden">GPA</span></a>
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
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-center">คำนวณ GPA</h2>
            </div>

            <div class="p-3 sm:p-4 lg:p-8">
                <?php if (!isset($_SESSION['courses']) || empty($_SESSION['courses'])): ?>
                    <div class="text-center py-8">
                        <i class="fas fa-inbox text-6xl text-gray-400 mb-4"></i>
                        <p class="text-xl text-gray-600 mb-4">ยังไม่มีข้อมูลเกรด</p>
                        <div class="flex flex-col sm:flex-row gap-2 justify-center">
                            <a href="manage_courses.php" class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold py-2 px-6 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition text-center text-sm sm:text-base">
                                <i class="fas fa-book mr-2"></i>จัดการรายวิชา
                            </a>
                            <a href="add_grade.php" class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold py-2 px-6 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition text-center text-sm sm:text-base">
                                <i class="fas fa-plus mr-2"></i>เพิ่มเกรด
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-8">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg p-4 sm:p-6 text-center">
                            <i class="fas fa-book text-2xl sm:text-3xl mb-2"></i>
                            <h3 class="text-base sm:text-lg font-semibold">จำนวนรายวิชา</h3>
                            <p class="text-3xl font-bold"><?= count($_SESSION['courses']) ?></p>
                        </div>
                        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg p-4 sm:p-6 text-center">
                            <i class="fas fa-star text-2xl sm:text-3xl mb-2"></i>
                            <h3 class="text-base sm:text-lg font-semibold">หน่วยกิตรวม</h3>
                            <p class="text-3xl font-bold"><?= $totalCredits ?></p>
                        </div>
                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg p-4 sm:p-6 text-center">
                            <i class="fas fa-chart-line text-2xl sm:text-3xl mb-2"></i>
                            <h3 class="text-base sm:text-lg font-semibold">GPA</h3>
                            <p class="text-3xl font-bold"><?= number_format($gpa, 2) ?></p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg sm:text-xl font-semibold mb-3 sm:mb-4 text-gray-800">
                            <i class="fas fa-table mr-2"></i>ตารางเกรด
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-hashtag mr-1"></i>ลำดับ
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-book mr-1"></i>รายวิชา
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-star mr-1"></i>หน่วยกิต
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-graduation-cap mr-1"></i>เกรด
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-calculator mr-1"></i>Grade Point
                                        </th>
                                        <th class="px-6 py-3 border-b border-gray-200 text-left text-xs leading-4 font-medium text-gray-500 uppercase tracking-wider">
                                            <i class="fas fa-times mr-1"></i>Weighted Points
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <?php foreach ($_SESSION['courses'] as $index => $course): ?>
                                        <?php 
                                        $gradePoint = getGradePoint($course['grade']);
                                        $weightedPoints = $course['credit'] * $gradePoint;
                                        ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                                <?= $index + 1 ?>
                                            </td>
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
                                            <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                                <?= $gradePoint ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                                <?= $weightedPoints ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr class="bg-gray-100 font-semibold">
                                        <td colspan="2" class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                            รวม
                                        </td>
                                        <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                            <?= $totalCredits ?>
                                        </td>
                                        <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900" colspan="2">
                                            -
                                        </td>
                                        <td class="px-6 py-4 whitespace-no-wrap text-sm leading-5 text-gray-900">
                                            <?= $totalWeightedPoints ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                   
                <?php endif; ?>

                <div class="mt-4 sm:mt-6 flex flex-col sm:flex-row justify-between gap-2 sm:gap-0">
                    <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition text-center text-sm sm:text-base"><i class="fas fa-arrow-left mr-2"></i>กลับหน้าหลัก</a>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <a href="manage_courses.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg transition text-center text-sm sm:text-base"><i class="fas fa-book mr-2"></i>จัดการรายวิชา</a>
                        <a href="add_grade.php" class="bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold py-2 px-4 rounded-lg hover:from-emerald-700 hover:to-teal-700 transition text-center text-sm sm:text-base"><i class="fas fa-plus mr-2"></i>เพิ่มเกรด</a>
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
