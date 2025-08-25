<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>หอพัก</title>
  <link rel="icon" type="image/png" href="../logologin.png" />

  <link rel="stylesheet" type="text/css" href="temuser/css/vendor.css">

  <!-- Link Swiper's CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />


  <!-- Link Bootstrap's CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

  <link rel="stylesheet" href="temuser/style.css">

  <!-- Google Fonts ================================================== -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

  <!-- script ================================================== -->
  <script src="temuser/js/modernizr.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

  <!-- sweet alert js & css -->
  <script src="https://code.jquery.com/jquery-3.6.4.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- datatable -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" />
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" />

  <!-- Style -->
  <link href='https://fonts.googleapis.com/css?family=Prompt' rel='stylesheet'>
  <style>
    body {
      font-family: 'Prompt';
    }

    h1,
    h2,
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
</head>

<?php
session_start(); // Start the session at the top
include("connect.php");
ini_set('display_error', '0');
error_reporting(0);
$user_id = $_SESSION['user_id'];
?>

<body data-bs-spy="scroll" data-bs-target="#navbar-example2" tabindex="0">

  <!-- nav bar start  -->
  <header id="nav" class="site-header position-fixed text-white bg-dark">
    <nav id="navbar-example2" class="navbar navbar-expand-lg py-2">

      <div class="container ">

        <a class="navbar-brand" href="home.php"><img src="../logologin.png" alt="image" height="50">หอพัก</a>


        <button class="navbar-toggler text-white" type="button" data-bs-toggle="offcanvas"
          data-bs-target="#offcanvasNavbar2" aria-controls="offcanvasNavbar2" aria-label="Toggle navigation"><ion-icon
            name="menu-outline" style="font-size: 30px;"></ion-icon></button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar2"
          aria-labelledby="offcanvasNavbar2Label">
          <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasNavbar2Label">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
              aria-label="Close"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav align-items-center justify-content-end align-items-center flex-grow-1 ">
              <li class="nav-item">
                <a class="nav-link active me-md-4" href="home.php#home">หน้าแรก</a>
              </li>
              <li class="nav-item">
                <a class="nav-link me-md-4" href="#residence">หอพักของเรา</a>
              </li>

              <?php
              if ($user_id != '') { ?>
                <li class="nav-item dropdown ">
                  <a class="nav-link me-md-4 text-center dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
                    aria-expanded="false">ข้อมูลลูกบ้าน : <?php echo $_SESSION['user_name']; ?></a>
                  <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a href="contrac.php" class="dropdown-item">ข้อมูลสัญญาเช่า</a>
                    </li>
                    <li><a href="slip.php" class="dropdown-item">ข้อมูลค่าห้อง</a>
                    </li>
                    <li>
                      <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModalComplaint">แจ้งปัญหาหอพัก/ของชำรุด</a>
                    </li>
                    <li>
                      <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModaledit">แก้ไขข้อมูลส่วนตัว</a>
                    </li>
                    <li><a href="logout.php" class="dropdown-item">ออกจากระบบ</a>
                    </li>
                  </ul>
                </li>
              <?php } ?>


              <!-- Modal Complaint -->
              <div class="modal fade" id="exampleModalComplaint" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="tabs-listing mt-4">
                        <h5 style="color: #1A242F;">แจ้งปัญหาหอพัก/ของชำรุด</h5>
                        <div class="tab-content" id="nav-tabContent">

                          <form id="form4" class="form-group flex-wrap p-3" method="POST" action="script/complaintcheck.php" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="insertcomplaint">
                            <input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

                            <div class="form-input col-lg-12 my-4">
                              <label for="exampleInputEmail4"
                                class="form-label fs-6 text-uppercase fw-bold text-black">ห้องพัก</label>
                              <div class="input-group input-group-outline mb-3">
                                <?php
                                $sqlroom = "SELECT room_id,room_name,room_price FROM tb_room";
                                $resultroom = $conn->query($sqlroom);
                                if ($resultroom->num_rows > 0) {
                                  $dataroom = array();
                                  while ($rowroom = $resultroom->fetch_assoc()) {
                                    $dataroom[] = $rowroom;
                                  }
                                } else {
                                  echo "หาข้อมูลไม่พบ";
                                }
                                ?>
                                <select class="form-control" name="room_id" id="room_id" required>
                                  <?php
                                  foreach ($dataroom as $rowroom) {
                                    $showroom = $rowroom["room_name"] . ' | ' . $rowroom["room_price"];
                                    echo '<option value="' . $rowroom["room_id"] . '">' . $showroom . '</option>';
                                  }
                                  ?>
                                </select>
                                <script>
                                  $(document).ready(function() {
                                    $("#room_id").select2();
                                  });
                                </script>
                              </div>
                            </div>

                            <div class="form-input col-lg-12 my-4">
                              <label for="exampleInputEmail4"
                                class="form-label fs-6 text-uppercase fw-bold text-black">ปัญหาหอพัก/ของชำรุด</label>
                              <input type="text" id="complaint_note" name="complaint_note" placeholder="ปัญหาหอพัก/ของชำรุด"
                                class="form-control ps-3" required>
                            </div>


                            <div class="d-grid my-3">
                              <button
                                class="btn btn-primary btn-lg btn-dark text-uppercase btn-rounded-none fs-6">แจ้งปัญหาหอพัก/ของชำรุด</button>
                            </div>
                          </form>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              <!-- Modal Edit -->
              <div class="modal fade" id="exampleModaledit" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div class="tabs-listing mt-4">
                        <h5 style="color: #1A242F;">แก้ไขข้อมูลส่วนตัว</h5>
                        <div class="tab-content" id="nav-tabContent">

                          <form id="form4" class="form-group flex-wrap p-3" method="POST" action="script/usercheck.php" enctype="multipart/form-data">

                            <input type="hidden" name="action" value="updateuser">
                            <input type="hidden" class="form-control" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

                            <div class="form-input col-lg-12 my-4">
                              <label for="exampleInputEmail4"
                                class="form-label fs-6 text-uppercase fw-bold text-black">Username สำหรับเข้าระบบ</label>
                              <input type="text" id="user_username" name="user_username" placeholder="Username"
                                class="form-control ps-3" value="<?php echo $_SESSION['user_username']; ?>" required readonly>
                            </div>
                            <div class="form-input col-lg-12 my-4">
                              <label for="inputPassword4"
                                class="form-label  fs-6 text-uppercase fw-bold text-black">Password สำหรับเข้าระบบ</label>
                              <input type="password" id="user_password" name="user_password" placeholder="Password"
                                class="form-control ps-3" aria-describedby="passwordHelpBlock" value="<?php echo $_SESSION['user_password']; ?>" required>
                            </div>
                            <div class="form-input col-lg-12 my-4">
                              <label for="exampleInputEmail4"
                                class="form-label fs-6 text-uppercase fw-bold text-black">เลขบัตรประชาชน</label>
                              <input type="text" id="user_idcard" name="user_idcard" placeholder="เลขบัตรประชาชน"
                                class="form-control ps-3" value="<?php echo $_SESSION['user_idcard']; ?>" required>
                            </div>
                            <div class="form-input col-lg-12 my-4">
                              <label for="exampleInputEmail4"
                                class="form-label fs-6 text-uppercase fw-bold text-black">ชื่อ-สกุล</label>
                              <input type="text" id="user_name" name="user_name" placeholder="ชื่อ-สกุล"
                                class="form-control ps-3" value="<?php echo $_SESSION['user_name']; ?>" required>
                            </div>
                            <div class="form-input col-lg-12 my-4">
                              <label for="exampleInputEmail4"
                                class="form-label fs-6 text-uppercase fw-bold text-black">เบอร์</label>
                              <input type="text" id="user_tel" name="user_tel" placeholder="เบอร์"
                                class="form-control ps-3" value="<?php echo $_SESSION['user_tel']; ?>" required>
                            </div>
                            <div class="form-input col-lg-12 my-4">
                              <label for="exampleInputEmail4"
                                class="form-label fs-6 text-uppercase fw-bold text-black">ที่อยู่</label>
                              <input type="text" id="user_username" name="user_address" placeholder="ที่อยู่"
                                class="form-control ps-3" value="<?php echo $_SESSION['user_address']; ?>" required>
                            </div>

                            <div class="d-grid my-3">
                              <button
                                class="btn btn-primary btn-lg btn-dark text-uppercase btn-rounded-none fs-6">แก้ไขข้อมูลส่วนตัว</button>
                            </div>
                          </form>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>



              <?php
              if ($user_id == '') { ?>
                <li class="nav-item">
                  <a class="nav-link mx-md-4" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">เข้าสู่ระบบ</a>
                </li>

                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                  aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div class="tabs-listing mt-4">
                          <nav>
                            <div class="nav nav-tabs d-flex justify-content-center border-0" id="nav-tab" role="tablist">
                              <button class="btn btn-outline-primary text-uppercase me-3 active" id="nav-sign-in-tab"
                                data-bs-toggle="tab" data-bs-target="#nav-sign-in" type="button" role="tab"
                                aria-controls="nav-sign-in" aria-selected="true">เข้าสู่ระบบ</button>
                              <button class="btn btn-outline-primary text-uppercase" id="nav-register-tab"
                                data-bs-toggle="tab" data-bs-target="#nav-register" type="button" role="tab"
                                aria-controls="nav-register" aria-selected="false">สมัครสมาชิก</button>
                            </div>
                          </nav>
                          <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade active show" id="nav-sign-in" role="tabpanel"
                              aria-labelledby="nav-sign-in-tab">
                              <form id="form1" class="form-group flex-wrap p-3" method="POST" action="script/logincheck.php" enctype="multipart/form-data">
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail1"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">Username สำหรับเข้าระบบ</label>
                                  <input type="text" id="user_username" name="user_username" placeholder="Username"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="inputPassword1"
                                    class="form-label  fs-6 text-uppercase fw-bold text-black">Password สำหรับเข้าระบบ</label>
                                  <input type="password" id="user_password" name="user_password" placeholder="Password"
                                    class="form-control ps-3" aria-describedby="passwordHelpBlock">
                                  <div id="passwordHelpBlock" class="form-text text-center">
                                  </div>
                                </div>

                                <div class="d-grid my-3">
                                  <button class="btn btn-primary btn-lg btn-dark text-uppercase btn-rounded-none fs-6">เข้าสู่ระบบ</button>
                                </div>
                              </form>
                            </div>
                            <div class="tab-pane fade" id="nav-register" role="tabpanel"
                              aria-labelledby="nav-register-tab">
                              <form id="form4" class="form-group flex-wrap p-3" method="POST" action="script/usercheck.php" enctype="multipart/form-data">

                                <input type="hidden" name="action" value="insertuser">

                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">Username สำหรับเข้าระบบ</label>
                                  <input type="text" id="user_username" name="user_username" placeholder="Username"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="inputPassword4"
                                    class="form-label  fs-6 text-uppercase fw-bold text-black">Password สำหรับเข้าระบบ</label>
                                  <input type="password" id="user_password" name="user_password" placeholder="Password"
                                    class="form-control ps-3" aria-describedby="passwordHelpBlock">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">เลขบัตรประชาชน</label>
                                  <input type="text" id="user_idcard" name="user_idcard" placeholder="เลขบัตรประชาชน"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">ชื่อ-สกุล</label>
                                  <input type="text" id="user_name" name="user_name" placeholder="ชื่อ-สกุล"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">เบอร์</label>
                                  <input type="text" id="user_tel" name="user_tel" placeholder="เบอร์"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">ที่อยู่</label>
                                  <input type="text" id="user_username" name="user_address" placeholder="ที่อยู่"
                                    class="form-control ps-3">
                                </div>

                                <div class="d-grid my-3">
                                  <button
                                    class="btn btn-primary btn-lg btn-dark text-uppercase btn-rounded-none fs-6">สมัครสมาชิก</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>


                <li class="nav-item">
                  <a class="btn-medium btn btn-primary" href="#" data-bs-toggle="modal"
                    data-bs-target="#exampleModal2">สมัครสมาชิก</a>
                </li>
                <!-- Modal -->
                <div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel"
                  aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div class="tabs-listing mt-4">
                          <nav>
                            <div class="nav nav-tabs d-flex justify-content-center border-0" id="nav-tab2" role="tablist">
                              <button class="btn btn-outline-primary text-uppercase me-4 " id="nav-sign-in-tab2"
                                data-bs-toggle="tab" data-bs-target="#nav-sign-in2" type="button" role="tab"
                                aria-controls="nav-sign-in2" aria-selected="false">เข้าสู่ระบบ</button>
                              <button class="btn btn-outline-primary text-uppercase active" id="nav-register-tab2"
                                data-bs-toggle="tab" data-bs-target="#nav-register2" type="button" role="tab"
                                aria-controls="nav-register2" aria-selected="true">สมัครสมาชิก</button>
                            </div>
                          </nav>
                          <div class="tab-content" id="nav-tabContent1">
                            <div class="tab-pane fade " id="nav-sign-in2" role="tabpanel"
                              aria-labelledby="nav-sign-in-tab2">
                              <form id="form1" class="form-group flex-wrap p-3" method="POST" action="script/logincheck.php" enctype="multipart/form-data">
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail1"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">Username สำหรับเข้าระบบ</label>
                                  <input type="text" id="user_username" name="user_username" placeholder="Username"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="inputPassword1"
                                    class="form-label  fs-6 text-uppercase fw-bold text-black">Password สำหรับเข้าระบบ</label>
                                  <input type="password" id="user_password" name="user_password" placeholder="Password"
                                    class="form-control ps-3" aria-describedby="passwordHelpBlock">
                                  <div id="passwordHelpBlock" class="form-text text-center">
                                  </div>
                                </div>

                                <div class="d-grid my-3">
                                  <button class="btn btn-primary btn-lg btn-dark text-uppercase btn-rounded-none fs-6">เข้าสู่ระบบ</button>
                                </div>
                              </form>
                            </div>
                            <div class="tab-pane fade active show" id="nav-register2" role="tabpanel"
                              aria-labelledby="nav-register-tab2">
                              <form id="form4" class="form-group flex-wrap p-3" method="POST" action="script/usercheck.php" enctype="multipart/form-data">

                                <input type="hidden" name="action" value="insertuser">

                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">Username สำหรับเข้าระบบ</label>
                                  <input type="text" id="user_username" name="user_username" placeholder="Username"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="inputPassword4"
                                    class="form-label  fs-6 text-uppercase fw-bold text-black">Password สำหรับเข้าระบบ</label>
                                  <input type="password" id="user_password" name="user_password" placeholder="Password"
                                    class="form-control ps-3" aria-describedby="passwordHelpBlock">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">เลขบัตรประชาชน</label>
                                  <input type="text" id="user_idcard" name="user_idcard" placeholder="เลขบัตรประชาชน"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">ชื่อ-สกุล</label>
                                  <input type="text" id="user_name" name="user_name" placeholder="ชื่อ-สกุล"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">เบอร์</label>
                                  <input type="text" id="user_tel" name="user_tel" placeholder="เบอร์"
                                    class="form-control ps-3">
                                </div>
                                <div class="form-input col-lg-12 my-4">
                                  <label for="exampleInputEmail4"
                                    class="form-label fs-6 text-uppercase fw-bold text-black">ที่อยู่</label>
                                  <input type="text" id="user_username" name="user_address" placeholder="ที่อยู่"
                                    class="form-control ps-3">
                                </div>

                                <div class="d-grid my-3">
                                  <button
                                    class="btn btn-primary btn-lg btn-dark text-uppercase btn-rounded-none fs-6">สมัครสมาชิก</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php  } ?>

            </ul>

          </div>
        </div>


      </div>
    </nav>
  </header>