<?php
include 'connect.php';
if(isset($_GET['deleteid'])){
    $id = $_GET['deleteid'];

    $sql = "DELETE FROM `crud_php` WHERE id = :id";
    $stmt = $con->prepare($sql);
    $result = $stmt->execute([':id' => $id]);
    if($result){
        header('location:display.php');
    }else{
        die("Delete operation Failed");
    }
}
?>