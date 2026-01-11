<?php
include 'utils.php';
$data = json_decode(file_get_contents('php://input'), true);
$a = $data['a'];
$b = $data['b'];
$result = multiplication($a, $b);
echo json_encode(["result" => $result]);

?>