<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/css.css">
    <title>Ice-Cream Shop By Arisa</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12"> <br>
                <h3>รายการสั่งซื้อไอศกรีม<a href="addfood_dropdownlist.php" class="btn btn-info float-end">+เพิ่มรสชาติใหม่</a> </h3>
                <table class="table table-striped  table-hover table-responsive table-bordered">
                    <thead align="center">
                        <tr>
                            <th width="10%">รหัสรสชาติไอศกรีม</th>
                            <th width="20%">รสชาติไอศกรีม</th>
                            <th width="20%">คำอธิบายรสชาติไอศกรีม</th>
                            <th width="10%">ราคา</th>
                            <th width="5%">แก้ไข</th>
                            <th width="5%">ลบ</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        require '../connect.php';
                        $sql =  "SELECT * FROM icecream ORDER BY flavorID";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->fetchAll();
                        foreach ($result as $r) { 
                        ?>

                            <tr>
                                <td><?= $r['flavorID'] ?></td>
                                <td><?= $r['flavorName'] ?></td>
                                <td><?= $r['flavorDes'] ?></td>
                                <td><?= $r['flavorPrice'] ?></td>
                                <td><a href="updatelistform.php?flavorID=<?=$r['flavorID'] ?>" class="btn btn-warning btn-sm">แก้ไข</a></td>
                                <td><a href="delete.php?flavorID=<?= $r['flavorID'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบข้อมูล !!');">ลบ</a></td>
                            </tr>
                        <?php
                        }
                        ?>


                    </tbody>

                </table>
            </div>
        </div>
    </div>
</body>

</html>