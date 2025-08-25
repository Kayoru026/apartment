<?php
include('connect.php');
if (isset($_GET['slip_id'])) {
    $slip_url = $_GET['slip_id'];
} else {
    //redirect('user/user_home','refresh');
}

$query1 = "SELECT * FROM tb_slip
           LEFT JOIN tb_user ON tb_slip.user_id = tb_user.user_id
           LEFT JOIN tb_room ON tb_slip.room_id = tb_room.room_id
           WHERE tb_slip.slip_id = $slip_url
           ORDER BY slip_id DESC";
$result1 = mysqli_query($conn, $query1);

if ($result1) {
    while ($row = mysqli_fetch_assoc($result1)) {
        $water = $row['slip_water'] * $row['room_water'];
        $elec = $row['slip_elec'] * $row['room_elec'];
        $total = $row['room_price'] + $row['slip_center'] + $water + $elec;
?>
        <table>
            <tr>
                <th colspan="2">ใบเสร็จ</th>
            </tr>
            <tr>
                <td colspan="2">
                    &nbsp;&nbsp;&nbsp;&nbsp;ใบเสร็จของ <b><u><?php echo $row['user_name'] ?></u></b>
                    &nbsp;&nbsp;ห้องพัก <b><u><?php echo $row['room_name'] ?></u></b>
                    &nbsp;&nbsp;ยอดชำระ <b><u><?php echo number_format($total) ?></u></b>
                    <br>
                    &nbsp;&nbsp;ราคาห้องพักต่อ 1 เดือน <b><u><?php echo number_format($row['room_price']) ?></u></b> บาท
                    &nbsp;&nbsp;ค่าดูแลส่วนกลาง <b><u><?php echo number_format($row['slip_center']) ?></u></b> บาท
                    <br>
                    &nbsp;&nbsp;ค่าไฟ <b><u><?php echo $row['slip_elec'] . '*' . $row['room_elec'] . ' = ' . number_format($elec) ?></u></b> บาท
                    &nbsp;&nbsp;ค่าน้ำ <b><u><?php echo $row['slip_water'] . '*' . $row['room_water'] . ' = ' . number_format($water) ?></u></b> บาท
                    <br>
                    ค่าเช่าวันที่ <b><u><?php echo $row['slip_datein'] ?></u></b> ถึง <b><u><?php echo $row['slip_dateout'] ?></u></b>
                    &nbsp;&nbsp;หมายเหตุ <b><u><?php echo $row['slip_note'] ?></u></b>
                    <br>
                    <font color = "red">ชำระเรียบร้อยแล้ว</font>
                </td>
            </tr>
            <tr style="text-align: center;">
                <td>
                    <br><br><br><br><br>(<?php echo $row['user_name'] ?>)
                </td>
                <td>
                    <br><br><br><br><br>เจ้าของหอพัก
                </td>
            </tr>
        </table>

<?php }
} else {
    echo "ไม่มีข้อมูล" . mysqli_error($conn);
}
?>

<!-- JavaScript to automatically trigger the print dialog -->
<script type="text/javascript">
    window.onload = function() {
        window.print();
    };
</script>