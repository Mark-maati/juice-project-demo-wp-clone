<?php
/**
 * The template for the front page.
 */

get_header(); ?>

<div id="main-wrapper" class="main-wrapper">
	<div class="pin-container" id="pin-container">
		<div class="horizontal-scroll-wrapper" id="horizontal-scroll-wrapper">

			<?php
			$args = array(
				'post_type'      => 'juice',
				'posts_per_page' => -1,
                'order'          => 'ASC',
			);
			$juices_query = new WP_Query( $args );
            $index = 0;

			if ( $juices_query->have_posts() ) :
				while ( $juices_query->have_posts() ) :
					$juices_query->the_post();
					
					$bg_text     = get_post_meta( get_the_ID(), '_juice_bg_text', true );
					$color_start = get_post_meta( get_the_ID(), '_juice_color_start', true );
					$color_end   = get_post_meta( get_the_ID(), '_juice_color_end', true );
					$price_500   = get_post_meta( get_the_ID(), '_juice_price_500', true );
					$price_300   = get_post_meta( get_the_ID(), '_juice_price_300', true );
					$price_100   = get_post_meta( get_the_ID(), '_juice_price_100', true );
                    $bottle_url  = get_the_post_thumbnail_url( get_the_ID(), 'full' );
					?>
					
					<section class="juice-panel <?php echo $index === 0 ? 'is-hero' : ''; ?>" 
                             data-color-start="<?php echo esc_attr( $color_start ); ?>" 
                             data-color-end="<?php echo esc_attr( $color_end ); ?>">
						
						<!-- Massive background text -->
						<h1 class="juice-bg-text"><?php echo esc_html( $bg_text ); ?></h1>
						
						<div class="juice-content-grid">
							
							<!-- Left Column: Description -->
							<div class="juice-col-left gs-reveal-stagger">
                                <h2><?php the_title(); ?></h2>
								<div class="juice-description">
									<?php the_content(); ?>
								</div>
                                <div class="juice-ingredients">
                                    <p>Juice <br> <?php echo esc_html( get_the_excerpt() ); ?></p>
                                </div>
							</div>

							<!-- Center Column: Image -->
							<div class="juice-col-center">
								<?php if ( $bottle_url ) : ?>
									<img src="<?php echo esc_url( $bottle_url ); ?>" alt="<?php the_title_attribute(); ?>" class="juice-bottle gs-bottle">
								<?php endif; ?>
							</div>

							<!-- Right Column: Prices / Sizes -->
							<div class="juice-col-right gs-reveal-stagger">
								<h3 class="flavor-type">Flavor.</h3>
								<div class="size-selector">
                                    <ul>
									<?php if ( $price_500 ) : ?>
										<li class="size-btn" data-scale="1"><span>500ml</span> <strong>$<?php echo esc_html( $price_500 ); ?></strong></li>
									<?php endif; ?>
									<?php if ( $price_300 ) : ?>
										<li class="size-btn" data-scale="0.8"><span>300ml</span> <strong>$<?php echo esc_html( $price_300 ); ?></strong></li>
									<?php endif; ?>
									<?php if ( $price_100 ) : ?>
										<li class="size-btn" data-scale="0.6"><span>100ml</span> <strong>$<?php echo esc_html( $price_100 ); ?></strong></li>
									<?php endif; ?>
                                    </ul>
								</div>
							</div>

						</div><!-- .juice-content-grid -->

                        <?php if ( $index === $juices_query->post_count - 1 ) : ?>
                            <!-- Last Panel CTA items -->
                            <div class="final-cta-overlay gs-reveal-stagger">
                                <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/Untitled-design-2025-09-15T150716.863-1-1.png' ); ?>" alt="CTA Image" style="max-width:300px; display:block; margin: 0 auto; border-radius: 20px;">
                            </div>
                        <?php endif; ?>

					</section>

					<?php
                    $index++;
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<section class="juice-panel" style="justify-content:center; align-items:center;">
					<h2>No Juices Found. Please add some via the admin panel.</h2>
				</section>
				<?php
			endif;
			?>

		</div><!-- .horizontal-scroll-wrapper -->
	</div><!-- .pin-container -->
</div><!-- #main-wrapper -->

<?php get_footer(); ?>
