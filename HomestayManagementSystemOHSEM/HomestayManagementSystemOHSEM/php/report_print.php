<?php
include('conn.php');
?>

<html>
<link rel="stylesheet" href="../css/list.css">
<body>
<table>
<tr>
    <th>Bil</th>
    <th>Homestay</th>
    <th>Entry Date</th>
    <th>Exit Date</th>
    <th>Number of Days</th>
    <th>Name</th>
    <th>IC No.</th>
    <th>Price</th>
    <th>Total</th>
</tr>

<?php
$choice = $_POST["choice"];
$houseID = $_POST["houseID"];
$month = $_POST["month"];
$year = 2024; // report current year
$list = array("DUMMY", "JAN", "FEB", "MAC", "APR", "MAY", "JUN", "JUL", "AUG", "SEP", "OCT", "NOV", "DEC");
$monthname = $list[$month];

$sql = "SELECT * FROM booking 
        JOIN homestay ON booking.houseID = homestay.houseID 
        JOIN client ON booking.ic = client.ic";

switch ($choice) {
    case 1: 
        $condition = "";
        $title = "OVERALL REPORT"; 
        break;
    case 2: 
        $condition = "WHERE booking.houseID = '$houseID'";
        $title = "REPORT ACCORDING TO HOMESTAY"; 
        break;
    case 3: 
        $condition = "WHERE MONTH(check_in) = $month";
        $title = "REPORT FOR THE MONTH OF $monthname"; 
        break;
    case 4: 
        $condition = "WHERE booking.houseID = '$houseID' AND MONTH(check_in) = $month";
        $title = "REPORT FOR THE MONTH OF $monthname AND ACCORDING TO HOMESTAY"; 
        break;
}

$bil = 1;
$total_overall = 0;
$sql = $sql . " " . $condition;
$data = mysqli_query($connection, $sql);

while ($booking = mysqli_fetch_array($data)) {
    $check_in = date_create($booking['check_in']);
    $check_out = date_create($booking['check_out']);
    $different = date_diff($check_in, $check_out);
    $dayNum = $different->format("%a"); // calculate number of days
?>
<tr>
    <td><?php echo $bil; ?></td>
    <td><?php echo $booking['houseName']; ?></td>z
    <td><?php echo date("d/m/y", strtotime($booking['check_in'])); ?></td>
    <td><?php echo date("d/m/y", strtotime($booking['check_out'])); ?></td>
    <td><?php echo $dayNum; ?></td>
    <td><?php echo $booking['clientName']; ?></td>
    <td><?php echo $booking['ic']; ?></td>
    <td> RM <?php echo number_format($booking['price'], 2); ?></td>
    <td> RM <?php $total_payment = $booking['price'] * $dayNum;
                 echo number_format($total_payment, 2);
                 $total_overall += $total_payment;
                 $bil++;
} // while
?>
</td>
</tr>

<tr>
    <td colspan="8" align="right">TOTAL OVERALL</td>
    <td> RM <?php echo number_format($total_overall, 2); ?></td>
</tr>

<caption><?php echo $title; ?></caption>
</table>
<button class="print" onclick="window.print()">Print</button>
</body>
</html>
