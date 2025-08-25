<?php
include("header.php");

?>

<section id="about-us">
    <div class="container">
        <div class="row py-lg-5 justify-content-center">
            <h2 class="text-capitalize text-center m-0 py-lg-5">ข้อมูลค่าห้อง</h2>
            <h6 class="text-capitalize text-center">ชำระโดยโอนเข้าบัญชี XXX XXXX XXX | นายXXX XXXX</h6>
            <?php
            $emp1 = "SELECT * FROM tb_slip
                                    LEFT JOIN tb_user ON tb_slip.user_id = tb_user.user_id
                                    LEFT JOIN tb_room ON tb_slip.room_id = tb_room.room_id
                                    WHERE tb_slip.user_id = '$user_id'
                                    ORDER BY slip_id DESC";
            $emp1Result = mysqli_query($conn, $emp1);
            $i_num = 0;
            ?>
            <?php foreach ($emp1Result as $row1) {
                $i_num++;
                $water = $row1['slip_water'] * $row1['room_water'];
                $elec = $row1['slip_elec'] * $row1['room_elec'];
                $total = $row1['room_price'] + $row1['slip_center'] + $water + $elec;
            ?>

                <div class="text-center col-lg-4">
                    <h4 class="fw-normal mt-5 ">
                        <?php echo $row1['slip_status'] . ' (' . $i_num . ')'; ?>
                        <a href="<?php echo 'printslip.php?slip_id=' . $row1['slip_id']; ?>" target="_blank" onclick="return confirm('พิมพ์ใบแจ้งหนี้');"><i class="bi bi-printer" style="font-size:20px;"></i></a>
                        <?php
                        if ($row1['slip_pic'] != '') {
                        ?>
                            <a href="<?php echo '../file_upload/' . $row1['slip_pic']; ?>" onclick="return confirm('ดูหลักฐานการชำระเงิน');" target="_blank"><i class="bi bi-coin" style="font-size:20px;"></i></a>
                        <?php
                        }
                        ?>
                        <?php
                        if ($row1['slip_status'] == 'ชำระเรียบร้อย') {
                        ?>
                            <a href="<?php echo 'printslipfinal.php?slip_id=' . $row1['slip_id']; ?>" target="_blank" onclick="return confirm('พิมพ์ใบเสร็จ');"><i class="bi bi-receipt" style="font-size:20px;"></i></a>
                        <?php
                        }
                        ?>
                        <br>
                        ยอดชำระ : <?php echo number_format($total); ?> บาท
                    </h4>
                    <p>ลูกบ้าน : <b><?php echo $row1['user_name']; ?></b>
                        <br>
                        ห้องพัก : <b><?php echo $row1['room_name']; ?></b>
                        <br>
                        ค่าเช่าวันที่ : <b><?php echo $row1['slip_datein'] . ' - ' . $row1['slip_dateout']; ?></b>
                        <br>
                        ค่าห้อง : <b><?php echo number_format($row1['room_price']); ?></b>
                        <br>
                        ค่าดูแลส่วนกลาง : <b><?php echo number_format($row1['slip_center']); ?></b>
                        <br>
                        ค่าน้ำ : <b><?php echo $row1['slip_water'] . '*' . $row1['room_water'] . ' = ' . number_format($water); ?></b>
                        <br>
                        ค่าไฟ : <b><?php echo $row1['slip_elec'] . '*' . $row1['room_elec'] . ' = ' . number_format($elec); ?></b>
                        <br>
                        หมายเหตุ : <b><?php echo $row1['slip_note']; ?></b>
                        <br>
                        วันที่เพิ่มในระบบ : <b><?php echo $row1['slip_datenow']; ?></b>
                    </p>
                    <?php
                    if ($row1['slip_status'] == 'ค้างชำระ') {
                    ?>
                        <form method="POST" action="script/slipcheck.php" enctype="multipart/form-data">
                            <div class="row justify-content-center">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-12">
                                    <div class="form-item">

                                        <input type="hidden" name="action" value="updateslip">
                                        <input type="hidden" class="form-control" name="slip_id" value="<?php echo htmlspecialchars($row1['slip_id']); ?>">

                                        <label class="form-label my-3">แนบหลักฐานการชำระเงิน<sup>*</sup></label>
                                        <input type="file" class="form-control" name="slip_pic" accept="image/*" required>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="row justify-content-center">
                                <button type="submit" class="btn btn-primary btn-lg py-3 px-4 w-75">แจ้งชำระเงิน</button>
                            </div>
                        </form>
                    <?php
                    }
                    ?>
                </div>
            <?php } ?>

        </div>
    </div>
</section>



<?php

if ($_SESSION['slip'] == "yes") {
?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'แจ้งชำระเงิน',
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


unset($_SESSION['slip']);
?>


<?php
include("footer.php");
?>