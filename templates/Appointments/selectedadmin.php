<?php
//$mysqli = new mysqli("servername", "username", "password", "dbname");
//if($mysqli->connect_error) {
//    exit('Could not connect');
//}
//
//$sql = "SELECT start_time, end_time FROM avaiabilities WHERE admin_id = ?";
//
//$stmt = $mysqli->prepare($sql);
//$stmt->bind_param("s", $_GET['q']);
//$stmt->execute();
//$stmt->store_result();
//$stmt->bind_result($cid, $cname, $name, $adr, $city, $pcode, $country);
//$stmt->fetch();
//$stmt->close();

require 'src/Model/Table/AvailabilitiesTable.php';

$adminSelected = $_POST['admin-id']; //html form id

$availableDates = findAdminAvailabilities($adminSelected);

echo json_encode($availableDates);
