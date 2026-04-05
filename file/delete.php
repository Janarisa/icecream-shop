<?php

if (isset($_GET['flavorID'])) {
    require '../connect.php';

    $query = "DELETE FROM icecream WHERE flavorID = :flavorID";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':flavorID', $_GET['flavorID']);

    if ($stmt->execute()) {
        $mess = "list Deleted!!!";
        // header('location:index.php');
    } else {
        $mess = "Failed Delete!!!";
    }

    echo $mess;
    $conn = null;

}



?>