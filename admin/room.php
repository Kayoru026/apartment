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
                            <h6>จัดการข้อมูลห้องพัก&nbsp;&nbsp;&nbsp;<a href="" class="btn btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#exLargeModal"><i class="bi bi-plus"></i> เพิ่มห้องพัก</a></h6>

                            <!-- Extra Large Modal -->
                            <div class="modal fade" id="exLargeModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="exampleModalLabel4">เพิ่มห้องพัก</h6>
                                            <!--<button type="button" class="btn-primary btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">X</button>
                                        </div>
                                        <form id="formAccountSettings" method="POST" action="script/roomcheck.php" enctype="multipart/form-data">
                                            <input type="hidden" name="action" value="insertroom">
                                            <div class="modal-body ui-front">
                                                <div class="row">
                                                    <div class="col-xl-2 col-lg-2 col-md-12 col-sm-12 mb-2">
                                                        <label for="nameExLarge" class="form-label">อัพโหลดรูปห้องพัก</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input class="form-control" type="file" name="room_pic" accept="image/*" required />
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ชื่อห้องพัก</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="room_name" name="room_name" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ราคาห้องพักต่อ 1 เดือน</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="number" class="form-control" id="room_price" name="room_price" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">รายละเอียดห้องพัก (เช่นมีพัดลม แอร์)</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="room_detail" name="room_detail" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ค่าน้ำต่อ 1 หน่วย</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="number" class="form-control" id="room_water" name="room_water" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ค่าไฟต่อ 1 หน่วย</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="number" class="form-control" id="room_elec" name="room_elec" required>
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
                                        <th>ชื่อห้องพัก</th>
                                        <th>รายละเอียดห้องพัก</th>
                                        <th>ราคาห้องพักต่อ 1 เดือน</th>
                                        <th>ค่าน้ำต่อ 1 หน่วย</th>
                                        <th>ค่าไฟต่อ 1 หน่วย</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i_num = 0;
                                    //$iduser = $_SESSION['userid'];
                                    $query = "SELECT * FROM tb_room ORDER BY room_id DESC";
                                    $result = mysqli_query($conn, $query);
                                    while ($rowhis = mysqli_fetch_assoc($result)) {
                                        $i_num++;
                                    ?>

                                        <tr>
                                            <td>
                                                <?php echo $i_num ?>
                                            </td>
                                            <td>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#exLargeModaluser<?php echo $rowhis['room_id'] ?>"><i class="bi bi-pencil-square" style="font-size:20px;"></i></a>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#smallModaluser<?php echo $rowhis['room_id'] ?>"><i class="bi bi-trash3" style="font-size:20px;"></i></a>
                                                <img class="" src="<?php echo ('../file_upload/') ?><?= $rowhis['room_pic'] ?>" height="80">
                                            </td>
                                            <td><?= $rowhis['room_name'] ?></td>
                                            <td><?= $rowhis['room_detail'] ?></td>
                                            <td><?= number_format($rowhis['room_price']) ?></td>
                                            <td><?= number_format($rowhis['room_water']) ?></td>
                                            <td><?= number_format($rowhis['room_elec']) ?></td>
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

            $query1 = "SELECT * FROM tb_room ORDER BY room_id DESC";
            $result1 = mysqli_query($conn, $query1);

            while ($rowhis1 = mysqli_fetch_assoc($result1)) {
                $i_num++;
            ?>
                <!-- Extra Large Modal Edit Tool-->
                <div class="modal fade" id="exLargeModaluser<?php echo $rowhis1['room_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel4">แก้ไขข้อมูลห้องพัก</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="script/roomcheck.php" enctype="multipart/form-data">
                                <div class="modal-body ui-front">
                                    <div class="row">
                                        <input type="hidden" name="action" value="updateroom">
                                        <input type="hidden" class="form-control" name="room_id" value="<?php echo htmlspecialchars($rowhis1['room_id']); ?>">
                                        <input type="hidden" class="form-control" name="room_picold" value="<?php echo htmlspecialchars($rowhis1['room_pic']); ?>">

                                        <div class="col-xl-2 col-lg-2 col-md-12 col-sm-12 mb-2">
                                            <label for="room_pic" class="form-label">อัพโหลดไฟล์รูป</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input class="form-control" type="file" name="room_pic" accept="image/*" />
                                                <img src="<?php echo '../file_upload/' . htmlspecialchars($rowhis1['room_pic']); ?>" height="40" alt="">
                                            </div>
                                        </div>

                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                            <label for="room_name" class="form-label">ชื่อห้องพัก</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="room_name" name="room_name" value="<?php echo htmlspecialchars($rowhis1['room_name']); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <label for="room_detail" class="form-label">รายละเอียดห้องพัก</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="room_detail" name="room_detail" value="<?php echo htmlspecialchars($rowhis1['room_detail']); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                            <label for="room_price" class="form-label">ราคาห้องพักต่อ 1 เดือน</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" class="form-control" id="room_price" name="room_price" value="<?php echo htmlspecialchars($rowhis1['room_price']); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                            <label for="room_water" class="form-label">ค่าน้ำต่อ 1 หน่วย</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" class="form-control" id="room_water" name="room_water" value="<?php echo htmlspecialchars($rowhis1['room_water']); ?>" required>
                                            </div>
                                        </div>

                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                            <label for="room_elec" class="form-label">ค่าไฟต่อ 1 หน่วย</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="number" class="form-control" id="room_elec" name="room_elec" value="<?php echo htmlspecialchars($rowhis1['room_elec']); ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">ปิด</button>
                                        <button type="submit" class="btn btn-secondary">แก้ไขข้อมูล</button>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>


                <!-- Extra Large Modal Edit Tool -->

                <!-- Small Modal Delete Tool-->
                <div class="modal fade" id="smallModaluser<?php echo $rowhis1['room_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel2">ลบข้อมูลห้องพัก</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="formAccountSettings" method="POST" action="script/roomcheck.php">
                                <input type="hidden" name="action" value="delroom">
                                <div class="modal-body">
                                    <div class="row">
                                        <input type="hidden" class="form-control" name="room_id" value="<?php echo $rowhis1['room_id'] ?>">
                                        <input type="hidden" class="form-control" name="room_picold" value="<?php echo htmlspecialchars($rowhis1['room_pic']); ?>">

                                        <div class="col mb-3">
                                            <p>
                                                <b>ชื่อห้องพัก : </b><?php echo $rowhis1['room_name'] ?>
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
            if (isset($_SESSION['ap_room'])) {
                if ($_SESSION['ap_room'] == "yes") {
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
                } elseif ($_SESSION['ap_room'] == "edit") {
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
                } elseif ($_SESSION['ap_room'] == "del") {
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
                unset($_SESSION['ap_room']); // Corrected to use unset() for the session variable
            }
            ?>


            <?php
            include("footer.php");
            ?>