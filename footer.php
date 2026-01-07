</div> <!-- container -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Modal HTML -->
<div class="modal-img" id="imgModal" onclick="this.style.display='none'">
  <img id="modalContent">
</div>

<!-- Script JavaScript -->
<script>
  function showImage(src) {
    document.getElementById("modalContent").src = src;
    document.getElementById("imgModal").style.display = "flex";
  }
</script>

<!-- Bootstrap JS -->
</body>
</html>
