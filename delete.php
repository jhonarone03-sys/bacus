<?php
include "db.php";

$id = $_GET["id"];
$conn->query("DELETE FROM characters WHERE id=$id");

header("Location: dashboard.php");
