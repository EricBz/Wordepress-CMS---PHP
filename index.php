<?php get_header();?>

<?php get_template_part("parts/carrusel") ?>

<?php if (have_posts()):
  while (have_posts()):
    the_post(); ?>
    <!-- SE MUESTRA EL CONTENIDO DEL POST -->

    <div class="card mb-4">
      <?php the_post_thumbnail(); ?>
      <div class="card-body bg-dark text-white">
        <h2 class="card-title"><?php the_title(); ?></h2>
       
       <p class="card-text container text-center"><?php the_content(); ?></p>

        </div> 

      </div>
 
    </div>
    <!--
                AQUI VA EL HTML Y PHP DE LOS POSTS DEL HOME
             -->

  <?php endwhile; else: ?>
  <!-- SI NO SE CONSIGUE NINGÚN POST, SE RETORNA UN MENSAJE: -->
  <p>Lo siento, no hemos encontrado ningún post.</p>

<?php endif; ?>
<!-- SE DETIENE EL LOOP -->
 <div class="text-center">
<p class="m-0 text-center">Copyright &copy; <?php bloginfo('name');
echo ' ' . date('Y'); ?> - Eric Nahuel Benitez </p>
</div>
<?php wp_footer(); ?>
