<?php

if (isset($_POST['flavorID'])) {
    require '../connect.php';

    $flavorID = $_POST['flavorID'];
    $flavorName = $_POST['flavorName'];
    $flavorDes = $_POST['flavorDes'];
    $flavorPrice = $_POST['flavorPrice'];
    
    echo 'flavorID = ' . $flavorID;
    echo 'flavorName = ' . $flavorName;
    echo 'flavorDes = ' . $flavorDes;
    echo 'flavorPrice = ' . $flavorPrice; 
    
    
    $stmt = $conn->prepare(
        'UPDATE  icecream SET flavorName = :flavorName, flavorDes = :flavorDes, flavorPrice = :flavorPrice WHERE flavorID=:flavorID'
    );
    $stmt->bindparam(':flavorName',$_POST['flavorName']);
    $stmt->bindparam(':flavorDes',$_POST['flavorDes']);
    $stmt->bindparam(':flavorPrice',$_POST['flavorPrice']);
    $stmt->bindparam(':flavorID', $_POST['flavorID']);
    $stmt->execute();
     
    echo '
    <script src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">';

    if ($stmt->rowCount() >= 0) {
        echo '
        <script type="text/javascript">
        
        $(document).ready(function(){
        
            swal({
                title: "Success!",
                text: "Successfuly update list food menu information",
                type: "success",
                timer: 2500,
                showConfirmButton: false
              }, function(){
                    window.location.href = "index.php";
              });
        });
        
        </script>
        ';
    }
    $conn = null;
}
?>