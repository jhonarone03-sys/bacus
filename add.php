<?php
include "db.php";

$name = $_POST["name"];
$element = $_POST["element"];
$region = $_POST["region"];

$portrait = time() . "_" . $_FILES["portrait"]["name"];
move_uploaded_file($_FILES["portrait"]["tmp_name"], "uploads/" . $portrait);

$stmt = $conn->prepare("INSERT INTO characters (name, element, region, portrait) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $element, $region, $portrait);
$stmt->execute();

header("Location: dashboard.php");
