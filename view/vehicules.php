<section class="fade-in">
  <h1 class="mb-4">Nos véhicules</h1>

  <?php if (!isset($vehicules) || !is_array($vehicules)) { $vehicules = []; } ?>

  <?php 
  // Tableau pour gérer les fichiers images exacts
  $vehicule_images = [
      'Berline' => 'Berline.webp',
      'Van' => 'VAN.png',
      'SUV' => 'SUV.png'
  ];
  ?>

  <?php if (count($vehicules) === 0): ?>
    <p class="text-muted">Aucun véhicule trouvé. Ajoutez des données dans la table <code>vehicule</code>.</p>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($vehicules as $v): ?>
        <div class="col-md-4">
          <div class="card shadow-sm h-100 card-custom">
            <!-- Image du véhicule -->
            <img src="images/<?= $vehicule_images[$v['type']] ?>" class="card-img-top" alt="<?= htmlspecialchars($v['type']) ?>">

            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($v['type']) ?></h5>
              <p class="card-text text-muted">
                <?= (int)$v['nb_places'] ?> places — <?= number_format((float)$v['tarif_base_km'], 2, ',', ' ') ?> €/km — <?= number_format((float)$v['tarif_base_heure'], 2, ',', ' ') ?> €/h
              </p>
              <a class="btn btn-primary w-100" href="index.php?page=reservation&id_vehicule=<?= (int)$v['id_vehicule'] ?>">Réserver</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Fade-in animation JS -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.fade-in').forEach(el => {
      setTimeout(() => { el.classList.add('active'); }, 100);
    });
  });
</script>
