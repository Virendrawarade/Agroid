<?php
if (isset($_GET['district']) && isset($_GET['crop']) && isset($_GET['area']) && isset($_GET['soil'])) {
    $district = $_GET['district'];
    $crop = $_GET['crop'];
    $area = intval($_GET['area']);
    $soil = $_GET['soil'];

    $command = escapeshellcmd("python predict.py \"$district\" \"$crop\" \"$area\" \"$soil\"");
    $output = shell_exec($command);

    header('Content-Type: application/json');
    echo $output;
} else {
    echo json_encode(["error" => "Invalid input"]);
}
?>
