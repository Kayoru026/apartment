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
                            <h6>แจ้งปัญหาหอพัก/ของชำรุด</h6>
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
                                        <th>ลูกบ้าน</th>
                                        <th>ห้องพัก</th>
                                        <th>รายละเอียด</th>
                                        <th>วันที่เพิ่มในระบบ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i_num = 0;

                                    $query = "SELECT * FROM tb_complaint
                                    LEFT JOIN tb_user ON tb_complaint.user_id = tb_user.user_id
                                    LEFT JOIN tb_room ON tb_complaint.room_id = tb_room.room_id
                                    ORDER BY complaint_id DESC";

                                    $result = mysqli_query($conn, $query);
                                    while ($rowhis = mysqli_fetch_assoc($result)) {
                                        $i_num++;
                                    ?>

                                        <tr>
                                            <td>
                                                <?php echo $i_num ?>
                                            </td>
                                            <td><?= $rowhis['user_name'] ?></td>
                                            <td><?= $rowhis['room_name'] ?></td>
                                            <td><?= $rowhis['complaint_note'] ?></td>
                                            <td><?= $rowhis['complaint_datenow'] ?></td>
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
            include("footer.php");
            ?>