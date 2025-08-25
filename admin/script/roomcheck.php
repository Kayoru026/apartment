<?php
include("../connect.php"); 
session_start();


function insertroom()
{
    global $conn; 

    
    $uploadPath = '../../file_upload/';
    $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $allowedFileTypes = ['application/pdf'];
    $maxSize = 0; 

    
    if (isset($_FILES['room_pic']) && $_FILES['room_pic']['error'] == UPLOAD_ERR_OK) {
        $imageTmpPath = $_FILES['room_pic']['tmp_name'];
        $imageFileName = $_FILES['room_pic']['name'];
        $imageFileSize = $_FILES['room_pic']['size'];
        $imageFileType = $_FILES['room_pic']['type'];

        
        if (in_array($imageFileType, $allowedImageTypes)) {
            
            $newImageFileName = uniqid() . '_' . basename($imageFileName);
            $imageDestination = $uploadPath . $newImageFileName;

            
            if (!move_uploaded_file($imageTmpPath, $imageDestination)) {
                echo "Error moving the uploaded image file.";
                return;
            }
        } else {
            echo "Invalid image file type.";
            return;
        }
    } else {
        echo "No image file uploaded or there was an upload error.";
        return;
    }


    
    $data = array(
        'room_pic' => $newImageFileName,
        'room_name' => $_POST['room_name'],
        'room_price' => $_POST['room_price'],
        'room_detail' => $_POST['room_detail'],
        'room_water' => $_POST['room_water'],
        'room_elec' => $_POST['room_elec']
    );

    
    $sql = "INSERT INTO tb_room (room_pic, room_name, room_price, room_detail, room_water, room_elec) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Prepare failed: " . htmlspecialchars($conn->error));
    }

    $stmt->bind_param('ssisii', $data['room_pic'], $data['room_name'], $data['room_price'], $data['room_detail'], $data['room_water'], $data['room_elec']);

    if ($stmt->execute()) {
        $_SESSION["ap_room"] = "yes";
        header("Location: ../room.php");
        exit(); 
    } else {
        echo "Error saving data to the database: " . htmlspecialchars($stmt->error);
    }
}



function updateroom()
{
    global $conn; 

    $uploadDir = '../../file_upload/';
    $room_id = $_POST['room_id']; 
    $room_picold = '../../file_upload/' . $_POST['room_picold'];

    
    $data = array(
        'room_name' => $_POST['room_name'],
        'room_price' => $_POST['room_price'],
        'room_detail' => $_POST['room_detail'],
        'room_water' => $_POST['room_water'],
        'room_elec' => $_POST['room_elec'],
    );

    
    if (isset($_FILES['room_pic']) && $_FILES['room_pic']['error'] === UPLOAD_ERR_OK) {
        
        $filename = uniqid() . '-' . basename($_FILES['room_pic']['name']);
        $uploadFilePath = $uploadDir . $filename;

        
        if (move_uploaded_file($_FILES['room_pic']['tmp_name'], $uploadFilePath)) {
            unlink($room_picold);
            $data['room_pic'] = $filename; 
        } else {
            echo 'Error moving the uploaded image file. Code: ' . $_FILES['room_pic']['error'];
            return;
        }
    } else {
        $data['room_pic'] = $_POST['room_picold']; 
    }


    
    $sql = "UPDATE tb_room SET 
        room_pic = ?, 
        room_name = ?, 
        room_price = ?, 
        room_detail = ? ,
        room_water = ?,
        room_elec = ?
        WHERE room_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssisiii",
        $data['room_pic'],
        $data['room_name'],
        $data['room_price'],
        $data['room_detail'],
        $data['room_water'],
        $data['room_elec'],
        $room_id
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_room"] = "edit"; 
        header("Location: ../room.php");
        exit(); 
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}







function delroom()
{
    global $conn; 
    $room_id = $_POST['room_id'];
    
    $sql = "DELETE FROM tb_room WHERE room_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $room_id); 

    
    if ($stmt->execute()) {
        $room_picold = '../../file_upload/'.$_POST['room_picold'];
        unlink($room_picold);
        $_SESSION["ap_room"] = "del"; 
        header("Location: ../room.php");
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    
    $stmt->close();
    $conn->close();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] === 'insertroom') {
        insertroom();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'updateroom') {
        updateroom();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delroom') {
        delroom();
    }
}


$conn->close();
