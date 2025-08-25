<?php
include("../connect.php"); 
session_start();


function insertcomplaint()
{
    global $conn; 

    
    $user_id = $_POST['user_id'];
    $room_id = $_POST['room_id'];
    $complaint_note = $_POST['complaint_note'];

    
    $sql = "INSERT INTO tb_complaint (user_id, room_id, complaint_note) 
            VALUES (?, ?, ?)";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $room_id, $complaint_note);

    
    if ($stmt->execute()) {
        $_SESSION["login_user"] = "complaint";
        header("Location: ../home.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    
    $stmt->close();
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] === 'insertcomplaint') {
        insertcomplaint();
    }
}


$conn->close();
