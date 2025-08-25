<?php
include("../connect.php"); 
session_start();


function insertuser()
{
    global $conn; 

    
    $user_username = $_POST['user_username'];
    $user_password = $_POST['user_password'];
    $user_idcard = $_POST['user_idcard'];
    $user_name = $_POST['user_name'];
    $user_tel = $_POST['user_tel'];
    $user_address = $_POST['user_address'];

    
    $sql = "INSERT INTO tb_user (user_username, user_password, user_idcard, user_name, user_tel ,user_address) 
            VALUES (?, ?, ?, ?, ?, ?)";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $user_username, $user_password, $user_idcard, $user_name, $user_tel, $user_address);

    
    if ($stmt->execute()) {
        $_SESSION["login_user"] = "regis";
        header("Location: ../home.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    
    $stmt->close();
}


function updateuser()
{
    global $conn; 

    
    $user_id = $_POST['user_id'];
    $data = array(
        'user_username' => $_POST['user_username'],
        'user_password' => $_POST['user_password'],
        'user_idcard' => $_POST['user_idcard'],
        'user_name' => $_POST['user_name'],
        'user_tel' => $_POST['user_tel'],
        'user_address' => $_POST['user_address']
    );

    
    $sql = "UPDATE tb_user SET 
            user_username = ?, 
            user_password = ?, 
            user_idcard = ?, 
            user_name = ? ,
            user_tel = ? ,
            user_address = ? 
            WHERE user_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssi",
        $data['user_username'],
        $data['user_password'],
        $data['user_idcard'],
        $data['user_name'],
        $data['user_tel'],
        $data['user_address'],
        $user_id
    );

    $_SESSION['user_username'] = $_POST['user_username'];
    $_SESSION['user_password'] = $_POST['user_password'];
    $_SESSION['user_idcard'] = $_POST['user_idcard'];
    $_SESSION['user_name'] = $_POST['user_name'];
    $_SESSION['user_tel'] = $_POST['user_tel'];
    $_SESSION['user_address'] = $_POST['user_address'];

    
    if ($stmt->execute()) {
        $_SESSION["login_user"] = "edit"; 
        header("Location: ../home.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}


function deluser()
{
    global $conn; 
    $user_id = $_POST['user_id'];
    
    $sql = "DELETE FROM tb_user WHERE user_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id); 

    
    if ($stmt->execute()) {
        $_SESSION["pja_user"] = "del"; 
        header("Location: ../user.php");
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    
    $stmt->close();
    $conn->close();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] === 'insertuser') {
        insertuser();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'updateuser') {
        updateuser();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'deluser') {
        deluser();
    }
}


$conn->close();
