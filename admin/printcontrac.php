<?php
include('connect.php');
if (isset($_GET['contrac_id'])) {
    $contrac_url = $_GET['contrac_id'];
} else {
    //redirect('user/user_home','refresh');
}

$query1 = "SELECT * FROM tb_contrac
           LEFT JOIN tb_user ON tb_contrac.user_id = tb_user.user_id
           LEFT JOIN tb_room ON tb_contrac.room_id = tb_room.room_id
           WHERE tb_contrac.contrac_id = $contrac_url
           ORDER BY contrac_id DESC";
$result1 = mysqli_query($conn, $query1);

if ($result1) {
    while ($row = mysqli_fetch_assoc($result1)) {
?>
        <table>
            <tr>
                <th colspan="2">ข้อมูลสัญญาเช่า</th>
            </tr>
            <tr>
                <td colspan="2">
                    &nbsp;&nbsp;&nbsp;&nbsp;ข้อมูลสัญญาเช่าของ <b><u><?php echo $row['user_name'] ?></u></b>
                    &nbsp;&nbsp;ห้องพัก <b><u><?php echo $row['room_name'] ?></u></b>
                    &nbsp;&nbsp;ราคาห้องพักต่อ 1 เดือน <b><u><?php echo number_format($row['room_price']) ?></u></b> บาท
                    &nbsp;&nbsp;ค่าไฟต่อ 1 หน่วย <b><u><?php echo number_format($row['room_elec']) ?></u></b> บาท
                    &nbsp;&nbsp;ค่าน้ำต่อ 1 หน่วย <b><u><?php echo number_format($row['room_water']) ?></u></b> บาท
                    <br>
                    สัญญาเริ่มตั้งแต่วันที่ <b><u><?php echo $row['contrac_datein'] ?></u></b> ถึง <b><u><?php echo $row['contrac_dateout'] ?></u></b>
                    &nbsp;&nbsp;หมายเหตุ <b><u><?php echo $row['contrac_note'] ?></u></b>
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