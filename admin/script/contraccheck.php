<?php
include("../connect.php"); 
session_start();


function insertcontrac()
{
    global $conn; 

    
    $user_id = $_POST['user_idadd'];
    $room_id = $_POST['room_idadd'];
    $contrac_datein = $_POST['contrac_datein'];
    $contrac_dateout = $_POST['contrac_dateout'];
    
    $contrac_note = $_POST['contrac_note'];
    $contrac_status = 'รอตรวจสอบ';

    
    $sql = "INSERT INTO tb_contrac (user_id, room_id, contrac_datein, contrac_dateout, contrac_note ,contrac_status) 
            VALUES (?, ?, ?, ?, ?, ?)";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissss", $user_id, $room_id, $contrac_datein, $contrac_dateout, $contrac_note ,$contrac_status);

    
    if ($stmt->execute()) {
        $_SESSION["ap_contrac"] = "yes";
        header("Location: ../contrac.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    
    $stmt->close();
}


function updatecontrac()
{
    global $conn; 

    
    $contrac_id = $_POST['contrac_id'];

    $data = array(
        'user_id' => $_POST['user_idadd'],
        'room_id' => $_POST['room_idadd'],
        'contrac_datein' => $_POST['contrac_datein'],
        'contrac_dateout' => $_POST['contrac_dateout'],
        'contrac_note' => $_POST['contrac_note'],
        'contrac_status' => $_POST['contrac_status']
    );

    
    $sql = "UPDATE tb_contrac SET 
            user_id = ?, 
            room_id = ?, 
            contrac_datein = ?, 
            contrac_dateout = ? ,
            contrac_note = ? ,
            contrac_status = ? 
            WHERE contrac_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iissssi",
        $data['user_id'],
        $data['room_id'],
        $data['contrac_datein'],
        $data['contrac_dateout'],
        $data['contrac_note'],
        $data['contrac_status'],
        $contrac_id
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_contrac"] = "edit"; 
        header("Location: ../contrac.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}


function delcontrac()
{
    global $conn; 
    $contrac_id = $_POST['contrac_id'];
    
    $sql = "DELETE FROM tb_contrac WHERE contrac_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $contrac_id); 

    
    if ($stmt->execute()) {
        $_SESSION["ap_contrac"] = "del"; 
        header("Location: ../contrac.php");
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    
    $stmt->close();
    $conn->close();
}

function yescontrac()
{
    global $conn; 

    
    $contrac_id = $_POST['contrac_id'];

    $data = array(
        'contrac_status' => 'อยู่ในสัญญา'
    );

    
    $sql = "UPDATE tb_contrac SET 
            contrac_status = ? 
            WHERE contrac_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "si",
        $data['contrac_status'],
        $contrac_id
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_contrac"] = "yescon"; 
        header("Location: ../contrac.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}

function nocontrac()
{
    global $conn; 

    
    $contrac_id = $_POST['contrac_id'];

    $data = array(
        'contrac_status' => 'หมดอายุสัญญา'
    );

    
    $sql = "UPDATE tb_contrac SET 
            contrac_status = ? 
            WHERE contrac_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "si",
        $data['contrac_status'],
        $contrac_id
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_contrac"] = "nocon"; 
        header("Location: ../contrac.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}

function checkallcontrac()
{
    global $conn;

    
    $datenow = date('Y-m-d'); 

    $data = array(
        'contrac_status' => 'หมดอายุสัญญา'
    );

    
    $sql = "UPDATE tb_contrac SET 
            contrac_status = ? 
            WHERE contrac_dateout < ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ss",
        $data['contrac_status'], 
        $datenow 
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_contrac"] = "checkallcon"; 
        header("Location: ../contrac.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] === 'insertcontrac') {
        insertcontrac();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'updatecontrac') {
        updatecontrac();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delcontrac') {
        delcontrac();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'yescontrac') {
        yescontrac();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'nocontrac') {
        nocontrac();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'checkallcontrac') {
        checkallcontrac();
    }
    
}


$conn->close();
