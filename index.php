<?php get_header(); ?>

<main class="site-content">
    <?php
    // Loop padrão do WordPress para mostrar o conteúdo da página/post
    if ( have_posts() ) : 
        while ( have_posts() ) : the_post();
            ?>
            <article>
                <h2><?php the_title(); ?></h2>
                <div><?php the_content(); ?></div>
            </article>
            <?php
        endwhile;
    else :
        echo "<p>Nenhum conteúdo encontrado.</p>";
    endif;
    ?>
</main>


<?php get_footer(); ?>