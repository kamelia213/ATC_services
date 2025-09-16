</main>
<footer class="site-footer">
  <div class="container">
    <small>© <?php echo date('Y'); ?> ATC Services</small>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Animation fade-in -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.fade-in').forEach(el => {
      setTimeout(() => { el.classList.add('active'); }, 100);
    });
  });
</script>
</body>
</html>
