<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<div class="footer uk-section uk-section-dark uk-section-small">
	<div class="uk-container">
		
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="max-width:320px;"><?php endif; ?>
			
			<ul class="uk-flex-center uk-child-width-auto uk-grid-small font15" uk-grid>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>"><i class="<?php dd_attr( 'css_class' ); ?>" style="color:#e34;"></i></a></li>
				<?php endwhile; ?>
				<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<li><a href="<?php dd_url( 'link_url' ); ?>"><i class="<?php dd_attr( 'css_class' ); ?>" style="color:#e34;"></i></a></li>
				<?php endwhile; ?>
			</ul>
		</div>

	</div>
</div>

<div class="site-bottom uk-section uk-section-xsmall" style="background-color:#e23940;">
	<div class="uk-container-alt">

		<div class="uk-text-center uk-text-contrast font8">
			<?php dd_text( 'text' ); ?>
		</div>

	</div>
</div>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
