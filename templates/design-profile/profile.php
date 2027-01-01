<?php
/**
 * The template for displaying the MyStyle Design Profile page content.
 *
 * NOTE: THIS FILE IS NOT YET THEMEABLE.
 *
 * @package MyStyle
 * @since 1.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div id="mystyle-design-profile-wrapper" class="woocommerce">
	<?php if ( ( ( 0 !== $design->get_user_id() ) && ( get_current_user_id() === $design->get_user_id() ) ) || ( current_user_can( 'administrator' ) ) ) : ?>
	<a id="ms-edit-title-form-show" href="#">Edit Title</a>
	<div id="ms-edit-title-form" style="display:none;">
		<form method="post" id="ms-edit-title-form">
			<input type="text" name="ms_title" value="<?php echo ( ( ! empty( $design->get_title() ) ) ? esc_attr( $design->get_title() ) : ( 'Design ' . esc_attr( $design->get_design_id() ) ) ); ?>" />
			<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'mystyle_design_edit_nonce' ) ); ?>" />
			<input type="submit" class="button" value="Save Title" />
		</form>
	</div>
	<?php endif; ?>
	<ul class="mystyle-button-group mystyle-design-nav">
		<?php if ( ! empty( $previous_design_url ) ) { ?>
			<li><a href="<?php echo esc_attr( $previous_design_url ); ?>">&larr;</a></li>
		<?php } else { ?>
			<li>&nbsp;</li>
		<?php } ?>
		<li><a href="<?php echo esc_attr( MyStyle_Design_Profile_Page::get_index_url() ); ?>">&uarr;</a></li>
		<?php if ( ! empty( $next_design_url ) ) { ?>
			<li><a href="<?php echo esc_attr( $next_design_url ); ?>">&rarr;</a></li>
		<?php } else { ?>
			<li>&nbsp;</li>
		<?php } ?>
	</ul>
	     <?php
	$options = get_option(MYSTYLE_OPTIONS_NAME, array()); // Get WP Options table Key of this option.
	$product_phrase = (array_key_exists('alternate_design_tag_collection_title', $options)) ? $options['alternate_design_tag_collection_title'] : '';
	?>
	<img id="mystyle-design-profile-img" alt="<?php echo esc_attr('Design ' . $design->get_design_id() .' '. $product_phrase); ?>" class="skip-lazy" src="<?php echo esc_url($design->mystyle_design_Url( 'web' )); ?>" />
	<ul class="mystyle-button-group">
		<li>
			<form enctype="multipart/form-data" method="post" action="<?php echo esc_attr( get_permalink( $design->get_product_id() ) ); ?>">
				<?php
				// If we have the cart_data (older versions of the plugin don't)
				// throw it all into hidden fields.
				if ( null !== $design->get_cart_data_array() ) {
					foreach ( $design->get_cart_data_array() as $key => $value ) {
						if( $key != 'customize') {
							echo '<input type="hidden" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" />';
						}
					}
				} else {
					// If we don't have the cart data just use the product_id
					// and a quantity of 1.
					echo '<input type="hidden" name="add-to-cart" value="' . esc_attr( $design->get_product_id() ) . '" />';
					echo '<input type="hidden" name="quantity" value="1" />';
				}
				?>
				<input type="hidden" name="design_id" value="<?php echo esc_attr( $design->get_design_id() ); ?>" />
				<?php if ( $show_add_to_cart_button ) { ?>
					<button type="submit" class="button">Add to Cart</a>
				<?php } ?>
			</form>
		</li>
		<li><a rel="nofollow" href="<?php echo esc_attr( $design->get_reload_url() ); ?>" class="button">Customize</a></li>
		<li><a rel="nofollow" href="<?php echo esc_attr( $design->get_scratch_url() ); ?>" class="button">Design from scratch</a></li>
		<?php do_action( 'mystyle_wp_custom_product_designer_profile_actions', $design ) ; ?>
	</ul>

	<div class="product_description">
		<h2 class='linked_title'>
			<a href="<?php echo esc_attr( $product->get_permalink() ); ?>">
				<?php echo 'Custom ' . esc_html( $product->get_title() ); ?>
			</a>
		</h2>
		<div class='linked_desc'>
			<?php echo ( $product->get_description() ) ?: 'No description.'; ?>
		</div>
		<?php if ( $author ) : ?>
			<?php 
			//check to see if display name contains an email address
			if (filter_var($author->display_name, FILTER_VALIDATE_EMAIL)) {
				//display the first initial and last name
				$author_name = substr($author->first_name, 0, 1) . '. ' . substr($author->last_name, 0, 3) ;
			} 
			else {
				$author_name = esc_html( $author->display_name ) ;
			}
			?>
		<div class="linked_user">
			Designer: <a
				href="<?php echo esc_url( MyStyle_Author_Designs_Page::get_author_url( $author ) ); ?>"
				title="<?php echo ( ( is_string( $author ) ) ? 'Anonymous User' : esc_attr( $author_name ) ); ?> Designs"
				><?php echo ( ( is_string( $author ) ) ? 'Anonymous User' : esc_html( $author_name ) ); ?></a>
		</div>
		<?php endif; ?>
		<?php if( $design->get_access() == MyStyle_Access::ACCESS_RESTRICTED ) : ?>
			<div class="design-access-notice">
				<p>This design is RESTRICTED, only admins can see it.</p>
			</div>
		<?php endif; ?>
		<?php 
		if ( 
			( MyStyle_DesignManager::is_user_design_owner( $user_id, $design->get_design_id() ) ) //design owner
			|| ( current_user_can( 'edit_posts' ) ) //site editor
			|| ( current_user_can( 'manage_woocommerce' ) ) //store manager
			|| ( current_user_can( 'print_url_write' ) ) //mystyle cs user
			|| ( current_user_can( 'administrator' ) ) //administrator
		) : ?>
			
			<div class="design-manager-menu">
				<br/>
				<strong>Change the design access level</strong>
				<form action="#" class="form-change-design-access" method="post">
					<select name="design_access" class="select short">
						<option value="0" <?php echo ( 0 === $design->get_access() ) ? 'selected="selected"' : ''; ?>>PUBLIC</option>
						<option value="1" <?php echo ( 1 === $design->get_access() ) ? 'selected="selected"' : ''; ?>>PRIVATE</option>
					</select>
					<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mystyle_design_access_change_nonce' ) ); ?>" />
					<input type="hidden" name="design_id" value="<?php echo esc_attr( $design->get_design_id() ); ?>" />
				</form>
                
                <div class="design-tag-collection-toggle-menu">
                    <ul>
                        <li class="selected"><a href="#design-tags">Design Tags</a></li>
                        <li><a href="#design-collections">Design Collections</a></li>
                    </ul>
                </div>
                <div class="edit-design-collections">
					<strong>Add or Edit Design Collections</strong>
					<form method="post">
						<input type="text" class="edit-design-collection-input" name="edit-design-collection" />
						<input type="submit" class="button" value="SAVE COLLECTIONS" />
					</form>
					<div class="design-collection-status"></div>
					<a href="#design-collection-choices" class="design-collection-choices-toggle" role="button" aria-expanded="false" aria-controls="design-collection-choices"><?php esc_html_e( 'Choose from Existing Collections', 'mystyle-custom-product-designer' ); ?></a>
					<div
						id="design-collection-choices"
						class="design-collection-choices"
						data-empty-text="<?php esc_attr_e( 'There are no collections yet.', 'mystyle-custom-product-designer' ); ?>"
						data-error-text="<?php esc_attr_e( 'The collections could not be loaded. Please try again.', 'mystyle-custom-product-designer' ); ?>"
						style="display:none;"
					></div>
				</div>
				<div class="edit-design-tags collections-present">
					<strong>Add or Edit Design Tags</strong>
					<form method="post">
						<input type="text" class="edit-design-tag-input" name="edit-design-tag" />
						<input type="submit" class="button" value="SAVE TAGS" />
					</form>
					<div class="design-tag-status"></div>
				</div>
                <br />
			</div>

			<?php
				if (current_user_can('administrator') || (MyStyle_DesignManager::is_user_design_owner($user_id, $design->get_design_id()))) :
				?>
					<form method="post" class="delete-design-form">
						<input type="hidden" name="delete_design_nonce" value="<?php echo esc_attr(wp_create_nonce('mystyle_delete_design_nonce')); ?>" />
						<input type="hidden" name="design_id" value="<?php echo esc_attr($design->get_design_id()); ?>" />
						<button type="submit" class="button">Delete Design</button>
					</form>
					<br />
				<?php endif; ?>
		<?php else : ?>
			<div class="design-tags">
				Design Tags:
				<?php foreach ( $design_tags as $i => $tag ) : ?>
					<?php
					if ( $i > 0 ) {
						echo ', ';}
					?>
					<a href="<?php echo esc_url( MyStyle_Design_Tag_Page::get_tag_url( $tag['slug'] ) ); ?>" title="<?php echo esc_attr( $tag['name'] ); ?> Design Tags"><?php echo esc_html( $tag['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
			<div class="design-collection">
				Design Collections:
				<?php foreach ( $design_collections  as $i => $tag ) : ?>
					<?php
					if ( $i > 0 ) {
						echo ', ';}
					?>
					<a href="<?php echo esc_url( MyStyle_Design_Collection_Page::get_collection_url( $tag['slug'] ) ); ?>" title="<?php echo esc_attr( $tag['name'] ); ?> Design Tags"><?php echo esc_html( $tag['name'] ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php do_action( 'mystyle_design_profile_description_after', array( $design ) ); ?>
	</div>
<?php if ( 'disabled' !== $product_menu_type ) { ?>
	<div class="customize_products <?php echo esc_attr( $product_menu_type ); ?>">
		<h2>Load design on another product:</h2>
		<?php
		$out = MyStyle_Design_Profile_Page::get_instance()->get_product_list_html();

		if ( strlen( $out ) < 50 ) {
			$out = '<p>Sorry, no products are currently available for customization.</p>';
		}

		echo $out; // phpcs:ignore WordPress.XSS.EscapeOutput
		?>
	</div>
	<?php
}
?>
</div>
