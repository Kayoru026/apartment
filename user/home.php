<?php
include("header.php");

?>

<!-- Help start  -->
<section id="home" class="py-5"
    style="background: linear-gradient(270deg, #1A242F 0.01%, rgba(26, 36, 47, 0.00) 100%);">
    <div class="container-lg my-5">

        <div class="row d-flex justify-content-between align-items-center">

            <div class="col-md-6">
                <div class="image-holder d-flex">
                    <img src="temuser/images/group.png" class="img-fluid" alt="Bootstrap Themes" loading="lazy">
                </div>
            </div>

            <div class="col-md-6">
                <div class="text-content ps-md-5 mt-4 mt-md-0">
                    <h2 class="text-capitalize">ยินดีต้อนรับเข้าสู่หอพัก</h2>
                    <p>ให้เช่า หอพัก ห้องพัก ห้องเช่า อพาร์ทเม้นท์รายเดือน สำหรับผู้ที่มองหาห้องพักรายเดือนใกล้ที่ทำงาน เดินทางสะดวก ใกล้แนวรถไฟฟ้า แทนการซื้อที่อยู่อาศัยของตัวเอง</p>
                </div>
            </div>


        </div>
    </div>
</section>

<!-- Residence start  -->
<section id="residence">
    <div class="container  my-5 py-5">
        <h2 class="text-capitalize m-0 py-lg-5">หอพักของเรา</h2>

        <div class="swiper-button-next residence-swiper-next  residence-arrow"></div>
        <div class="swiper-button-prev residence-swiper-prev residence-arrow"></div>

        <div class="swiper residence-swiper">
            <div class="swiper-wrapper">

                <?php
                $emp1 = "SELECT * FROM tb_room ORDER BY room_id DESC LIMIT 8";
                $emp1Result = mysqli_query($conn, $emp1);
                ?>
                <?php foreach ($emp1Result as $row1) { ?>
                    <div class="swiper-slide">
                        <div class="card" style="text-align: center;">
                            <img src="<?php echo '../file_upload/' . $row1['room_pic']; ?>" class="card-img-top" alt="image"></a>
                            <div class="card-body p-0">
                                <a href="index.html">
                                    <h5 class="card-title pt-4 "><?php echo $row1['room_name']; ?></h5>
                                </a>
                                <p class="card-text"><?php echo $row1['room_detail']; ?></p>
                                <div class="text-center">
                                    <div class="card-text">
                                        <h6>ค่าห้อง : <?php echo number_format($row1['room_price']) . ' บาท'; ?></h6>
                                        <h6>ค่าน้ำต่อหน่วย : <?php echo number_format($row1['room_water']) . ' บาท'; ?></h6>
                                        <h6>ค่าไฟต่อหน่วย : <?php echo number_format($row1['room_elec']) . ' บาท'; ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>


            </div>





        </div>

        <div class="residence-btn">
            <a href="roomall.php" class="btn btn-primary btn-lg my-5">ดูหอพักทั้งหมด</a>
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

if ($_SESSION['login_user'] == "complaint") {
?>
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'แจ้งปัญหาหอพัก/ของชำรุด',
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