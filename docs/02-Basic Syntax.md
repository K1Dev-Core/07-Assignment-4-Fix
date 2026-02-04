# index.php

![[Pasted image 20241116174751.png]]

index.php
```php
<?php

```
# Comment

index.php
```php
<?php
// หรือ # หลายถึง Line Comment
/* ... */ หมายถึง Block Comment
```

# Display content (echo)
- String concat with . or ,

index.php
```php
echo 'Hello World';
echo '<h1>Hello World</h1>';
echo 'This ' . ' is ' , ' String';
```

![[Pasted image 20251215165551.png]]

# Variables
- Starts with **$**
- Identifier => Case sensitive
- Data types
	- String
	- Integers
	- Floats
	- Arrays
	- Objects
	- NULL
	- Resources
	- Booleans
- Auto types by default

index.php
```php
$txt = "<br>Hello World ";
$x = 5;
$y = 10.5;
echo $txt . ( $x + $y);
```

![[Pasted image 20251215165710.png]]

# Arrays
## Index array
- Reference by index
	- 0,1,2,.....

**index.php**
```php
$cars = array("Volvo", "BMW", "Toyota");
echo 'I like ' . $cars[0] . ',' . $cars[1] . ' and ' . $cars[2];
```

![[Pasted image 20251215165848.png]]
## Associative array (Recommended)
- Reference by key (name)

**index.php**
```php
$ages = array("Peter" => 35, "Ben" => 37, "Joe" => "43");
echo "Ben is " . $ages["Ben"] . " years old";
echo '<br>';
echo "Joe is " . $ages["Joe"] . " years old";
```

![[Pasted image 20251215165919.png]]
## Multi-dimensional array

index.php
```php 
$cars = array(
    array("Volvo",22,18 ),
    array("BMW", 15, 13),
    array("Toyota", 5, 2),
);
echo $cars[0][1];

```

![[Pasted image 20251215170003.png]]

# Control Statements

## If...**elseif**...else
``` php
if (condition) {
  // code to be executed if condition is true;
}

$t = 14;

if ($t == 18) {
  echo "Have a good day!";
}

```

```php
if (condition) {
  // code to be executed if condition is true;
} else {
  // code to be executed if condition is false;
}

$t = date("H");

if ($t < "19") {
  echo "Have a good day!";
} else {
  echo "Have a good night!";
}
```

```php
if (condition) {
  code to be executed if this condition is true;
} elseif (condition) {
  // code to be executed if first condition is false and this condition is true;
} else {
  // code to be executed if all conditions are false;
}

$t = date("H");

if ($t < "12") {
  echo "Have a good morning!";
} elseif ($t < "19") {
  echo "Have a good day!";
} else {
  echo "Have a good night!";
}
```

## Loop

```php
$i = 1;
while ($i < 6) {
  echo $i;
  $i++;
}
```

fori
```php
for (expression1; expression2; expression3) {
  // code block
}

for ($i = 0; $i <= 10; $i++) {
  echo "The number is: $i <br>";
}
```

- foreach
```php
$colors = array("red", "green", "blue", "yellow");

foreach ($colors as $x) {
  echo "$x <br>";
}
```

# PHP and HTML
- Generally, PHP inside HTML
- Open and Close tag

# Display variable
- `<?php echo $age; ?>`  (normal)
- `<?= $age ?>`  (short)

index.php
```php
<?php
$ages = array("Peter" => 35, "Ben" => 37, "Joe" => "43");
?>

<html>

<body>
    <br>
    <?php
    foreach ($ages as $age) {
    ?>
        <strong><?php echo $age; ?><br></strong>
        <strong><?= $age ?><br></strong>
        <br>
    <?php
    }
    ?>
</body>

</html>
```

![[Pasted image 20251215170729.png]]

```php
<?php
$ages = array("Peter" => 35, "Ben" => 37, "Joe" => "43");
?>

<html>

<body>
    <br>
    <?php
    foreach ($ages as $key => $value) {
    ?>
        <strong><?= $key ?> <?= $value ?><br></strong>
    <?php
    }
    ?>
</body>

</html>
```



![[Pasted image 20251215170821.png]]

---

