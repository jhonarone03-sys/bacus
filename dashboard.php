<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit();
}

include "db.php";
$characters = $conn->query("SELECT * FROM characters ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link href="css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark fixed-top glass-nav py-3">
  <div class="container d-flex justify-content-between">
      <h2 class="genshin-font text-warning mb-0">Genshin CRUD</h2>
      <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#addModal">
        Add Character
      </button>
      <a href="logout.php" class="btn btn-danger">Logout</a>
  </div>
</nav>

<main class="container mt-5 pt-5">
  <h1 class="text-warning text-center genshin-font">Your Characters</h1>

  <div class="row g-4 mt-4">
    <?php while ($c = $characters->fetch_assoc()): ?>
      <div class="col-md-3">
        <div class="card p-2">
          <img src="uploads/<?= $c['portrait'] ?>" class="character-img">
          <h5 class="text-warning genshin-font mt-2"><?= $c['name'] ?></h5>
          <span class="element-badge element-<?= $c['element'] ?>"><?= $c['element'] ?></span>
          <small class="text-light d-block"><?= $c['region'] ?></small>

          <div class="mt-2 d-flex justify-content-between">
            <a href="edit.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-warning">Edit</a>
            <a href="delete.php?id=<?= $c['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</main>

<!-- Add Modal -->
<div class="modal fade" id="addModal">
  <div class="modal-dialog">
    <form action="add.php" method="POST" enctype="multipart/form-data" class="modal-content bg-dark text-light border-gold">
      <div class="modal-header">
        <h5 class="modal-title text-warning genshin-font">Add Character</h5>
      </div>
      <div class="modal-body">
        <input name="name" class="form-control mb-2" placeholder="Name" required>
        <select name="element" class="form-select mb-2" required>
          <option value="">Select Element</option>
          <option>Pyro</option><option>Hydro</option>
          <option>Electro</option><option>Anemo</option>
          <option>Geo</option><option>Cryo</option><option>Dendro</option>
        </select>
        <input name="region" class="form-control mb-2" placeholder="Region" required>
        <input type="file" name="portrait" class="form-control mb-2" accept="image/*" required>
      </div>
      <button class="btn btn-gold w-100">Add</button>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
