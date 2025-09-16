<section class="fade-in">
  <h1>Réserver un trajet</h1>
  <form method="post" action="index.php?page=reservation" class="row g-3">
    <div class="col-md-6">
      <label>Nom</label>
      <input name="nom" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Prénom</label>
      <input name="prenom" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Téléphone</label>
      <input name="telephone" class="form-control" required>
    </div>

    <div class="col-md-6">
      <label>Véhicule</label>
      <select name="id_vehicule" class="form-control" required>
        <option value="">-- Choisir --</option>
        <?php foreach ($vehicules as $v): ?>
          <option value="<?= (int)$v['id_vehicule'] ?>"><?= htmlspecialchars($v['type']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6">
      <label>Passagers</label>
      <input type="number" name="nb_passagers" class="form-control" min="1" value="1" required>
    </div>

    <div class="col-md-6">
      <label>Date & heure</label>
      <input type="datetime-local" name="date_prise" class="form-control" required>
    </div>
    <div class="col-md-6"></div>

    <div class="col-md-6">
      <label>Lieu de départ</label>
      <input name="lieu_depart" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label>Lieu d'arrivée</label>
      <input name="lieu_arrivee" class="form-control" required>
    </div>

    <div class="col-12">
      <label>Commentaire (optionnel)</label>
      <textarea name="commentaire" rows="3" class="form-control"></textarea>
    </div>

    <div class="col-12">
      <button class="btn btn-primary" type="submit">Envoyer</button>
      <a class="btn btn-secondary" href="index.php?page=vehicules">Annuler</a>
    </div>
  </form>
</section>
