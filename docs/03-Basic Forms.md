# HTML Request
- Make a request to server
	- Request
	- Response

![[Pasted image 20241116210453.png]]

## Request

basicform.html
- action = welcome.php
- 
```html
<html>
  <body>
    <form action="welcome.php" >
      Name: <input type="text" name="name" /><br />
      E-mail: <input type="text" name="email" /><br />
      <input type="submit" />
    </form>
  </body>
</html>

```

![[Pasted image 20251215171549.png]]

## Response

welcome.php
```php
<html>

<body>

    Welcome <?php echo $_POST["name"]; ?><br>
    Your email address is: <?php echo $_POST["email"]; ?>

</body>

</html>
```


## Request

![[Pasted image 20251215171832.png]]


## Response

![[Pasted image 20251215231727.png]]


## Form Request
- **action** = url to send the request
- **method** = html method. Generally GET and POST

``` html
<form action="welcome.php" method="POST">

<form action="welcome.php" method="GET">

```

## **GET** Request
- Send data on url
- Parameter-Value pair
	- Called **Query string**
- No need sending by form
- limitation 2048 character
- public visibility may not secure

![[Pasted image 20241116210721.png]]

## POST Request
- Send data on behind (request body)
- Need sending by form
- hidden visibility but may not secure

## GET or POST

- **GET:**
    - Appends data to the URL, making it visible in the browser's address bar.
    - Limited data size due to URL length restrictions.
    - Primarily used for retrieving data, not for sending sensitive information.
    - Less secure than POST.
- **POST:**
    - Sends data in the request body, hidden from the user.
    - No size limitations.
    - Suitable for sending sensitive information like passwords or credit card details.
    - Generally considered more secure than GET.
    
**When to use GET and POST:**

- **Use GET when:**
    - Retrieving data from a server (e.g., searching for something on a website).
    - Passing a small amount of data that is not sensitive.
    - Creating a bookmarkable URL.
- **Use POST when:**
    - Submitting a form with sensitive data (e.g., login credentials).
    - Uploading files.
    - Performing actions that modify data on the server (e.g., creating a new user).

## Request Handling
- Use `$_GET or $_POST`

**basicform.html**
```php

<html>
<body>

<form action="welcome.php" method="POST">
Name: <input type="text" name="name"><br>
E-mail: <input type="text" name="email"><br>
<input type="submit">
</form>

</body>
</html>
```

## Handle data

welcome.php
```php
<html>

<body>

    Welcome <?php echo $_POST["name"]; ?><br>
    Your email address is: <?php echo $_POST["email"]; ?>

</body>

</html>
```

![[Pasted image 20241116211323.png]]


