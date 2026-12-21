<?php
/**
 * Section: Slideshow
 */

defined( 'ABSPATH' ) || exit;
?>
<div id="slideshow" class="slideshow home uk-position-relative uk-visible-toggle" uk-slideshow="autoplay:true; autoplay-interval:5000; animation:fade; ratio:1600:770; min-height:550">
	<ul class="uk-slideshow-items">
		<?php while ( have_rows( 'items' ) ) : the_row(); ?><li>
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" uk-cover><?php endif; ?> 
			
			<div class="uk-position-center-left uk-width-1-2 " uk-scrollspy="cls:uk-animation-fade; delay:500" style="margin-left:10%;">
				<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" class="logo"><?php endif; ?>
				
				<div class="slideshow-content uk-text-left">
					<div class="slideshow-title uk-text-light">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h1><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
					</div>
					<div class="slideshow-text uk-text-light uk-width-1-2@m">
						<?php dd_text( 'text' ); ?>
					</div>
					<div><?php if ( get_sub_field( 'text_2' ) ) : ?><p style="color:var(--secondary); padding-left: 25px;"><?php dd_text( 'text_2' ); ?></p><?php endif; ?></div>
				</div>
			</div>			
			
			<div class="slideshow-box uk-position-center-right uk-width-1-2@m">
				<?php if ( get_sub_field( 'image_3' ) ) : ?><img src="<?php dd_image( 'image_3' ); ?>" class="uk-position-relative uk-position-z-index" alt="<?php dd_alt( 'image_3' ); ?>"><?php endif; ?> 
			</div>
		</li><?php endwhile; ?>
	</ul>	 
</div>
