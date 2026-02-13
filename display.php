<?php
include 'connect.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud Operation</title>
    <style>

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 50px;
            background-color: #ffffff;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto; 
        }

        
        .btn-add {
            display: inline-block;
            background-color: #007bff; 
            color: white;
            padding: 10px 20px;
            text-decoration: none; 
            border-radius: 5px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .btn-add:hover {
            background-color: #0056b3; 
        }

        
        table {
            width: 100%;
            border-collapse: collapse; /* Single line borders */
            margin-top: 10px;
        }

        th {
            text-align: left; /* Align headers to left */
            padding: 15px 10px;
            border-bottom: 2px solid #dee2e6; /* Thicker line under headers */
            color: #212529;
            font-weight: bold;
        }

        td {
            padding: 15px 10px;
            border-bottom: 1px solid #dee2e6; /* Thin line under rows */
            color: #212529;
            vertical-align: middle;
        }

        /* 4. Operations Buttons (Update/Delete) */
        .btn-op {
            padding: 8px 16px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
            font-size: 14px;
            margin-right: 5px;
            display: inline-block;
            transition: opacity 0.3s;
        }

        .btn-op:hover {
            opacity: 0.9;
        }

        .btn-update {
            background-color: #007bff; /* Blue */
        }
        
        .btn-delete {
            background-color: #dc3545; /* Red */
        }

    </style>
</head>
<body>

    <div class="container">
        
        <a href="user.php" class="btn-add">Add user</a>

        <table>
            <thead>
                <tr>
                    <th scope="col">Sl no</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Mobile</th>
                    <th scope="col">Password</th>
                    <th scope="col">Operations</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql = "SELECT * FROM `crud_php`";
                    $stmt = $con->query($sql);
                    if ($stmt){
                        while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                        $id = $row['id'];
                        $name = $row['name'];
                        $email = $row['email'];
                        $mobile = $row['mobile'];
                        $password = $row['password'];

                        echo '<tr>
                                <td>'.$id.'</td>
                                <td>'.$name.'</td>
                                <td>'.$email.'</td>
                                <td>'.$mobile.'</td>
                                <td>'.$password.'</td>
    
                              <td>
                                <a href="update.php?updateid='.$id.'" class="btn-op btn-update">Update</a>
                                <a href="delete.php?deleteid='.$id.'" class="btn-op btn-delete">Delete</a>
                              </td>
                            </tr>';
                        }
                    }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>