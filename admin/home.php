<?php
include("header.php");

include('connect.php');

$query = "SELECT * FROM tb_slip
LEFT JOIN tb_user ON tb_slip.user_id = tb_user.user_id
LEFT JOIN tb_room ON tb_slip.room_id = tb_room.room_id
WHERE tb_slip.slip_status = 'ชำระเรียบร้อย'
ORDER BY slip_id DESC";
$result = mysqli_query($conn, $query);
$total_sum = 0; // ตัวแปรเก็บยอดรวมทั้งหมด
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // คำนวณค่าน้ำและค่าไฟ
        $water = $row['slip_water'] * $row['room_water'];
        $elec = $row['slip_elec'] * $row['room_elec'];
        $total = $row['room_price'] + $row['slip_center'] + $water + $elec;
        $total_sum += $total;
    }
} else {
    //echo "ไม่มีข้อมูล: " . mysqli_error($conn);
}

$sqlslipwait = "SELECT * FROM tb_slip WHERE slip_status = 'รอแอดมินตรวจสอบ'";
if ($resultslipwait = mysqli_query($conn, $sqlslipwait)) {
    $rowslipwait = mysqli_num_rows($resultslipwait);
} else {
    $rowslipwait = 0;
}

$sqlslipno = "SELECT * FROM tb_slip WHERE slip_status = 'ค้างชำระ'";
if ($resultslipno = mysqli_query($conn, $sqlslipno)) {
    $rowslipno = mysqli_num_rows($resultslipno);
} else {
    $rowslipno = 0;
}

$sqlslipyes = "SELECT * FROM tb_slip WHERE slip_status = 'ชำระเรียบร้อย'";
if ($resultslipyes = mysqli_query($conn, $sqlslipyes)) {
    $rowslipyes = mysqli_num_rows($resultslipyes);
} else {
    $rowslipyes = 0;
}



$sqlcontrac = "SELECT * FROM tb_contrac";
if ($resultcontrac = mysqli_query($conn, $sqlcontrac)) {
    $rowcontrac = mysqli_num_rows($resultcontrac);
} else {
    $rowcontrac = 0;
}

$sqlcontracwait = "SELECT * FROM tb_contrac WHERE contrac_status = 'รอตรวจสอบ'";
if ($resultcontracwait = mysqli_query($conn, $sqlcontracwait)) {
    $rowcontracwait = mysqli_num_rows($resultcontracwait);
} else {
    $rowcontracwait = 0;
}

$sqlcontracyes = "SELECT * FROM tb_contrac WHERE contrac_status = 'อยู่ในสัญญา'";
if ($resultcontracyes = mysqli_query($conn, $sqlcontracyes)) {
    $rowcontracyes = mysqli_num_rows($resultcontracyes);
} else {
    $rowcontracyes = 0;
}

$sqlcontracno = "SELECT * FROM tb_contrac WHERE contrac_status = 'หมดอายุสัญญา'";
if ($resultcontracno = mysqli_query($conn, $sqlcontracno)) {
    $rowcontracno = mysqli_num_rows($resultcontracno);
} else {
    $rowcontracno = 0;
}




$sqladmin = "SELECT * FROM tb_admin";
if ($resultadmin = mysqli_query($conn, $sqladmin)) {
    $rowadmin = mysqli_num_rows($resultadmin);
} else {
    $rowadmin = 0;
}

$sqluser = "SELECT * FROM tb_user";
if ($resultuser = mysqli_query($conn, $sqluser)) {
    $rowuser = mysqli_num_rows($resultuser);
} else {
    $rowuser = 0;
}

$sqlroom = "SELECT * FROM tb_room";
if ($resultroom = mysqli_query($conn, $sqlroom)) {
    $rowroom = mysqli_num_rows($resultroom);
} else {
    $rowroom = 0;
}

$sqlcomplaint = "SELECT * FROM tb_complaint";
if ($resultcomplaint = mysqli_query($conn, $sqlcomplaint)) {
    $rowcomplaint = mysqli_num_rows($resultcomplaint);
} else {
    $rowcomplaint = 0;
}

?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-xl-6 col-sm-12 mb-xl-0 mb-4">
            <div class="card mb-4">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">ไดรับการจ่ายเงินลูกบ้านทั้งหมด</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <?php echo number_format($total_sum); ?>
                                    <span class="text-primary text-sm font-weight-bolder">บาท</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-secondary shadow text-center border-radius-md">
                                <i class="bi bi-currency-bitcoin"></i>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-4">
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-secondary text-sm font-weight-bolder">รอแอดมินตรวจสอบ</span><br>
                                <?php echo $rowslipwait; ?>
                            </h5>
                        </div>
                        <div class="col-4">
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-secondary text-sm font-weight-bolder">ค้างชำระ</span><br>
                                <?php echo $rowslipno; ?>
                            </h5>
                        </div>
                        <div class="col-4">
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-secondary text-sm font-weight-bolder">ชำระเรียบร้อย</span><br>
                                <?php echo $rowslipyes; ?>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-sm-12 mb-xl-0 mb-4">
            <div class="card mb-4">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">ข้อมูลสัญญาเช่าทั้งหมด</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <?php echo $rowcontrac; ?>
                                    <span class="text-primary text-sm font-weight-bolder">รายการ</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-secondary shadow text-center border-radius-md">
                                <i class="bi bi-link-45deg"></i>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-4">
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-secondary text-sm font-weight-bolder">รอตรวจสอบ</span><br>
                                <?php echo $rowcontracwait; ?>
                            </h5>
                        </div>
                        <div class="col-4">
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-secondary text-sm font-weight-bolder">อยู่ในสัญญา</span><br>
                                <?php echo $rowcontracyes; ?>
                            </h5>
                        </div>
                        <div class="col-4">
                            <h5 class="font-weight-bolder mb-0">
                                <span class="text-secondary text-sm font-weight-bolder">หมดอายุสัญญา</span><br>
                                <?php echo $rowcontracno; ?>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card mb-4">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">ข้อมูล admin ทั้งหมด</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <?php echo $rowadmin; ?>
                                    <span class="text-primary text-sm font-weight-bolder">คน</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-secondary shadow text-center border-radius-md">
                                <i class="bi bi-person-workspace"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card mb-4">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">ข้อมูลลูกบ้าน ทั้งหมด</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <?php echo $rowuser; ?>
                                    <span class="text-primary text-sm font-weight-bolder">คน</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-secondary shadow text-center border-radius-md">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card mb-4">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">ข้อมูลห้องพัก ทั้งหมด</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <?php echo $rowroom; ?>
                                    <span class="text-primary text-sm font-weight-bolder">ห้อง</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-secondary shadow text-center border-radius-md">
                                <i class="bi bi-hospital"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card mb-4">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">ปัญหาห้องพัก/ของชำรุด</p>
                                <h5 class="font-weight-bolder mb-0">
                                    <?php echo $rowcomplaint; ?>
                                    <span class="text-primary text-sm font-weight-bolder">รายการ</span>
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-secondary shadow text-center border-radius-md">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

</div>

<?php
include("footer.php");
?>