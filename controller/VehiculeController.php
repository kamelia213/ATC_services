<?php
require_once __DIR__ . '/../bdd/pdo.php';

function showVehicules(){
  global $bdd;
  $stmt = $bdd->query("SELECT * FROM vehicule ORDER BY type");
  $vehicules = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

  include __DIR__ . '/../view/partials/header.php';
  include __DIR__ . '/../view/vehicules.php';
  include __DIR__ . '/../view/partials/footer.php';
}
showVehicules();
