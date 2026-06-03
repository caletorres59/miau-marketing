<?php
$quote = __( 'Resultados reales para negocios que sí quieren crecer.', 'miau-marketing' );
$img_url = 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=1920&auto=format&fit=crop&q=80';
?>

<div class="photo-strip" aria-hidden="true">
    <img class="photo-strip__img"
         src="<?php echo esc_url( $img_url ); ?>"
         alt=""
         loading="lazy">
    <div class="photo-strip__overlay"></div>
    <div class="photo-strip__content">
        <p class="photo-strip__quote"><?php echo esc_html( $quote ); ?></p>
    </div>
</div>
