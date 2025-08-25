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

<style>
    .select2-container {
        /* width: 200px;
    Set the desired width */
    }

    .select2-container--default .select2-selection--single {
        height: 40px;
        /* Set the desired height */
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
                        <div class="col-lg-12 col-12">
                            <h6>จัดการข้อมูลสัญญาเช่า&nbsp;&nbsp;&nbsp;
                                <a href="" class="btn btn-secondary me-2" data-bs-toggle="modal" data-bs-target="#exLargeModal"><i class="bi bi-plus"></i> เพิ่มสัญญาเช่า</a>
                                <a href="" class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#exSmModalCheckall"><i class="bi bi-shield-check"></i> ตรวจสอบสัญญาหมดอายุทั้งหมด</a>
                            </h6>

                            <!-- Extra Large Modal -->
                            <div class="modal fade" id="exLargeModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-xl" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="exampleModalLabel4">เพิ่มสัญญาเช่า</h6>
                                            <!--<button type="button" class="btn-primary btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">X</button>
                                        </div>
                                        <form id="formAccountSettings" method="POST" action="script/contraccheck.php" enctype="multipart/form-data">
                                            <input type="hidden" name="action" value="insertcontrac">
                                            <div class="modal-body ui-front">
                                                <div class="row">
                                                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ลูกบ้าน</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <?php
                                                            $sqluser = "SELECT user_id,user_idcard,user_name FROM tb_user";
                                                            $resultuser = $conn->query($sqluser);
                                                            if ($resultuser->num_rows > 0) {
                                                                $datauser = array();
                                                                while ($rowuser = $resultuser->fetch_assoc()) {
                                                                    $datauser[] = $rowuser;
                                                                }
                                                            } else {
                                                                echo "หาข้อมูลไม่พบ";
                                                            }
                                                            ?>
                                                            <select class="form-select" name="user_idadd" id="user_idadd" required>
                                                                <option value="" selected disabled>เลือกข้อมูล</option>
                                                                <?php
                                                                foreach ($datauser as $rowuser) {
                                                                    $showuser = $rowuser["user_idcard"] . ' | ' . $rowuser["user_name"];
                                                                    echo '<option value="' . $rowuser["user_id"] . '">' . $showuser . '</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                            <script>
                                                                $(document).ready(function() {
                                                                    $("#user_idadd").select2();
                                                                });
                                                            </script>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ห้องพัก</label>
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
                                                            <select class="form-select" name="room_idadd" id="room_idadd" required>
                                                                <option value="" selected disabled>เลือกข้อมูล</option>
                                                                <?php
                                                                foreach ($dataroom as $rowroom) {
                                                                    $showroom = $rowroom["room_name"] . ' | ' . $rowroom["room_price"];
                                                                    echo '<option value="' . $rowroom["room_id"] . '">' . $showroom . '</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                            <script>
                                                                $(document).ready(function() {
                                                                    $("#room_idadd").select2();
                                                                });
                                                            </script>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">สัญญาเริ่มตั้งแต่วันที่</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="date" class="form-control" id="contrac_datein" name="contrac_datein" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">ถึง</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="date" class="form-control" id="contrac_dateout" name="contrac_dateout" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                                        <label for="nameExLarge" class="form-label">หมายเหตุ</label>
                                                        <div class="input-group input-group-outline mb-3">
                                                            <input type="text" class="form-control" id="contrac_note" name="contrac_note" required>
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

                            <!-- Extra SM Modal -->
                            <div class="modal fade" id="exSmModalCheckall" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title" id="exampleModalLabel4">ตรวจสอบสัญญาหมดอายุทั้งหมด</h6>
                                            <!--<button type="button" class="btn-primary btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">X</button>
                                        </div>
                                        <form id="formAccountSettings" method="POST" action="script/contraccheck.php" enctype="multipart/form-data">
                                            <input type="hidden" name="action" value="checkallcontrac">
                                            <div class="modal-body ui-front">
                                               <p>ตรวจสอบสัญญาหมดอายุทั้งหมดของลูกบ้านทั้งหมด</p>

                                            </div>
                                            <div class="modal-footer">
                                                
                                                <button type="submit" class="btn btn-secondary">ตรวจสอบสัญญาหมดอายุทั้งหมด</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- Extra SM Modal -->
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
                                        <th>สถานะ</th>
                                        <th>ลูกบ้าน</th>
                                        <th>ห้องพัก</th>
                                        <th>วันที่สัญญามีผล</th>
                                        <th>หมายเหตุ</th>
                                        <th>วันที่เพิ่มในระบบ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i_num = 0;
                                    //$iduser = $_SESSION['userid'];
                                    $query = "SELECT * FROM tb_contrac
                                    LEFT JOIN tb_user ON tb_contrac.user_id = tb_user.user_id
                                    LEFT JOIN tb_room ON tb_contrac.room_id = tb_room.room_id
                                    ORDER BY contrac_id DESC";
                                    $result = mysqli_query($conn, $query);
                                    while ($rowhis = mysqli_fetch_assoc($result)) {
                                        $i_num++;
                                    ?>

                                        <tr>
                                            <td>
                                                <?php echo $i_num ?>
                                            </td>
                                            <td>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#exLargeModaluser<?php echo $rowhis['contrac_id'] ?>"><i class="bi bi-pencil-square" style="font-size:20px;"></i></a>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#smallModaluser<?php echo $rowhis['contrac_id'] ?>"><i class="bi bi-trash3" style="font-size:20px;"></i></a>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#smallModalyes<?php echo $rowhis['contrac_id'] ?>"><i class="bi bi-check-circle" style="font-size:20px;"></i></a>
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#smallModalno<?php echo $rowhis['contrac_id'] ?>"><i class="bi bi-x-circle" style="font-size:20px;"></i></a>
                                                <a href="<?php echo 'printcontrac.php?contrac_id=' . $rowhis['contrac_id']; ?>" target="_blank" onclick="return confirm('พิมพ์สัญญาการเช่า');"><i class="bi bi-printer" style="font-size:20px;"></i></a>
                                            </td>
                                            <td><?= $rowhis['contrac_status'] ?></td>
                                            <td><?= $rowhis['user_name'] ?></td>
                                            <td><?= $rowhis['room_name'] ?></td>
                                            <td><?= $rowhis['contrac_datein'] . ' - ' . $rowhis['contrac_dateout'] ?></td>
                                            <td><?= $rowhis['contrac_note'] ?></td>
                                            <td><?= $rowhis['contrac_datenow'] ?></td>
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

            $query1 = "SELECT * FROM tb_contrac
                                    LEFT JOIN tb_user ON tb_contrac.user_id = tb_user.user_id
                                    LEFT JOIN tb_room ON tb_contrac.room_id = tb_room.room_id
                                    ORDER BY contrac_id DESC";
            $result1 = mysqli_query($conn, $query1);

            while ($rowhis1 = mysqli_fetch_assoc($result1)) {
                $i_num++;
            ?>
                <!-- Extra Large Modal Edit Tool-->
                <div class="modal fade" id="exLargeModaluser<?php echo $rowhis1['contrac_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel4">แก้ไขข้อมูลสัญญา</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form method="POST" action="script/contraccheck.php" enctype="multipart/form-data">
                                <div class="modal-body ui-front">
                                    <div class="row">
                                        <input type="hidden" name="action" value="updatecontrac">
                                        <input type="hidden" class="form-control" name="contrac_id" value="<?php echo htmlspecialchars($rowhis1['contrac_id']); ?>">

                                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">ลูกบ้าน</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <?php
                                                $sqluser = "SELECT user_id,user_idcard,user_name FROM tb_user";
                                                $resultuser = $conn->query($sqluser);
                                                if ($resultuser->num_rows > 0) {
                                                    $datauser = array();
                                                    while ($rowuser = $resultuser->fetch_assoc()) {
                                                        $datauser[] = $rowuser;
                                                    }
                                                } else {
                                                    echo "หาข้อมูลไม่พบ";
                                                }
                                                ?>
                                                <select class="form-select" name="user_idadd" id="user_idadd" required>
                                                    <option value="<?php echo $rowhis1['user_id'] ?>"><?php echo $rowhis1['user_idcard'] . ' | ' . $rowhis1['user_name'] ?></option>
                                                    <?php
                                                    foreach ($datauser as $rowuser) {
                                                        $showuser = $rowuser["user_idcard"] . ' | ' . $rowuser["user_name"];
                                                        echo '<option value="' . $rowuser["user_id"] . '">' . $showuser . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <script>
                                                    $(document).ready(function() {
                                                        $("#user_idadd").select2();
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">ห้องพัก</label>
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
                                                <select class="form-select" name="room_idadd" id="room_idadd" required>
                                                    <option value="<?php echo $rowhis1['room_id'] ?>"><?php echo $rowhis1['room_name'] . ' | ' . $rowhis1['room_price'] ?></option>
                                                    <?php
                                                    foreach ($dataroom as $rowroom) {
                                                        $showroom = $rowroom["room_name"] . ' | ' . $rowroom["room_price"];
                                                        echo '<option value="' . $rowroom["room_id"] . '">' . $showroom . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                                <script>
                                                    $(document).ready(function() {
                                                        $("#room_idadd").select2();
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">สัญญาเริ่มตั้งแต่วันที่</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control" id="contrac_datein" name="contrac_datein" value="<?php echo htmlspecialchars($rowhis1['contrac_datein']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">ถึง</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="date" class="form-control" id="contrac_dateout" name="contrac_dateout" value="<?php echo htmlspecialchars($rowhis1['contrac_dateout']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">หมายเหตุ</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" class="form-control" id="contrac_note" name="contrac_note" value="<?php echo htmlspecialchars($rowhis1['contrac_note']); ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
                                            <label for="nameExLarge" class="form-label">สถานะ</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <select class="form-select" id="contrac_status" name="contrac_status" required>
                                                    <option value="<?php echo htmlspecialchars($rowhis1['contrac_status']); ?>"><?php echo htmlspecialchars($rowhis1['contrac_status']); ?></option>
                                                    <option value="รอตรวจสอบ">รอตรวจสอบ</option>
                                                    <option value="อยู่ในสัญญา">อยู่ในสัญญา</option>
                                                    <option value="หมดอายุสัญญา">หมดอายุสัญญา</option>
                                                </select>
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
                <div class="modal fade" id="smallModaluser<?php echo $rowhis1['contrac_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel2">ลบข้อมูลสัญญา</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="formAccountSettings" method="POST" action="script/contraccheck.php">
                                <input type="hidden" name="action" value="delcontrac">
                                <div class="modal-body">
                                    <div class="row">
                                        <input type="hidden" class="form-control" name="contrac_id" value="<?php echo $rowhis1['contrac_id'] ?>">

                                        <div class="col mb-3">
                                            <p>
                                                <b>ชื่อลูกบ้าน : </b><?php echo $rowhis1['user_name'] ?>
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

                <!-- Small Modal yes Tool-->
                <div class="modal fade" id="smallModalyes<?php echo $rowhis1['contrac_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel2">ตรวจสอบข้อมูลสัญญาผ่าน</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="formAccountSettings" method="POST" action="script/contraccheck.php">
                                <input type="hidden" name="action" value="yescontrac">
                                <div class="modal-body">
                                    <div class="row">
                                        <input type="hidden" class="form-control" name="contrac_id" value="<?php echo $rowhis1['contrac_id'] ?>">

                                        <div class="col mb-3">
                                            <p>
                                                <b>ชื่อลูกบ้าน : </b><?php echo $rowhis1['user_name'] ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        ปิด
                                    </button>
                                    <button type="submit" class="btn btn-secondary">ตรวจสอบข้อมูลสัญญาผ่าน</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Small Modal yes Tool-->

                <!-- Small Modal yes Tool-->
                <div class="modal fade" id="smallModalno<?php echo $rowhis1['contrac_id'] ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel2">สัญญาหมดอายุ</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="formAccountSettings" method="POST" action="script/contraccheck.php">
                                <input type="hidden" name="action" value="nocontrac">
                                <div class="modal-body">
                                    <div class="row">
                                        <input type="hidden" class="form-control" name="contrac_id" value="<?php echo $rowhis1['contrac_id'] ?>">

                                        <div class="col mb-3">
                                            <p>
                                                <b>ชื่อลูกบ้าน : </b><?php echo $rowhis1['user_name'] ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                                        ปิด
                                    </button>
                                    <button type="submit" class="btn btn-secondary">หมดอายุสัญญา</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Small Modal yes Tool-->
            <?php } ?>

            <?php
            if (isset($_SESSION['ap_contrac'])) {
                if ($_SESSION['ap_contrac'] == "yes") {
            ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'เพิ่มข้อมูล',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 2000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
                <?php
                } elseif ($_SESSION['ap_contrac'] == "edit") {
                ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'แก้ไขข้อมูล',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 2000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
                <?php
                } elseif ($_SESSION['ap_contrac'] == "del") {
                ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'ลบข้อมูล',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 2000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
                <?php
                } elseif ($_SESSION['ap_contrac'] == "yescon") {
                ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'ตรวจสอบสัญญาผ่าน',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 2000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
                <?php
                } elseif ($_SESSION['ap_contrac'] == "nocon") {
                ?>
                    <script>
                        $(document).ready(function() {
                            Swal.fire({
                                title: 'หมดอายุสัญญา',
                                text: 'เรียบร้อย!',
                                icon: 'success',
                                timer: 2000,
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                confirmButtonText: 'ตกลง'
                            });
                        });
                    </script>
            <?php
                } elseif ($_SESSION['ap_contrac'] == "checkallcon") {
                    ?>
                        <script>
                            $(document).ready(function() {
                                Swal.fire({
                                    title: 'ตรวจสอบสัญญาหมดอายุทั้งหมดของลูกบ้านทั้งหมด',
                                    text: 'เรียบร้อย!',
                                    icon: 'success',
                                    timer: 2000,
                                    allowOutsideClick: false,
                                    showConfirmButton: false,
                                    confirmButtonText: 'ตกลง'
                                });
                            });
                        </script>
                <?php
                    }
                unset($_SESSION['ap_contrac']); // Corrected to use unset() for the session variable
            }
            ?>


            <?php
            include("footer.php");
            ?>