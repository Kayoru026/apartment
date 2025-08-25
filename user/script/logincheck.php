<?php
include("../connect.php");

echo '<script src="https://code.jquery.com/jquery-3.6.4.js"></script>';
echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    $username = trim($_POST['user_username']);
    $password = trim($_POST['user_password']);

    if (empty($username) || empty($password)) {
        $_SESSION["login_user"] = "error";
        header('Location: ../home.php');
        exit;
    } else {
        $result = fetch_user_login($username, $password);

        if ($result) {
            $_SESSION['user_id'] = $result['user_id'];
            $_SESSION['user_username'] = $result['user_username'];
            $_SESSION['user_password'] = $result['user_password'];
            $_SESSION['user_idcard'] = $result['user_idcard'];
            $_SESSION['user_name'] = $result['user_name'];
            $_SESSION['user_tel'] = $result['user_tel'];
            $_SESSION['user_address'] = $result['user_address'];

            
                echo "<script>
                    $(document).ready(function() {
                        Swal.fire({
                            title: 'ยินดีต้อนรับเข้าสู่ระบบ',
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
            $_SESSION["login_user"] = "error";
            header('Location: ../home.php');
            exit;
        }
    }
} else {
    header('Location: ../home.php');
    exit;
}

function fetch_user_login($username, $password) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM tb_user WHERE user_username = ? AND user_password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    }

    return false;
}

?>
