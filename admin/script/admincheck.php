<?php
include("../connect.php");
session_start();

function insertadmin()
{
    global $conn;

    $admin_username = $_POST['admin_username'];
    $admin_password = $_POST['admin_password'];
    $admin_name = $_POST['admin_name'];
    $admin_tel = $_POST['admin_tel'];
    $admin_address = $_POST['admin_address'];

    $sql = "INSERT INTO tb_admin (admin_username, admin_password, admin_name, admin_tel, admin_address) 
            VALUES (?, ?, ?, ? ,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $admin_username, $admin_password, $admin_name, $admin_tel, $admin_address);

    if ($stmt->execute()) {
        $_SESSION["ap_admin"] = "yes";
        header("Location: ../admin.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

function updateadmin()
{
    global $conn;

    $admin_id = $_POST['admin_id'];
    $data = array(
        'admin_username' => $_POST['admin_username'],
        'admin_password' => $_POST['admin_password'],
        'admin_name' => $_POST['admin_name'],
        'admin_tel' => $_POST['admin_tel'],
        'admin_address' => $_POST['admin_address']
    );

    $sql = "UPDATE tb_admin SET 
            admin_username = ?, 
            admin_password = ?, 
            admin_name = ?, 
            admin_tel = ? ,
            admin_address = ?
            WHERE admin_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssssi",
        $data['admin_username'],
        $data['admin_password'],
        $data['admin_name'],
        $data['admin_tel'],
        $data['admin_address'],
        $admin_id
    );

    if ($stmt->execute()) {
        $_SESSION["ap_admin"] = "edit";
        header("Location: ../admin.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    $stmt->close();
}

function deladmin()
{
    global $conn;
    $admin_id = $_POST['admin_id'];
    $sql = "DELETE FROM tb_admin WHERE admin_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $admin_id);

    if ($stmt->execute()) {
        $_SESSION["ap_admin"] = "del";
        header("Location: ../admin.php");
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] === 'insertadmin') {
        insertadmin();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'updateadmin') {
        updateadmin();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'deladmin') {
        deladmin();
    }
}

$conn->close();
