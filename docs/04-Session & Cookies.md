- Session คือพื้นที่เก็บข้อมูลระหว่างการเชื่อมต่อกันของอุปกรณ์กับ Web server
- Session จะเกิดขึ้นทันทีเมื่อมีการเชื่อมต่อไปยัง Web server และจะถูกยกเลิกทันทีเมื่อปิดอุปกรณ์ หรือ ปิดการเชื่อมต่อ
- Session มักใช้เก็บข้อมูลที่ดำเนินการต่างๆ ระหว่างการเชื่อมต่อ เช่น เก็บสถานะการเข้าระบบ ค่าตัวแปรต่างๆ

- Cookies คือพื้นที่เก็บข้อมูลในอุปกรณ์ หรือ Web browser ที่จะบันทึกข้อมูลเก็บไว้ แม้การเชื่อมต่อกับ Web Server จะสิ้นสุดลงแล้วก็ตาม
- Cookies มักใช้เก็บข้อมูลที่ต้องการให้ฝังไว้ในเครื่องของ Client เมื่อ Client กลับมาเชื่อมต่อเข้าสู่ Web Server อีกครั้ง จะสามารถเรียกคืนสถานะต่างๆกลับมาได้ เช่น เก็บ user ที่เข้าสู่ระบบแล้ว เป็นต้น

![[Pasted image 20251216104757.png]]
# PHP Session
- A session (Session cookie stored in web server) is started with the `session_start()` function.
- Session variables are set with the PHP global variable: `$_SESSION`.

write_session.php
```php
<?php
// Start the session
session_start();
?>
<!DOCTYPE html>
<html>

<body>

    <?php
    // Set session variables
    $_SESSION["favcolor"] = "green";
    $_SESSION["favanimal"] = "cat";
    echo "Session variables are set." . "<br>";
    // Print human readable all session variables
    print_r($_SESSION);
    ?>

</body>

</html>
```

![[Pasted image 20251216104303.png]]

read_session.php
```php
<?php
// Start the session
session_start();
?>
<!DOCTYPE html>
<html>

<body>

    <?php
    // Read session variables
    echo "Favorite color is " . $_SESSION["favcolor"] . ".<br>";
    echo "Favorite animal is " . $_SESSION["favanimal"] . ".<br>";
    ?>

</body>

</html>
```

![[Pasted image 20251216104443.png]]

# PHP Cookies
- `setcookie(_name, value, expire);`
- `$_COOKIE[...]`

write_cookie.php
```php
<?php
$cookie_name = "user";
$cookie_value = "John Doe";
setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/"); // 86400 = 1 day
?>
<html>

<body>

    <?php
    $cookie_name = "user";
    // Check if cookie is set
    if (!isset($_COOKIE[$cookie_name])) {
        echo "Cookie named '" . $cookie_name . "' is not set!";
        setcookie($cookie_name, "John Doe", time() + (86400 * 30), "/"); // 86400 = 1 day
        echo "Cookie is set to: " . $_COOKIE[$cookie_name];
    } else {
        echo "Cookie '" . $cookie_name . "' is set!<br>";
        echo "Value is: " . $_COOKIE[$cookie_name];
    }
    ?>

</body>

</html>
```

![[Pasted image 20251216110409.png]]

- setcookie() จะยังไม่อัปเดตค่าลงในตัวแปร `$_COOKIE` ทันทีในรอบการทำงาน (Request) นั้น แต่ค่าจะมาใน การโหลดหน้าเว็บครั้งถัดไป

Reloaded
![[Pasted image 20251216110515.png]]

![[Pasted image 20241117080214.png]]

![[Pasted image 20241117080244.png]]

# Store List in the session

