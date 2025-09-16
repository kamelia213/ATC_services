<?php
require_once __DIR__ . '/../bdd/pdo.php';

function showReservationForm(){
  global $bdd;
  $stmt = $bdd->query("SELECT * FROM vehicule ORDER BY type");
  $vehicules = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

  include __DIR__ . '/../view/partials/header.php';
  include __DIR__ . '/../view/reservation.php';
  include __DIR__ . '/../view/partials/footer.php';
}

function saveReservation(){
  global $bdd;
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $required = ['id_vehicule','nom','prenom','email','telephone','date_prise','lieu_depart','lieu_arrivee','nb_passagers'];
    foreach ($required as $r){
      if (empty($_POST[$r])) { die("Champ manquant : $r"); }
    }

    $sql = "INSERT INTO reservation
            (id_vehicule, nom, prenom, email, telephone, date_prise, lieu_depart, lieu_arrivee, nb_passagers, commentaire, statut)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'en_attente')";
    $stmt = $bdd->prepare($sql);
    $stmt->execute([
      (int)$_POST['id_vehicule'],
      $_POST['nom'],
      $_POST['prenom'],
      $_POST['email'],
      $_POST['telephone'],
      $_POST['date_prise'],
      $_POST['lieu_depart'],
      $_POST['lieu_arrivee'],
      (int)$_POST['nb_passagers'],
      $_POST['commentaire'] ?? null
    ]);

    header('Location: index.php?page=success');
    exit;
  }
}

function showSuccess(){
  include __DIR__ . '/../view/partials/header.php';
  include __DIR__ . '/../view/success.php';
  include __DIR__ . '/../view/partials/footer.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  saveReservation();
} else {
  showReservationForm();
}
