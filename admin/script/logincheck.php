<?php
include("../connect.php");

echo '<script src="https://code.jquery.com/jquery-3.6.4.js"></script>';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['admin_name']);
    $password = trim($_POST['admin_password']);

    
    if (empty($username) || empty($password)) {
        $_SESSION["admin_loginch"] = "error";
        header('Location: ../login.php');
        exit;
    } else {
        
        $result = fetch_user_login($username, $password);

        if ($result) {
            
            $_SESSION['admin_id'] = $result['admin_id'];
            $_SESSION['admin_username'] = $result['admin_username'];
            $_SESSION['admin_name'] = $result['admin_name'];
            $_SESSION['admin_tel'] = $result['admin_tel'];
            $_SESSION['admin_address'] = $result['admin_address'];
            
            
                echo "<script>
                    $(document).ready(function() {
                        Swal.fire({
                            title: 'ระบบจัดการ',
                            text: 'หอพัก!',
                            icon: 'success',
                            timer: 2000,
                            allowOutsideClick: false,
                            showConfirmButton: false
                        });
                    });
                </script>";
                header("refresh:2; url=../home.php");
                exit; 
            
        } else {
            $_SESSION["admin_loginch"] = "error";
            header('Location: ../login.php');
            exit;
        }
    }
} else {

    header('Location: ../login.php');
    exit;
}

function fetch_user_login($username, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM tb_admin WHERE admin_username = ? AND admin_password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    }

    return false;
}

?>
