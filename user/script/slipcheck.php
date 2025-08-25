<?php
include("../connect.php"); 
session_start();

global $conn; 

$userid = $_SESSION['user_id'];
$slip_id = $_POST['slip_id'];
$slip_status = 'รอแอดมินตรวจสอบ';

$uploadDir = '../../file_upload/';


if (isset($_FILES['slip_pic']) && $_FILES['slip_pic']['error'] === UPLOAD_ERR_OK) {
    
    
    $filename = uniqid() . '-' . basename($_FILES['slip_pic']['name']);
    $uploadFilePath = $uploadDir . $filename;

    
    if (move_uploaded_file($_FILES['slip_pic']['tmp_name'], $uploadFilePath)) {
        $data['slip_pic'] = $filename; 
    } else {
        die('Error moving the uploaded image file. Code: ' . $_FILES['slip_pic']['error']);
    }
} else {
    die('No file uploaded or there was an upload error.');
}




$sql = "UPDATE tb_slip SET 
        slip_pic = ?,
        slip_status = ?
        WHERE slip_id = ?";


$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}


$stmt->bind_param(
    "ssi", 
    $data['slip_pic'],
    $slip_status,
    $slip_id
);


if ($stmt->execute()) {
    $_SESSION["slip"] = "yes"; 
    header("Location: ../slip.php");
    exit(); 
} else {
    echo "Error updating record: " . $stmt->error;
}


$stmt->close();
?>
