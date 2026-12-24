<?php
/**
 * Section: Body
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="parts-sales uk-section uk-section-muted uk-section-large uk-position-relative" style="background-image:url('<?php dd_image( 'background_image' ); ?>'); background-position:center left; background-size:80%; background-repeat:no-repeat;">
	
	<div style="position: absolute; top: 0; right: -20; height:40%; width: 80%; overflow: hidden;">
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="" style="width:50%;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?> 
	</div>
	<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div style="<?php dd_attr( 'style' ); ?>">
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" class="" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?> 
	</div>
	<?php endwhile; ?>
	
	<script>
	$( document ).ready(function() {
		$('.item-link').click(function(){
		   var contClass = $(this).data('div');
		   var $shown = $('.item').hide().filter('.' + contClass).show();

		   // Bring the chosen part (and its price) into view if it's above the screen,
		   // e.g. on phones where the part list sits below it.
		   if ($shown.length) {
		      var top = $shown.offset().top - 60;
		      if (top < $(window).scrollTop()) {
		         window.scrollTo({ top: top, behavior: 'smooth' });
		      }
		   }

		   return false;
		});
	});
	</script>
	
	<div class="uk-container-alt">
		<div class="uk-padding uk-padding-remove-bottom uk-padding-remove-right" uk-grid>
			<div class="uk-width-expand@m">
				<div class="item item1">
					<div class="featured-product">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h1 featured-product-price"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
						<div class="featured-product-image"><?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?></div>
						<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="featured-product-title"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
					</div>
					
					<?php if ( get_sub_field( 'text' ) ) : ?><p style="margin-top:25px;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
				
				<div class="item item2" style="display:none;">
					<div class="featured-product">
						<?php if ( get_sub_field( 'heading_3' ) ) : ?><h2 class="uk-h1 featured-product-price"><?php dd_text( 'heading_3' ); ?></h2><?php endif; ?>
						<div class="featured-product-image"><?php if ( get_sub_field( 'image_3' ) ) : ?><img src="<?php dd_image( 'image_3' ); ?>" alt="<?php dd_alt( 'image_3' ); ?>"><?php endif; ?></div>
						<?php if ( get_sub_field( 'heading_4' ) ) : ?><h2 class="featured-product-title"><?php dd_text( 'heading_4' ); ?></h2><?php endif; ?>
					</div>
					
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p style="margin-top:25px;"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				</div>
				
				<div class="item item3" style="display:none;">
					<div class="featured-product">
						<?php if ( get_sub_field( 'heading_5' ) ) : ?><h2 class="uk-h1 featured-product-price"><?php dd_text( 'heading_5' ); ?></h2><?php endif; ?>
						<div class="featured-product-image"><?php if ( get_sub_field( 'image_4' ) ) : ?><img src="<?php dd_image( 'image_4' ); ?>" alt="<?php dd_alt( 'image_4' ); ?>"><?php endif; ?></div>
						<?php if ( get_sub_field( 'heading_6' ) ) : ?><h2 class="featured-product-title"><?php dd_text( 'heading_6' ); ?></h2><?php endif; ?>
					</div>
					
					<p style="margin-top:25px;"></p>
				</div>
				
				<?php while ( have_rows( 'items_2' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>" style="display:none;">
					<div class="featured-product">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h1 featured-product-price"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
						<div class="featured-product-image"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
						<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="featured-product-title"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
					</div>
					
					<?php if ( get_sub_field( 'text' ) ) : ?><p style="margin-top:25px;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
				
				<?php endwhile; ?>
				
				<?php while ( have_rows( 'items_3' ) ) : the_row(); ?>
<div class="<?php dd_attr( 'css_class' ); ?>" style="display:none;">
					<div class="featured-product">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-h1 featured-product-price"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
						<div class="featured-product-image"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
						<?php if ( get_sub_field( 'heading_2' ) ) : ?><h2 class="featured-product-title"><?php dd_text( 'heading_2' ); ?></h2><?php endif; ?>
					</div>
					
					<?php if ( get_sub_field( 'text' ) ) : ?><p style="margin-top:25px;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				</div>
				
				<?php endwhile; ?>
				
				<div class="item item8" style="display:none;">
					<div class="featured-product">
						<?php if ( get_sub_field( 'heading_7' ) ) : ?><h2 class="uk-h1 featured-product-price"><?php dd_text( 'heading_7' ); ?></h2><?php endif; ?>
						<div class="featured-product-image"><?php if ( get_sub_field( 'image_5' ) ) : ?><img src="<?php dd_image( 'image_5' ); ?>" alt="<?php dd_alt( 'image_5' ); ?>"><?php endif; ?></div>
						<?php if ( get_sub_field( 'heading_8' ) ) : ?><h2 class="featured-product-title"><?php dd_text( 'heading_8' ); ?></h2><?php endif; ?>
					</div>
					
					<?php if ( get_sub_field( 'text_3' ) ) : ?><p style="margin-top:25px;"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
				</div>
			</div>
			
			<div class="uk-width-2-3@m">
				<div class="uk-text-center">
					<?php if ( get_sub_field( 'heading_9' ) ) : ?><h2><?php dd_text( 'heading_9' ); ?></h2><?php endif; ?>
				</div>
				<div class="uk-child-width-1-4@s uk-text-center uk-grid-small uk-grid-match" uk-grid>
					<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
						<div class="uk-card uk-card-body uk-card-small uk-card-default">
							<div class="product-item uk-flex uk-flex-middle uk-flex-center">
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
							</div>
							<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
							<div class="uk-text-small"><?php dd_text( 'text' ); ?></div>
							
							<a href="<?php dd_url( 'link_url' ); ?>" class="item-link uk-position-cover" data-div="<?php dd_attr( 'data_div' ); ?>"></a>
						</div>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="uk-card uk-card-body uk-card-small uk-card-default">
							<div class="product-item uk-flex uk-flex-middle uk-flex-center">
								<?php if ( get_sub_field( 'image_6' ) ) : ?><img src="<?php dd_image( 'image_6' ); ?>" alt="<?php dd_alt( 'image_6' ); ?>"><?php endif; ?>
							</div>
							<?php if ( get_sub_field( 'heading_10' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading_10' ); ?></h3><?php endif; ?>
							<div class="uk-text-small"></div>
							
							<a href="<?php dd_url( 'link_url' ); ?>" class="item-link uk-position-cover" data-div="item3"></a>
						</div>
					</div>
					<?php while ( have_rows( 'cards_2' ) ) : the_row(); ?>
<div>
						<div class="uk-card uk-card-body uk-card-small uk-card-default">
							<div class="product-item uk-flex uk-flex-middle uk-flex-center">
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
							</div>
							<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
							<div class="uk-text-small"><?php dd_text( 'text' ); ?></div>
							
							<a href="<?php dd_url( 'link_url' ); ?>" class="item-link uk-position-cover" data-div="<?php dd_attr( 'data_div' ); ?>"></a>
						</div>
					</div>
					<?php endwhile; ?>
					<?php while ( have_rows( 'cards_3' ) ) : the_row(); ?>
<div>
						<div class="uk-card uk-card-body uk-card-small uk-card-default">
							<div class="product-item uk-flex uk-flex-middle uk-flex-center">
								<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
							</div>
							<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
							<div class="uk-text-small"><?php dd_text( 'text' ); ?></div>
							
							<a href="<?php dd_url( 'link_url' ); ?>" class="item-link uk-position-cover" data-div="<?php dd_attr( 'data_div' ); ?>"></a>
						</div>
					</div>
					<?php endwhile; ?>
					<div>
						<div class="uk-card uk-card-body uk-card-small uk-card-default">
							<div class="product-item uk-flex uk-flex-middle uk-flex-center">
								<?php if ( get_sub_field( 'image_7' ) ) : ?><img src="<?php dd_image( 'image_7' ); ?>" alt="<?php dd_alt( 'image_7' ); ?>"><?php endif; ?>
							</div>
							<?php if ( get_sub_field( 'heading_11' ) ) : ?><h3 class="uk-margin-remove"><?php dd_text( 'heading_11' ); ?></h3><?php endif; ?>
							<div class="uk-text-small"><?php dd_text( 'text_4' ); ?></div>
							
							<a href="<?php dd_url( 'link_url_2' ); ?>" class="item-link uk-position-cover" data-div="item8"></a>
						</div>
					</div>
				</div>
				<?php if ( get_sub_field( 'text_5' ) ) : ?><p class="uk-text-center"><?php dd_text( 'text_5' ); ?></p><?php endif; ?>
				
			</div>
		</div>
	</div>

	<img src="" class="uk-position-absolute uk-position-top-left" alt="">
	<img src="" class="uk-position-absolute uk-position-bottom-right" alt="">
</div>
