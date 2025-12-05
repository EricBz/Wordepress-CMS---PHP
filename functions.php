<?php 
// 1. Define el tamaño de imagen personalizada 'destacada'
add_image_size( 'destacada', 750, 300, true );

// 2. Añade soporte para el título del sitio y post-thumbnails
add_theme_support( 'title-tag' );
add_theme_support( 'post-thumbnails' );

// 3. Función principal para encolar TODOS los estilos y scripts desde CDN
function mi_tema_plantilla_scripts_y_estilos() {
    
    // Desregistra el jQuery de WP y carga uno de CDN en el HEADER para evitar conflictos
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', 'code.jquery.com', array(), '3.7.1', false); 
    
    // --- CSS ---
    // Carga el archivo style.css del tema (asume que existe en la raíz del tema)
    wp_enqueue_style( 'style', get_stylesheet_uri() );
    
    // Carga Bootstrap CSS desde CDN
    wp_enqueue_style( 'bootstrap-css', 'cdn.jsdelivr.net', array(), '5.3.3', 'all' );

    // --- JavaScript ---
    // Carga Bootstrap JS Bundle desde CDN en el FOOTER 
    wp_enqueue_script( 'bootstrap-js', 'cdn.jsdelivr.net', array('jquery'), '5.3.3', true );
}
// Engancha la función al hook de WordPress
add_action( 'wp_enqueue_scripts', 'mi_tema_plantilla_scripts_y_estilos' );


// 4. Registra el menú de navegación
add_action( 'after_setup_theme', 'mi_tema_plantilla_registrar_menu' );
function mi_tema_plantilla_registrar_menu() {
    register_nav_menu( 'menu-principal', 'Menu Principal' );
}



// Función para añadir el enlace de Contacto al final del menú
function mi_tema_plantilla_add_contact_link( $items, $args ) {
    // Solo actuamos sobre el menú principal
    if ( $args->theme_location == 'menu-principal' ) {
        // Obtenemos la URL de la página con slug 'contacto'
        $contact_page_url = home_url( '/contact' ); 
        
        // Creamos el elemento HTML para el enlace de Bootstrap
        // Asegúrate de que las clases 'nav-item' y 'nav-link' coinciden con tu diseño
        $contact_link = '<li class="nav-item"><a class="nav-link" href="' . esc_url( $contact_page_url ) . '">Contacto</a></li>';
        
        // Añadimos nuestro nuevo enlace al final de los elementos existentes del menú
        $items .= $contact_link;
    }
    return $items;
}
// Enganchamos el filtro para modificar los elementos del menú
add_filter( 'wp_nav_menu_items', 'mi_tema_plantilla_add_contact_link', 10, 2 );


function mi_tema_plantilla_add_home_link( $items, $args ) {
    // Solo actuamos sobre el menú principal
    if ( $args->theme_location == 'menu-principal' ) {
        
        // Obtenemos la URL de la página de inicio
        $home_page_url = home_url( '/' ); 
        
        // Creamos el elemento HTML para el enlace de Home
        // Usamos las clases nav-item y nav-link de Bootstrap
        $home_link = '<li class="nav-item active"><a class="nav-link" href="' . esc_url( $home_page_url ) . '">Home</a></li>';
        
        // Añadimos el enlace Home al principio de la lista existente
        $items = $home_link . $items;
    }
    return $items;
}

// Enganchamos el filtro para modificar los elementos del menú
add_filter( 'wp_nav_menu_items', 'mi_tema_plantilla_add_home_link', 10, 2 );

