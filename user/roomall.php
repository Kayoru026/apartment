<?php
include("header.php");
$user_id = $_SESSION['user_id'];
?>


<section id="residence">
    <div class="container  my-5 py-5">
        <h2 class="text-capitalize m-0 py-lg-5">หอพักทั้งหมด</h2>
        <div class="row">
            <?php
            $emp1 = "SELECT * FROM tb_room ORDER BY room_id DESC LIMIT 8";
            $emp1Result = mysqli_query($conn, $emp1);
            ?>
            <?php foreach ($emp1Result as $row1) { ?>
                <div class="col-4 col-md-6 col-lg-4 col-xl-4">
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
                </div>
            <?php } ?>
        </div>
    </div>
    </div>
</section>

<?php
include("footer.php");
?>