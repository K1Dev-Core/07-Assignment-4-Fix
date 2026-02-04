# GPA Calculator

gpa_calculator.php
```php
<?php
session_start();
// Initialize courses array in session if not already set
if (!isset($_SESSION['courses'])) {
    $_SESSION['courses'] = [];
}
?>
<html>

<head></head>

<body>
    <h2>Your GPA</h2>
    <a href="add_grade.php">Add Grade</a>
</body>

</html>
```

add_grade.php
```php
<html>

<head></head>

<body>
    <h2>Add Grade</h2>
    <a href="gpa_calculator.php">Back to main page</a>
    <br><br>
    <form method="post" action="add_grade.php">
        Course: <input type="text" name="course_name" required><br><br>
        Grade: <input type="text" name="course_grade" required><br><br>
        <input type="submit" value="Add Grade">
    </form>
</body>

</html>
```

![[Pasted image 20251216140055.png]]

![[Pasted image 20251216140214.png]]

## Add grade to the list in session
- Request to itself

add_grade.php
```php
<?php
session_start();
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_name = $_POST['course_name'];
    $course_grade = $_POST['course_grade'];
    // Add course to session
    array_push($_SESSION['courses'], [
        'name' => $course_name,
        'grade' => $course_grade
    ]);
    // Redirect back to main page
    header("Location: gpa_calculator.php");
    exit();
}
?>
<html>
```


- `$_SERVER["REQUEST_METHOD"]` = Get Request Method
- `array_push($_SESSION['courses'], [
        'name' => $course_name,
        'grade' => $course_grade
    ]);` = Add data to list
- `header("Location: gpa_calculator.php");` = Redirect page

gpa_calculator.php
```php
<body>
    <h2>Your GPA</h2>
    <a href="add_grade.php">Add Grade</a>
    <?php
        if (count($_SESSION['courses']) == 0) {
    ?>
        <p>No courses data.</p>
    <?php
        } else {
    ?>
        <p>Data available</p>
    <?php
        }
    ?>
    
</body>
```

![[Pasted image 20251216142957.png]]

![[Pasted image 20251216143023.png]]

gpa_calculator.php
```php
<body>
    <h2>Your GPA</h2>
    <a href="add_grade.php">Add Grade</a>
    <?php
    if (count($_SESSION['courses']) == 0) {
    ?>
        <p>No courses data.</p>
        <?php
    } else {
        foreach ($_SESSION['courses'] as $course) {
        ?>
            <p>Course: <?= $course['name'] ?> Grade: <?= $course['grade'] ?></p>
    <?php
        }
    }
    ?>

</body>
```

![[Pasted image 20251216143521.png]]


gpa_calculator.php
```php
// function Grade to GPA points
function grade_to_points($grade) {
    $grade = strtoupper($grade);
    // Associative array mapping grades to points
    $grade_points = [
        'A' => 4.0,
        'B' => 3.0,
        'C' => 2.0,
        'D' => 1.0,
        'F' => 0.0
    ];
    return $grade_points[$grade] ?? null; // return null for invalid grades
}
```

gpa_calculator.php
```php
	<p>
		Course: <?= $course['name'] ?> Grade: <?= $course['grade'] ?> 
		Point: <?= grade_to_points($course['grade']) ?> 
	</p>
```

![[Pasted image 20251216144503.png]]

gpa_calculator.php
```php
// function Calculate GPA
function calculate_gpa($courses) {
    $total_points = 0;
    $course_count = count($courses);
    if ($course_count == 0) {
        return 0.0; // Avoid division by zero
    }
    foreach ($courses as $course) {
        $points = grade_to_points($course['grade']);
        if ($points !== null) {
            $total_points += $points;
        } else {
            $course_count--; // Exclude invalid grades from count
        }
    }
    return $course_count > 0 ? $total_points / $course_count : 0.0;
}
```

gpa_calculator.php
```php
    <?php
        }
    }
    $gpa = calculate_gpa($_SESSION['courses']);
    echo "<h3>Your GPA is: " . number_format($gpa, 2) . "</h3>";
    ?>
```


![[Pasted image 20251216150241.png]]

# Delete grade by course name

gpa_calculator.php
```php
<p>
                Course: <?= $course['name'] ?> Grade: <?= $course['grade'] ?> 
                Point: <?= grade_to_points($course['grade']) ?> 
                <a href="delete_grade.php?course=<?= urlencode($course['name']) ?>">[Delete]</a>
            </p>
```

![[Pasted image 20251216150817.png]]


delete_grade.php
```php
<?php
// Start the session
session_start();
$temp_courses = $_SESSION['courses'] ?? [];
// Get the course name from the query parameter
$course_name = $_GET['course'] ?? '';
if ($course_name !== '') {
    foreach ($temp_courses as $index => $course) {
        if ($course['name'] === $course_name) {
            // Remove the course from the array
            unset($temp_courses[$index]);
            break; // Exit the loop after deleting the course
        }
    }
    // Reindex the array to maintain proper indices
    $_SESSION['courses'] = array_values($temp_courses);
}
// Redirect back to the GPA calculator page
header("Location: gpa_calculator.php");
exit();
?>
```

![[Pasted image 20251216150958.png]]