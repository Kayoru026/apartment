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
$datein = $_SESSION['datein'];
$dateout = $_SESSION['dateout'];
?>
<!-- conn database -->

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="row">
                        <div class="col-lg-12 col-12">
                            <h6>สรุปการชำระเงินของลูกบ้าน</h6>
                        </div>
                    </div>

                    <?php
                    if ($datein == '') {
                        $query = "SELECT * FROM tb_slip
                    LEFT JOIN tb_user ON tb_slip.user_id = tb_user.user_id
                    LEFT JOIN tb_room ON tb_slip.room_id = tb_room.room_id
                    WHERE tb_slip.slip_status = 'ชำระเรียบร้อย'
                    ORDER BY slip_id DESC";
                    } else {
                        $query = "SELECT * FROM tb_slip
                    LEFT JOIN tb_user ON tb_slip.user_id = tb_user.user_id
                    LEFT JOIN tb_room ON tb_slip.room_id = tb_room.room_id
                    WHERE tb_slip.slip_status = 'ชำระเรียบร้อย'
                    AND DATE(tb_slip.slip_datenow) BETWEEN '$datein' AND '$dateout'
                    ORDER BY slip_id DESC";
                    }

                    $result = mysqli_query($conn, $query);

                    $total_sum = 0; // ตัวแปรเก็บยอดรวมทั้งหมด

                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // คำนวณค่าน้ำและค่าไฟ
                            $water = $row['slip_water'] * $row['room_water'];
                            $elec = $row['slip_elec'] * $row['room_elec'];

                            // คำนวณราคาทั้งหมดสำหรับแถวนี้
                            $total = $row['room_price'] + $row['slip_center'] + $water + $elec;

                            // สะสมยอดรวมของแต่ละแถว
                            $total_sum += $total;
                        }

                        // แสดงยอดรวมทั้งหมดหลังจากลูป
                        //echo "ยอดรวมทั้งหมด: " . $total_sum . " บาท";
                    } else {
                        //echo "ไม่มีข้อมูล: " . mysqli_error($conn);
                    }
                    ?>
                    <form method="POST" action="script/money.php" enctype="multipart/form-data">
                        <div class="row justify-content-center">
                            <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                <label for="nameExLarge" class="form-label">ตั้งแต่วันที่ (วันที่บันทึกค่าใช้จ่าย)</label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control" id="datein" name="datein" required>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-3 col-md-12 col-sm-12">
                                <label for="nameExLarge" class="form-label">ถึง (วันที่บันทึกค่าใช้จ่าย)</label>
                                <div class="input-group input-group-outline mb-3">
                                    <input type="date" class="form-control" id="dateout" name="dateout" required>
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-center">
                            <div class="col-xl-2 col-lg-2 col-md-12 col-sm-12">
                                <button type="submit" class="btn btn-orange">ค้นหา</button>
                            </div>
                            <?php
                            if ($datein == '') { ?>
                                <center>
                                    <h6>ข้อมูลทั้งหมด ยอดรวม = <?php echo number_format($total_sum) ?> บาท</h6>
                                </center>
                            <?php } else { ?>
                                <center>
                                    <h6>ข้อมูลตั้งแต่วันที่ <?php echo $datein . ' ถึง ' . $dateout . ' = ' . number_format($total_sum) ?> บาท</h6>
                                </center>
                            <?php }
                            ?>

                        </div>
                    </form>
                </div>
                <div class="container-fluid">
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive">
                            <table id="example1" class="table table-striped dt-responsive nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ที่</th>
                                        <th>สถานะ</th>
                                        <th>ยอดชำระ</th>
                                        <th>ลูกบ้าน</th>
                                        <th>ห้องพัก</th>
                                        <th>ค่าเช่าวันที่</th>
                                        <th>ค่าห้อง</th>
                                        <th>ค่าดูแลส่วนกลาง</th>
                                        <th>หน่วยค่าน้ำ</th>
                                        <th>หน่วยค่าไฟ</th>
                                        <th>หมายเหตุ</th>
                                        <th>วันที่เพิ่มในระบบ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i_num = 0;
                                    //$iduser = $_SESSION['userid'];
                                    if ($datein == '') {
                                        $query = "SELECT * FROM tb_slip
                                    LEFT JOIN tb_user ON tb_slip.user_id = tb_user.user_id
                                    LEFT JOIN tb_room ON tb_slip.room_id = tb_room.room_id
                                    WHERE tb_slip.slip_status = 'ชำระเรียบร้อย'
                                    ORDER BY slip_id DESC";
                                    } else {
                                        $query = "SELECT * FROM tb_slip
                                    LEFT JOIN tb_user ON tb_slip.user_id = tb_user.user_id
                                    LEFT JOIN tb_room ON tb_slip.room_id = tb_room.room_id
                                    WHERE tb_slip.slip_status = 'ชำระเรียบร้อย'
                                    AND DATE(tb_slip.slip_datenow) BETWEEN '$datein' AND '$dateout'
                                    ORDER BY slip_id DESC";
                                    }



                                    $result = mysqli_query($conn, $query);
                                    while ($rowhis = mysqli_fetch_assoc($result)) {
                                        $i_num++;
                                        $water = $rowhis['slip_water'] * $rowhis['room_water'];
                                        $elec = $rowhis['slip_elec'] * $rowhis['room_elec'];
                                        $total = $rowhis['room_price'] + $rowhis['slip_center'] + $water + $elec;
                                    ?>

                                        <tr>
                                            <td>
                                                <?php echo $i_num ?>
                                            </td>
                                            <td><?= $rowhis['slip_status'] ?></td>
                                            <td><?= number_format($total) ?></td>
                                            <td><?= $rowhis['user_name'] ?></td>
                                            <td><?= $rowhis['room_name'] ?></td>
                                            <td><?= $rowhis['slip_datein'] . ' - ' . $rowhis['slip_dateout'] ?></td>
                                            <td><?= number_format($rowhis['room_price']) ?></td>
                                            <td><?= number_format($rowhis['slip_center']) ?></td>
                                            <td><?= $rowhis['slip_water'] . '*' . $rowhis['room_water'] . ' = ' . number_format($water) ?></td>
                                            <td><?= $rowhis['slip_elec'] . '*' . $rowhis['room_elec'] . ' = ' . number_format($elec) ?></td>
                                            <td><?= $rowhis['slip_note'] ?></td>
                                            <td><?= $rowhis['slip_datenow'] ?></td>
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
            unset($_SESSION['datein']);
            unset($_SESSION['dateout']);

            include("footer.php");
            ?>