<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'slideshow' => array( 'label' => 'Slideshow', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'image', 'image_2', 'Image 2' ),
				dd_f( 'textarea', 'heading', 'Heading', 'For big savingsX marks the spot' ),
				dd_f( 'text', 'text', 'Text', 'This month, get special pricing on batteries, alt…' ),
				dd_f( 'text', 'text_2', 'Text 2', '*Valid until 3/31/23' ),
				dd_f( 'image', 'image_3', 'Image 3' ),
			) ),
		) ),
		'body' => array( 'label' => 'Body', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'style', 'Style', 'position: absolute; bottom: 0; right: 0; height:13.8%; width: 25%; overflow: hidden;' ),
				dd_f( 'image', 'image', 'Image' ),
			) ),
			dd_f( 'text', 'heading', 'Heading', '$89.99' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'heading_2', 'Heading 2', 'EXIDE GROUP 31 BATTERY' ),
			dd_f( 'text', 'text', 'Text', '925CCA 3551-PX31925C702' ),
			dd_f( 'text', 'heading_3', 'Heading 3', '$89.99' ),
			dd_f( 'image', 'image_3', 'Image 3' ),
			dd_f( 'text', 'heading_4', 'Heading 4', 'EXIDE GROUP 31 BATTERY' ),
			dd_f( 'text', 'text_2', 'Text 2', '650CCa 3551-PX31650C702' ),
			dd_f( 'text', 'heading_5', 'Heading 5', '$89.99' ),
			dd_f( 'image', 'image_4', 'Image 4' ),
			dd_f( 'text', 'heading_6', 'Heading 6', 'BUL-050-1' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'item item4' ),
				dd_f( 'text', 'heading', 'Heading', '$89.99' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading_2', 'Heading 2', 'RCRE 36SI Alternator' ),
				dd_f( 'textarea', 'text', 'Text', '(Hinge Mount / Pad Mount)1000-ALT8612 / 1000ALT861' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'item item6' ),
				dd_f( 'text', 'heading', 'Heading', '$89.99' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading_2', 'Heading 2', 'Delco 24SI Alternator' ),
				dd_f( 'textarea', 'text', 'Text', '(Hinge Mount / Pad Mount)2132-8600310 / 2132-8600…' ),
			) ),
			dd_f( 'text', 'heading_7', 'Heading 7', '$89.99' ),
			dd_f( 'image', 'image_5', 'Image 5' ),
			dd_f( 'text', 'heading_8', 'Heading 8', 'RCRE 39MT Starter Motor' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'New1000-STA6924' ),
			dd_f( 'text', 'heading_9', 'Heading 9', 'Parts Sales' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Exide Group 31 Battery' ),
				dd_f( 'text', 'text', 'Text', '925CCA 3551-PX31925C702' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'data_div', 'Data Div', 'item1' ),
			) ),
			dd_f( 'image', 'image_6', 'Image 6' ),
			dd_f( 'text', 'heading_10', 'Heading 10', 'BUL-050-1' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'repeater', 'cards_2', 'Cards 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'RCRE 36SI Alternator' ),
				dd_f( 'textarea', 'text', 'Text', '(Hinge Mount / Pad Mount)1000-ALT8612 / 1000ALT86…' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'data_div', 'Data Div', 'item4' ),
			) ),
			dd_f( 'repeater', 'cards_3', 'Cards 3', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Delco 24SI Alternator' ),
				dd_f( 'textarea', 'text', 'Text', '(Hinge Mount / Pad Mount)2132-8600310 / 2132-8600…' ),
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'attr', 'data_div', 'Data Div', 'item6' ),
			) ),
			dd_f( 'image', 'image_7', 'Image 7' ),
			dd_f( 'text', 'heading_11', 'Heading 11', 'RCRE 39MT Starter Motor' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'New1000-STA6924' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'text', 'text_5', 'Text 5', 'Remember these part sales end 3/31/23, order belo…' ),
		) ),
		'section_banner' => array( 'label' => 'Section Banner', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
		) ),
		'content' => array( 'label' => 'Content', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Request Contact' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'fab fa-instagram' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'fab fa-youtube' ),
		) ),
		dd_f( 'textarea', 'text', 'Text', '© 2023 NEXTRAN CORPORATION. ALL RIGHTS RESERVED. …' ),
	);
}
