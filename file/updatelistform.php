<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
  <title>Update Flavor of Ice-Cream </title>
</head>

<body>

  <?php
  require '../connect.php';

  $sql_select_list = "SELECT * FROM icecream";
  $stmt_c = $conn->prepare($sql_select_list);
  $stmt_c->execute();
  // echo "flavorID = " . $_GET['flavorID'];

  if (isset($_GET['flavorID'])) {
    $sql_select_menu = 'SELECT * FROM icecream WHERE flavorID=?';
    $stmt = $conn->prepare($sql_select_menu);
    $stmt->execute([$_GET['flavorID']]);
    // echo "get = " . $_GET['flavorID'];
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
  }
  ?>


  <div class="container">
    <div class="row">
      <div class="col-md-4"> <br>
        <h3>ฟอร์มแก้ไขไอศกรีม</h3>
        <form action="update.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="flavorID" value="<?= $result['flavorID'] ?>">

          <label for="name" class="col-sm-2 col-form-label"> ชื่อเมนูที่จะแก้ไข: </label>

          <input type="text" name="flavorName" class="form-control" required value="<?= $result['flavorName'] ?>">


          <label for="name" class="col-sm-2 col-form-label"> รายละเอียด: </label>

          <input type="text" name="flavorDes" class="form-control" required value="<?= $result['flavorDes'] ?>">

          <label for="name" class="col-sm-2 col-form-label"> ราคา: </label>

          <input type="number" name="flavorPrice" class="form-control" required value="<?= $result['flavorPrice'] ?>">

          <br> <button type="submit" class="btn btn-primary">แก้ไขข้อมูล</button>
        </form>
      </div>
    </div>
  </div>

</body>