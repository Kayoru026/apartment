<?php
include("header.php");

?>

<section id="about-us">
    <div class="container">
        <div class="row py-lg-5 justify-content-center">
            <h2 class="text-capitalize text-center m-0 py-lg-5">ข้อมูลสัญญาเช่า</h2>
            <?php
            $emp1 = "SELECT * FROM tb_contrac
                                    LEFT JOIN tb_user ON tb_contrac.user_id = tb_user.user_id
                                    LEFT JOIN tb_room ON tb_contrac.room_id = tb_room.room_id
                                    WHERE tb_contrac.user_id = '$user_id'
                                    ORDER BY contrac_id DESC";
            $emp1Result = mysqli_query($conn, $emp1);
            $i_num = 0;
            ?>
            <?php foreach ($emp1Result as $row1) {
                $i_num++;
            ?>

                <div class="text-center col-lg-4">
                    <h4 class="fw-normal mt-5 ">
                        <?php echo $row1['contrac_status'] . ' (' . $i_num . ')'; ?>
                        <a href="<?php echo 'printcontrac.php?contrac_id=' . $row1['contrac_id']; ?>" target="_blank" onclick="return confirm('พิมพ์สัญญาการเช่า');"><i class="bi bi-printer" style="font-size:20px;"></i></a>
                    </h4>
                    <p>ลูกบ้าน : <b><?php echo $row1['user_name']; ?></b>
                        <br>
                        ห้องพัก : <b><?php echo $row1['room_name']; ?></b>
                        <br>
                        วันที่สัญญามีผล : <b><?php echo $row1['contrac_datein'] . ' - ' . $row1['contrac_dateout']; ?></b>
                        <br>
                        หมายเหตุ : <b><?php echo $row1['contrac_note']; ?></b>
                        <br>
                        วันที่เพิ่มในระบบ : <b><?php echo $row1['contrac_datenow']; ?></b>
                    </p>
                </div>
            <?php } ?>

        </div>
    </div>
</section>



<?php

if ($_SESSION['login_user'] == "error") {
?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'Username กับ Password',
                text: 'ไม่ถูกต้อง!',
                icon: 'error',
                timer: 2000,
                allowOutsideClick: false,
                showConfirmButton: false,
                confirmButtonText: 'ตกลง'
            });
        })
    </script>
<?php
}

if ($_SESSION['login_user'] == "logout") {
?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'ออกจากระบบ',
                text: 'เรียบร้อย!',
                icon: 'success',
                timer: 2000,
                allowOutsideClick: false,
                showConfirmButton: false,
                confirmButtonText: 'ตกลง'
            });
        })
    </script>
<?php
}

if ($_SESSION['login_user'] == "regis") {
?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'สมัคร',
                text: 'เรียบร้อย!',
                icon: 'success',
                timer: 2000,
                allowOutsideClick: false,
                showConfirmButton: false,
                confirmButtonText: 'ตกลง'
            });
        })
    </script>
<?php
}

if ($_SESSION['login_user'] == "edit") {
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
        })
    </script>
<?php
}

unset($_SESSION['login_user']);
?>


<?php
include("footer.php");
?>