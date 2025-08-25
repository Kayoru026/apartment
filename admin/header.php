<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>
    ระบบจัดการหอพัก
  </title>
  <link rel="icon" type="image/png" href="../logologin.png" />
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="tem/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="tem/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="tem/assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="tem/assets/css/soft-ui-dashboard2.css?v=1.0.3" rel="stylesheet" />

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

  <!-- sweet alert js & css -->
  <script src="https://code.jquery.com/jquery-3.6.4.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- datatable -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" />

  <!-- search dropdown list -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

  <!-- Style -->
  <link href='https://fonts.googleapis.com/css?family=Prompt' rel='stylesheet'>
  <style>
    body {
      font-family: 'Prompt';
    }

    h3,
    h4,
    h5,
    h6,
    p,
    label,
    select {
      font-family: 'Prompt';
    }



    .h-100 {
      height: 90% !important;
    }
  </style>

  <!-- qr code -->
  <script src="tem/assets/js/qrcode.js"></script>

</head>

<?php
session_start(); // Start the session at the top
ini_set('display_error', '0');
error_reporting(0);


if (!isset($_SESSION['admin_id'])) {
  header('Location: login.php');
  exit();
}
?>

<body class="g-sidenav-show  bg-gray-100">
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href="home.php">
        <img src="../logologin.png" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold">ระบบจัดการหอพัก</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto  max-height-vh-100 h-100" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="home.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-house-fill"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">จัดการข้อมูลทั่วไป</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="admin.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-person-workspace"></i>
              </svg>
            </div>
            <span class="nav-link-text ms-1">ข้อมูล admin</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="user.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-people-fill"></i>
            </div>
            <span class="nav-link-text ms-1">ข้อมูลลูกบ้าน</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="room.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-hospital"></i>
            </div>
            <span class="nav-link-text ms-1">ข้อมูลห้องพัก</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">จัดการข้อมูลสัญญาเช่า</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contrac.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-link-45deg"></i>
            </div>
            <span class="nav-link-text ms-1">ข้อมูลสัญญาเช่า</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">จัดการค่าใช้จ่ายของลูกบ้าน</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="slip.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-database"></i>
            </div>
            <span class="nav-link-text ms-1">บันทึกค่าใช้จ่ายของลูกบ้าน</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="money.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-currency-bitcoin"></i>
            </div>
            <span class="nav-link-text ms-1">สรุปการชำระเงิน</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">ปัญหาห้องพัก/อุปกรณ์</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="complaint.php">
            <div class="shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
              <i class="bi bi-exclamation-triangle"></i>
            </div>
            <span class="nav-link-text ms-1">แจ้งปัญหาหอพัก/ของชำรุด</span>
          </a>
        </li>
      </ul>
    </div>
  </aside>
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <h6 class="font-weight-bolder mb-0">ระบบจัดการหอพัก</h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">

          </div>
          <ul class="navbar-nav  justify-content-end">
            <li class="nav-item dropdown pe-2 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-fill"></i>
                <span class="d-sm-inline d-none"><?php echo $_SESSION['admin_name']; ?></span> | <?php echo $_SESSION['admin_tel']; ?></span>
              </a>
              <ul class="dropdown-menu  dropdown-menu-end  px-2 py-3 me-sm-n4" aria-labelledby="dropdownMenuButton">
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="javascript:;">
                    <div class="d-flex py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold"><?php echo $_SESSION['admin_name']; ?></span> | <?php echo $_SESSION['admin_tel']; ?>
                          <br>
                          <span class="d-sm-inline d-none">สิทธ์การใช้งาน : ผู้ดูแลระบบ</span>
                        </h6>

                      </div>
                    </div>
                  </a>
                </li>
                <li class="mb-2">
                  <a class="dropdown-item border-radius-md" href="logout.php">
                    <div class="d-flex py-1">
                      <div class="d-flex flex-column justify-content-center">
                        <h6 class="text-sm font-weight-normal mb-1">
                          <span class="font-weight-bold">ออกจากระบบ</span>
                        </h6>
                      </div>
                    </div>
                  </a>
                </li>
              </ul>
            </li>
            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->