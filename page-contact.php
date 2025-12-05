<?php get_header(); ?>

<!-- Contenedor principal que asegura que el footer se quede abajo -->
<div class="site-content min-vh-100"> 

    <!-- Div específico para el fondo de imagen -->
    <div class="hero-background">

        <div class="container py-5">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <!-- ID utilizado aquí -->
                    <div id="form-container"> 
                        <h1>Contacto</h1>
                        <p>Envíanos un mensaje a través del siguiente formulario.</p>

                        <!-- Formulario HTML básico de ejemplo (Bootstrap) -->
                        <form action="#" method="post">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Mensaje</label>
                                <textarea class="form-control" id="message" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </form>
                        <!-- Fin del formulario -->
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php get_footer(); ?>
