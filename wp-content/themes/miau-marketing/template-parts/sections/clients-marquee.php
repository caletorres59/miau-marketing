<?php
$logos = get_field( 'client_logos' );
if ( empty( $logos ) ) return;
?>

<section class="section-sm clients-section" aria-label="<?php esc_attr_e( 'Clientes', 'miau-marketing' ); ?>">
    <div class="clients-section__label">
        <span class="label"><?php esc_html_e( 'Empresas que confían en nosotros', 'miau-marketing' ); ?></span>
    </div>

    <div class="marquee" aria-hidden="true">
        <div class="marquee__track">
            <?php foreach ( $logos as $item ) : ?>
                <div class="marquee__item">
                    <?php if ( ! empty( $item['logo'] ) ) : ?>
                        <img src="<?php echo esc_url( $item['logo']['url'] ); ?>"
                             alt="<?php echo esc_attr( $item['name'] ?: $item['logo']['alt'] ); ?>"
                             loading="lazy">
                    <?php elseif ( $item['name'] ) : ?>
                        <span><?php echo esc_html( $item['name'] ); ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
