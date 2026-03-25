<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tugas Project PBO - Input Form</title>
    <style>
        body { font-family: 'Arial', sans-serif; display: flex; justify-content: center; background-color: #f4f4f4; }
        .card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 450px; margin-top: 50px; }
        input, textarea { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { background-color: #4A90E2; color: white; border: none; padding: 10px 25px; border-radius: 20px; cursor: pointer; display: block; margin: 10px auto; }
        .output { margin-top: 20px; border-top: 1px solid #eee; pt: 15px; }
        .reset-link { font-size: 12px; color: gray; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <form method="POST" action="">
        <input type="text" name="firstname" placeholder="First Name" required>
        <input type="text" name="lastname" placeholder="Last Name" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="address" placeholder="Address" rows="3" required></textarea>
        <button type="submit" name="submit" class="btn-submit">Submit</button>
    </form>

    <?php
    if (isset($_POST['submit'])) {
        require_once 'User.php';

        $userObj = new User(
            $_POST['firstname'], 
            $_POST['lastname'], 
            $_POST['phone'], 
            $_POST['address']
        );

        echo "<div class='output'>";
        echo "<strong>" . $userObj->getGreeting() . "</strong><br>"; 
        echo "Phone Number : " . $userObj->phoneNumber . "<br>"; 
        echo "Address : " . $userObj->address . "<br>"; 
        echo "<br><a href='index.php' class='reset-link'>Reset</a>"; 
        echo "</div>";
    } 
?>
</div>
</body>
</html>