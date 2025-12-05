<div data-bs-ride="carousel" id="carouselExampleIndicators" class="carousel slide mb-4"> <!-- NOTA: Se eliminó data-bs-ride="carousel" -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="http://localhost/sitio-wordpress/wp-content/uploads/2025/12/singapore1111.jpg" class="d-block w-100" alt="Slide 1">
    </div>
    <div class="carousel-item">
      <img src="http://localhost/sitio-wordpress/wp-content/uploads/2025/12/singapore2222.jpg" class="d-block w-100" alt="Slide 2">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
<!-- FIN DEL CARRUSEL DE BOOTSTRAP -->

<!-- Script manual para inicializar, añadir esto al final del archivo 
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var myCarouselElement = document.querySelector('#carouselExampleIndicators');
        if (myCarouselElement && typeof bootstrap !== 'undefined') {
            new bootstrap.Carousel(myCarouselElement, {
                interval: 4000,
                ride: 'carousel'
            });
        } else {
            console.log('Error: Bootstrap JS no está disponible o el elemento no se encontró.');
        }
    });
</script>-->

