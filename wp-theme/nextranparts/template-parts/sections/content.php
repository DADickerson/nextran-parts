<?php
/**
 * Section: Content
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="content uk-section uk-position-relative">
	<div class="uk-width-1-2@m uk-height-1-1 uk-position-absolute uk-position-top-left" style="background-color:#e23940;"></div>
	<div class="uk-container-alt uk-position-relative">

		<div class="uk-flex-middle" uk-grid>
			<div class="uk-width-2-5@m">
				<div class="text-max uk-align-right@m">
					<?php if ( get_sub_field( 'heading' ) ) : ?><h2 class="uk-text-contrast trailing-line"><?php dd_text( 'heading' ); ?></h2><?php endif; ?>
					
					<?php the_sub_field( 'text' ); ?>
				</div>
			</div>
			<div class="uk-width-3-5@m">
				<div class="uk-background-muted uk-padding-large">
					<div class="uk-grid-small" uk-grid>
						<div class="uk-width-1-1">
							<input type="text" class="uk-input" placeholder="Full Name" />
						</div>
						<div class="uk-width-1-2@m">
							<input type="text" class="uk-input" placeholder="Email" />
						</div>
						<div class="uk-width-1-2@m">
							<input type="text" class="uk-input" placeholder="Phone" />
						</div>
						<div class="uk-width-1-1@m">
							<input type="text" class="uk-input" placeholder="Address" />
						</div>
						<div class="uk-width-1-1">
							<select class="uk-select">
								<optgroup label="Alabama">
									<option>Birmingham</option>
									<option>Madison</option>
									<option>Tuscumbia</option>
								</optgroup>
								<optgroup label="Colorado">
									<option>Denver</option>
									<option>Grand Junction</option>
								</optgroup>
								<optgroup label="Georgia">
									<option>Atlanta</option>
									<option>Atlanta South</option>
									<option>Kennesaw</option>
									<option>Macon</option>
								</optgroup>
								<optgroup label="Florida">
									<option>Auburndale</option>
									<option>Fort Lauderdale</option>
									<option>Fort Myers</option>
									<option>Jacksonville</option>
									<option>Lake City</option>
									<option>Miami</option>
									<option>Pompano Beach</option>
									<option>Riviera Beach</option>
									<option>Tallahassee</option>
									<option>Tampa</option>
								</optgroup>
								<optgroup label="Kansas">
									<option>Kansas City</option>
								</optgroup>
								<optgroup label="Missouri">
									<option>Kansas City</option>
								</optgroup>
								<optgroup label="Wyoming">
									<option>Cheyenne</option>
								</optgroup>
							</select>
						</div>
						<div class="uk-width-1-3@m">
							<input type="text" class="uk-input" placeholder="Year" />
						</div>
						<div class="uk-width-1-3@m">
							<input type="text" class="uk-input" placeholder="Make" />
						</div>
						<div class="uk-width-1-3@m">
							<input type="text" class="uk-input" placeholder="Make" />
						</div>
						<div class="uk-width-1-1@m">
							<input type="text" class="uk-input" placeholder="Part #" />
						</div>
						<div class="uk-width-1-1@m">
							<input type="submit" class="uk-button uk-button-secondary" value="Find a Dealer" />
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>
