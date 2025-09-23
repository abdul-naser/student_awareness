<?php
include 'conn.php';

$data = json_decode(file_get_contents("php://input"), true);
if(isset($data['ids']) && is_array($data['ids'])){
    $ids = implode(",", array_map("intval", $data['ids']));
    $sql = "DELETE FROM awareness_programme WHERE no IN ($ids)";
    if($mysqli->query($sql)){
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => $mysqli->error]);
    }
}
?>
