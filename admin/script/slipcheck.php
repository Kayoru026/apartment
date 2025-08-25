<?php
include("../connect.php"); 
session_start();


function insertslip()
{
    global $conn; 

    
    $user_id = $_POST['user_idadd'];
    $room_id = $_POST['room_idadd'];
    $slip_datein = $_POST['slip_datein'];
    $slip_dateout = $_POST['slip_dateout'];
    $slip_center = $_POST['slip_center'];
    $slip_water = $_POST['slip_water'];
    $slip_elec = $_POST['slip_elec'];
    $slip_note = $_POST['slip_note'];
    $slip_status = 'ค้างชำระ';

    
    $sql = "INSERT INTO tb_slip (user_id, room_id, slip_datein, slip_dateout, slip_center ,slip_water ,slip_elec ,slip_note ,slip_status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iissiiiss", $user_id, $room_id, $slip_datein, $slip_dateout, $slip_center ,$slip_water ,$slip_elec ,$slip_note ,$slip_status);

    
    if ($stmt->execute()) {
        $_SESSION["ap_slip"] = "yes";
        header("Location: ../slip.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    
    $stmt->close();
}


function updateslip()
{
    global $conn; 

    
    $slip_id = $_POST['slip_id'];

    $data = array(
        'user_id' => $_POST['user_idadd'],
        'room_id' => $_POST['room_idadd'],
        'slip_datein' => $_POST['slip_datein'],
        'slip_dateout' => $_POST['slip_dateout'],
        'slip_center' => $_POST['slip_center'],
        'slip_water' => $_POST['slip_water'],
        'slip_elec' => $_POST['slip_elec'],
        'slip_note' => $_POST['slip_note'],
        'slip_status' => $_POST['slip_status']
    );

    
    $sql = "UPDATE tb_slip SET 
            user_id = ?, 
            room_id = ?, 
            slip_datein = ?, 
            slip_dateout = ? ,
            slip_center = ? ,
            slip_water = ? ,
            slip_elec = ? ,
            slip_note = ? ,
            slip_status = ?
            WHERE slip_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iissiiissi",
        $data['user_id'],
        $data['room_id'],
        $data['slip_datein'],
        $data['slip_dateout'],
        $data['slip_center'],
        $data['slip_water'],
        $data['slip_elec'],
        $data['slip_note'],
        $data['slip_status'],
        $slip_id
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_slip"] = "edit"; 
        header("Location: ../slip.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}


function delslip()
{
    global $conn; 
    $slip_id = $_POST['slip_id'];
    
    $sql = "DELETE FROM tb_slip WHERE slip_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $slip_id); 

    
    if ($stmt->execute()) {
        $_SESSION["ap_slip"] = "del"; 
        header("Location: ../slip.php");
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    
    $stmt->close();
    $conn->close();
}

function yesslip()
{
    global $conn; 

    
    $slip_id = $_POST['slip_id'];

    $data = array(
        'slip_status' => 'ชำระเรียบร้อย'
    );

    
    $sql = "UPDATE tb_slip SET 
            slip_status = ? 
            WHERE slip_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "si",
        $data['slip_status'],
        $slip_id
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_slip"] = "yescon"; 
        header("Location: ../slip.php");
    } else {
        echo "Error updating record: " . $stmt->error;
    }

    
    $stmt->close();
}

function noslip()
{
    global $conn; 

    
    $slip_id = $_POST['slip_id'];

    $data = array(
        'slip_status' => 'ค้างชำระ'
    );

    
    $sql = "UPDATE tb_slip SET 
            slip_status = ? 
            WHERE slip_id = ?";

    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "si",
        $data['slip_status'],
        $slip_id
    );

    
    if ($stmt->execute()) {
        $_SESSION["ap_slip"] = "nocon"; 
        header("Location: ../slip.php");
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
    if (isset($_POST['action']) && $_POST['action'] === 'insertslip') {
        insertslip();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'updateslip') {
        updateslip();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delslip') {
        delslip();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'yesslip') {
        yesslip();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'noslip') {
        noslip();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'checkallcontrac') {
        checkallcontrac();
    }
    
}


$conn->close();
