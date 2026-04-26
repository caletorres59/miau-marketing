<?php
$testimonials = get_field( 'testimonials' );
if ( empty( $testimonials ) ) return;
?>

<section class="section testimonials-section" aria-labelledby="testimonials-title">
    <div class="container">

        <div class="section-header" data-animate>
            <span class="label"><?php esc_html_e( 'Testimonios', 'miau-marketing' ); ?></span>
            <h2 class="section-title" id="testimonials-title"><?php esc_html_e( 'Lo que dicen nuestros clientes', 'miau-marketing' ); ?></h2>
        </div>

        <div class="testimonials-grid swiper" data-animate-group>
            <div class="swiper-wrapper">
                <?php foreach ( $testimonials as $t ) :
                    $rating  = intval( $t['rating'] ?? 5 );
                    $initial = mb_strtoupper( mb_substr( $t['name'], 0, 1 ) );
                ?>
                <div class="swiper-slide testimonial-card">
                    <div class="testimonial-card__stars" aria-label="<?php echo esc_attr( $rating ); ?> estrellas">
                        <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="<?php echo $i <= $rating ? '#C8FF00' : 'none'; ?>" stroke="#C8FF00" stroke-width="1.5" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <?php endfor; ?>
                    </div>

                    <blockquote class="testimonial-card__quote">
                        <?php echo esc_html( $t['review'] ); ?>
                    </blockquote>

                    <div class="testimonial-card__author">
                        <?php if ( ! empty( $t['photo'] ) ) : ?>
                            <img class="testimonial-card__avatar"
                                 src="<?php echo esc_url( $t['photo']['url'] ); ?>"
                                 alt="<?php echo esc_attr( $t['name'] ); ?>"
                                 loading="lazy">
                        <?php else : ?>
                            <div class="testimonial-card__avatar testimonial-card__avatar--initial">
                                <?php echo esc_html( $initial ); ?>
                            </div>
                        <?php endif; ?>
                        <div class="testimonial-card__info">
                            <span class="testimonial-card__name"><?php echo esc_html( $t['name'] ); ?></span>
                            <?php if ( ! empty( $t['company'] ) || ! empty( $t['role'] ) ) : ?>
                                <span class="testimonial-card__role">
                                    <?php echo esc_html( implode( ' · ', array_filter( [ $t['role'] ?? '', $t['company'] ?? '' ] ) ) ); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="testimonials-pagination swiper-pagination"></div>
        </div>

    </div>
</section>
