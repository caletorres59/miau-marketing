<?php
$stats = get_field( 'stats' );
if ( empty( $stats ) ) {
    $stats = [
        [ 'number' => '50',  'suffix' => '+', 'label' => __( 'Clientes activos', 'miau-marketing' ) ],
        [ 'number' => '120', 'suffix' => '+', 'label' => __( 'Proyectos completados', 'miau-marketing' ) ],
        [ 'number' => '98',  'suffix' => '%', 'label' => __( 'Tasa de retención', 'miau-marketing' ) ],
        [ 'number' => '5',   'suffix' => '+', 'label' => __( 'Años de experiencia', 'miau-marketing' ) ],
    ];
}
?>

<section class="stats" aria-label="<?php esc_attr_e( 'Estadísticas', 'miau-marketing' ); ?>">
    <?php foreach ( $stats as $stat ) : ?>
        <div class="stats__item">
            <span class="stats__number"
                  data-counter="<?php echo esc_attr( $stat['number'] ); ?>"
                  data-suffix="<?php echo esc_attr( $stat['suffix'] ?? '' ); ?>">
                0
            </span>
            <span class="stats__label"><?php echo esc_html( $stat['label'] ); ?></span>
        </div>
    <?php endforeach; ?>
</section>
