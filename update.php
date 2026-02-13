<?php
include 'connect.php';

$message = "";

$id = $_GET['updateid'];

$sql = "SELECT * FROM `crud_php` WHERE id=:id";
$stmt = $con -> prepare($sql);
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$name = $row['name'];
$email = $row['email'];
$mobile = $row['mobile'];
$password = $row['password'];

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $sql = "UPDATE `crud_php` SET name=:name, email=:email, mobile=:mobile, password=:password WHERE id=:id";
    
    $stmt = $con->prepare($sql);

    try {
        $result = $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':mobile' => $mobile,
            ':password' => $password,
            ':id' => $id
        ]);

        if($result){
            $message = "Data updated successfully ✅";
            header('location:display.php');
        }
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        
        label { display: block; margin-bottom: 5px; color: #666; font-weight: 500; }
        
        input {
            width: 100%; padding: 10px; border: 1px solid #ccc; 
            border-radius: 4px; box-sizing: border-box; font-size: 14px;
        }
        input:focus { border-color: #007bff; outline: none; }

        button {
            width: 100%; padding: 10px; background-color: #007bff; 
            color: white; border: none; border-radius: 4px; 
            font-size: 16px; cursor: pointer; transition: background-color 0.3s;
        }
        button:hover { background-color: #0056b3; }

        .message-box {
            margin-top: 15px;
            padding: 10px;
            border-radius: 4px;
            text-align: center;
            font-weight: bold;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Update The User</h2>
        <form method="post"> 
            
            <div class="form-group">
                <label>Name</label>
                <input type="text" placeholder="Enter your name" name="name" value="<?php echo $name; ?>" autocomplete="off" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" placeholder="Enter your email" name="email" value="<?php echo $email; ?>" autocomplete="off" required>
            </div>

            <div class="form-group">
                <label>Mobile</label>
                <input type="text" placeholder="Enter your mobile number" name="mobile" value="<?php echo $mobile; ?>" autocomplete="off" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" placeholder="Enter your password" name="password" value="<?php echo $password; ?>" autocomplete="off" required>
            </div>

            <button type="submit" name="submit">Update</button>

            <?php if(!empty($message)): ?>
                <div class="message-box">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

        </form>
    </div>

</body>
</html>