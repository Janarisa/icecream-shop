<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>Addfood now</title>
    <style type="text/css">
        img {
            transition: transform 0.25s ease;
        }

        img:hover {
            -webkit-transform: scale(1.5);
            /* or some other value */
            transform: scale(1.5);
        }
    </style>
</head>

<body>


    <?php
    require '../connect.php';

    $sql_select = "select * from icecream";
    $stmt_s = $conn->prepare($sql_select);
    $stmt_s->execute();

    if (isset($_POST['submit'])) {

        if (!empty($_POST['flavorID'])) {
            echo '<br>' . $_POST['flavorID']. $_POST['flavorName']. $_POST['flavorDes']. $_POST['flavorPrice'];
            //require 'connect.php'.
    
            $sql = "INSERT INTO icecream VALUES (:flavorID,:flavorName,:flavorDes,:flavorPrice)";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':flavorID', $_POST['flavorID']);
            $stmt->bindParam(':flavorName', $_POST['flavorName']);
            $stmt->bindParam(':flavorDes', $_POST['flavorDes']);
            $stmt->bindParam(':flavorPrice', $_POST['flavorPrice']);

            try {
                if ($stmt->execute()):
                    $message = 'Successfully add new Icecream';
                    // echo $stmt;
                else:
                    $message = 'Fail to add new Icecream';
                endif;
                echo $message;
            } catch (PDOException $e) {
                echo 'Fail! ' . $e;
            }

            $conn = null;
        }

        header('location:index.php');
    }
    ?>



    <div class="container">
        <div class="row">
            <div class="col-md-4"> <br>
                <h3>ฟอร์มเพิ่มรสชาติไอศกรีม</h3>
                <form action="addfood_dropdownlist.php" method="POST" enctype="multipart/form-data">

                    <input type="text" placeholder="Flavor ID" name="flavorID" require>
                    <br> <br>
                    <input type="text" placeholder="Enter Name of Flavor" name="flavorName" require>
                    <br> <br>
                    <input type="text" placeholder="Enter Description of Flavor" name="flavorDes" require>
                    <br> <br>
                    <input type="number" placeholder="Price" name="flavorPrice" require>
                    <br> <br>
                    <input type="submit" value="Submit" name="submit" />
                </form>
            </div>
        </div>
    </div>
</body>

</html>