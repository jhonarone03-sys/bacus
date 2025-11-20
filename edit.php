<?php
include "db.php";

$id = $_GET["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $element = $_POST["element"];
    $region = $_POST["region"];

    if ($_FILES["portrait"]["name"] != "") {
        $portrait = time() . "_" . $_FILES["portrait"]["name"];
        move_uploaded_file($_FILES["portrait"]["tmp_name"], "uploads/" . $portrait);
        $conn->query("UPDATE characters SET portrait='$portrait' WHERE id=$id");
    }

    $conn->query("UPDATE characters SET name='$name', element='$element', region='$region' WHERE id=$id");

    header("Location: dashboard.php");
    exit();
}

$c = $conn->query("SELECT * FROM characters WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<body>
<form method="POST" enctype="multipart/form-data">
  <input name="name" value="<?= $c['name'] ?>" required><br>
  <select name="element">
    <option <?= $c['element']=="Pyro"?"selected":"" ?>>Pyro</option>
    <option <?= $c['element']=="Hydro"?"selected":"" ?>>Hydro</option>
    <option <?= $c['element']=="Electro"?"selected":"" ?>>Electro</option>
    <option <?= $c['element']=="Anemo"?"selected":"" ?>>Anemo</option>
    <option <?= $c['element']=="Geo"?"selected":"" ?>>Geo</option>
    <option <?= $c['element']=="Cryo"?"selected":"" ?>>Cryo</option>
    <option <?= $c['element']=="Dendro"?"selected":"" ?>>Dendro</option>
  </select>
  <input name="region" value="<?= $c['region'] ?>" required><br>
  
  <p>Upload new portrait (optional):</p>
  <input type="file" name="portrait">

  <button type="submit">Save</button>
</form>
</body>
</html>
