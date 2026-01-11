<?php
include("utils.php");
    $data = json_decode(file_get_contents("php://input"),true);
    $a = $data["a"];
    $b = $data["b"];

    echo subtraction($a,$b );
?>