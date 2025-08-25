<?php
include("header.php");
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit(); // ควรใช้ exit() เพื่อหยุดการทำงานของ script
}

?>

<!-- datatable -->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>

<style>
    .dataTables_filter input {
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-shadow: inset 1px 1px 2px rgba(0, 0, 0, 0.1);
    }
</style>

<!-- autocomplate -->
<link href="tem/assets/js/jquery-ui.min.css" rel="stylesheet" type="text/css" />
<!-- load jquery library ใช้กับอันบนได้
<script src="tem/assets/js/jquery-3.7.0.js') ?>"></script> -->
<!-- load jquery ui js file -->
<script src="tem/assets/js/jquery-ui.min.js"></script>
<!-- autocomplate -->

<!-- chart -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

<!-- conn database -->
<?php
include('connect.php');
?>
<!-- conn database -->

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-lg-6 col-7">
                            <h6>จัดการข้อมูล ลูกบ้าน&nbsp;&nbsp;&nbsp;<a href="" class="btn btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#exLargeModal"><i class="bi bi-plus"></i> เพิ่ม ลูกบ้าน</a></h6>

                            <!-- Extra Large Modal -->
                            <div class="modal fade" id="exLargeModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="exampleModalLabel4">เพิ่ม ลูกบ้าน</h6>
                                            <!--<button type="button" class="btn-primary btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">X</button>
                                        </div>
                                        <form id="formAccountSettings" method="POST" action="script/usercheck.php" enctype="multipart/form-data">
                                            <input type="hidden" name="action" value="insertuser">
                                            <div class="modal-body ui-front">
                                                <div class="row">
                                                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 mb-2">
                                                        <label for="nameExLarge" class="form-label">Username สำหรับเข้าระบบ</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="user_username" name="user_username" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">Password สำหรับเข้าระบบ</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="password" class="form-control" id="user_password" name="user_password" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">เลขบัตรประชาชน</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="user_idcard" name="user_idcard" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ชื่อ-สกุล</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="user_name" name="user_name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">เบอร์</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="user_tel" name="user_tel" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ที่อยู่</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="user_address" name="user_address" required>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                                    ปิด
                                                </button>
                                                <button type="submit" class="btn btn-secondary">เพิ่มข้อมูล</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Extra Large Modal -->
                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive">
                            <table id="example1" class="table table-striped dt-responsive nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ที่</th>
                                        <th>จัดการ</th>
                                        <th>username</th>
                                        <th>password</th>
                                        <th>เลขบัตรประชาชน</th>
                                        <th>ชื่อ-สกุล</th>
                                        <th>เบอร์</th>
                                        <th>ที่อยู่</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i_num = 0;
                                    //$iduser = $_SESSION['userid'];
                                    $query = "SELECT * FROM tb_user ORDER BY user_id DESC";
                                    $result = mysqli_query($conn, $query);
                                    while ($rowhis = mysqli_fetch_assoc($result)) {
                                        $i_num++;
                                    ?>

                                        <tr>
                                            <td>
                                                <?php echo $i_num ?>
                                            </td>
                                            <td>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#exLargeModaluser<?php echo $rowhis['user_id'] ?>"><i class="bi bi-pencil-square" style="font-size:20px;"></i></a>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#smallModaluser<?php echo $rowhis['user_id'] ?>"><i class="bi bi-trash3" style="font-size:20px;"></i></a>
                                            </td>
                                            <td><mark><?= $rowhis['user_username'] ?></mark></td>
                                            <td><?= str_repeat('•', strlen($rowhis['user_password'])) ?></td>
                                            <td><?= $rowhis['user_idcard'] ?></td>
                                            <td><?= $rowhis['user_name'] ?></td>
                                            <td><?= $rowhis['user_tel'] ?></td>
                                            <td><?= $rowhis['user_address'] ?></td>
                                        </tr>

                                    <?php } ?>

                                </tbody>
                            </table>
                            <script type="text/javascript">
                                $(function() {
                                    $("#example1").DataTable({
                                        //dom: '<"top"flp<"clear">>rt<"bottom"ifp<"clear">>',
                                        "language": {
                                            "decimal": "",
                                            "emptyTable": "ไม่มีรายการข้อมูล",
                                            "info": "แสดงรายการที่ _START_ ถึง _END_ จาก _TOTAL_ รายการ",
                                            "infoEmpty": "ไม่มีรายการข้อมูล",
                                            "infoFiltered": "(กรองจากทั้งหมด _MAX_ รายการ)",
                                            "infoPostFix": "",
                                            "thousands": ",",
                                            "lengthMenu": "แสดง  _MENU_ รายการ",
                                            "loadingRecords": "กำลังโหลดข้อมูล...",
                                            "processing": "กำลังประมวลผล...",
                                            "search": "ค้นหา:",
                                            "zeroRecords": "ไม่พบรายการที่ค้นหา",
                                            "paginate": {
                                                "first": "หน้าแรก",
                                                "last": "หน้าสุดท้าย",
                                                "next": "->",
                                                "previous": "<-"
                                            },
                                            "aria": {
                                                "sortAscending": ": เรียงข้อมูลจากน้อยไปมาก",
                                                "sortDescending": ": เรียงข้อมูลจากมากไปน้อย"
                                            }
                                        }
                                    });
                                });
                            </script>
                        </div>
                    </div>
                </div>
            </div>



            <?php
            $i_num = 0;

            $query1 = "SELECT * FROM tb_user ORDER BY user_id DESC";
            $result1 = mysqli_query($conn, $query1);

            while ($rowhis1 = mysqli_fetch_assoc($result1)) {
                $i_num++;
            ?>
                <!-- Extra Large Modal Edit Tool-->
                <div class="modal fade" id="exLargeModaluser<?php echo $rowhis1['user_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel4">แก้ไขข้อมูลลูกบ้าน</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="script/usercheck.php" enctype="multipart/form-data">
                                <div class="modal-body ui-front">
                                    <div class="row">
                                        <input type="hidden" name="action" value="updateuser">
                                        <input type="hidden" class="form-control" name="user_id" value="<?php echo $rowhis1['user_id'] ?>">

                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 mb-2">
                                            <label for="nameExLarge" class="form-label">Username สำหรับเข้าระบบ</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="user_username" name="user_username" value="<?php echo $rowhis1['user_username'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 mb-2">
                                            <label for="nameExLarge" class="form-label">Password สำหรับเข้าระบบ</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="password" class="form-control" id="user_password" name="user_password" value="<?php echo $rowhis1['user_password'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">เลขบัตรประชาชน</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="user_idcard" name="user_idcard" value="<?php echo $rowhis1['user_idcard'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">ชื่อ-สกุล</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="user_name" name="user_name" value="<?php echo $rowhis1['user_name'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">เบอร์</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="user_tel" name="user_tel" value="<?php echo $rowhis1['user_tel'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">ที่อยู่</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="user_address" name="user_address" value="<?php echo $rowhis1['user_address'] ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                            ปิด
                                        </button>
                                        <button type="submit" class="btn btn-secondary">แก้ไขข้อมูล</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <!-- Extra Large Modal Edit Tool -->

                <!-- Small Modal Delete Tool-->
                <div class="modal fade" id="smallModaluser<?php echo $rowhis1['user_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel2">ลบข้อมูลลูกบ้าน</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="formAccountSettings" method="POST" action="script/usercheck.php">
                                <input type="hidden" name="action" value="deluser">
                                <div class="modal-body">
                                    <div class="row">
                                        <input type="hidden" class="form-control" name="user_id" value="<?php echo $rowhis1['user_id'] ?>">
                                        <div class="col mb-3">
                                            <p>
                                                <b>ชื่อ-สกุล : </b><?php echo $rowhis1['user_name'] ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        ปิด
                                    </button>
                                    <button type="submit" class="btn btn-secondary">ลบข้อมูล</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Small Modal Delete Tool-->
            <?php } ?>

            <?php
            if (isset($_SESSION['ap_user'])) {
                if ($_SESSION['ap_user'] == "yes") {
            ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'เพิ่มข้อมูล',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 1000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
                <?php
                } elseif ($_SESSION['ap_user'] == "edit") {
                ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'แก้ไขข้อมูล',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 1000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
                <?php
                } elseif ($_SESSION['ap_user'] == "del") {
                ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'ลบข้อมูล',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 1000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
            <?php
                }
                unset($_SESSION['ap_user']); // Corrected to use unset() for the session variable
            }
            ?>


            <?php
            include("footer.php");
            ?>