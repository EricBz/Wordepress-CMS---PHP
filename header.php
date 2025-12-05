<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <!-- Mantenemos solo el CDN para CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
  <!-- Custom styles for this template -->
  <!-- wp_head() debería cargar style.css si functions.php lo encola, si no, puedes poner la ruta local si existe: <link href="style.css" rel="stylesheet"> -->

  <title>Singapore</title>

  <!-- ESTO ES ESENCIAL: Añade wp_head() aquí -->
  <?php wp_head(); ?>

</head>

<body>
  <div class="text-white bg-dark p-3">
     <a class="nav-link" href="<?php echo home_url(); ?>">Home
              <span class="sr-only"></span>
            </a>
            </div>
  <?php
  $menuMI_TEMA_PLATILLA = array(
    'menu' => 'menu-principal',
    'container' => 'div',
    'container_class' => 'collapse navbar-collapse',
    'container_id' => 'navbarResponsive',
    'menu_class' => 'navbar-nav ml-auto',
    'menu_id' => '',
    'echo' => true,
    'fallback_cb' => 'wp_page_menu',
    'before' => '',
    'after' => '',
    'link_before' => '',
    'link_after' => '',
    'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
    'item_spacing' => 'preserve',
    'depth' => 0,
    'walker' => '',
    'theme_location' => '',
  );
  wp_nav_menu($menuMI_TEMA_PLATILLA);
  ?>