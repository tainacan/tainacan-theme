<?php
/**
 * Search form template.
 *
 * @package tainacan-interface
 */

?>
<form role="search" method="post" name="tainacan-search-form" class="search-form" onsubmit="return onTainacanSearchSubmit()" style="margin-block-end: 0px;">
	<div class="tt2-search">
		<label class="screen-reader-text" for="tainacan-search"><?php esc_html_e( 'Search', 'tainacan-interface' ); ?></label>
		<input class="tt2-search__field" type="search" name="s" placeholder="<?php esc_attr_e( 'Search', 'tainacan-interface' ); ?>" id="tainacan-search">
		<button class="tt2-search__submit tt2-icon-button" type="submit" aria-label="<?php esc_attr_e( 'Search', 'tainacan-interface' ); ?>">
			<span class="tainacan-icon tainacan-icon-search" aria-hidden="true"></span>
		</button>
	</div>
	<?php if ( defined( 'TAINACAN_VERSION' ) ) : ?>
		<div class="search-controls" <?php echo ( get_theme_mod( 'tainacan_search_on_items', false ) || get_theme_mod( 'tainacan_search_on_collections', false ) || get_theme_mod( 'tainacan_search_on_posts', false ) ) ? '' : 'style="display:none;visibility:hidden;"'; ?>>

			<label for="search-global">
				<input
					type="radio" 
					value="global" 
					name="archive"
					<?php
					if ( 'global' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) {
						echo 'checked="checked"';}
					?>
					id="search-global">
				<?php echo esc_html( get_theme_mod( 'tainacan_search_global_label', __( 'Global', 'tainacan-interface' ) ) ); ?>
			</label>

			<?php if ( get_theme_mod( 'tainacan_search_on_posts', false ) || 'posts' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) : ?>
				<label for="search-on-posts">
					<input
						type="radio" 
						value="posts" 
						name="archive"
						<?php
						if ( 'posts' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) {
							echo 'checked="checked"';}
						?>
						id="search-on-posts">
					<?php echo esc_html( get_theme_mod( 'tainacan_search_on_posts_label', __( 'Posts', 'tainacan-interface' ) ) ); ?>
				</label>

				<?php
			endif;
			if ( get_theme_mod( 'tainacan_search_on_pages', false ) || 'pages' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) :
				?>
				
				<label for="search-on-pages">
					<input
						type="radio" 
						value="pages" 
						name="archive"
						<?php
						if ( 'pages' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) {
							echo 'checked="checked"';}
						?>
						id="search-on-pages">
					<?php echo esc_html( get_theme_mod( 'tainacan_search_on_pages_label', __( 'Pages', 'tainacan-interface' ) ) ); ?>
				</label>
	
				<?php
			endif;
			if ( get_theme_mod( 'tainacan_search_on_items', false ) || 'tainacan-items' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) :
				?>
				
				<label for="search-on-items">
					<input
						type="radio" 
						value="tainacan-items" 
						name="archive"
						<?php
						if ( 'tainacan-items' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) {
							echo 'checked="checked"';}
						?>
						id="search-on-items">
					<?php echo esc_html( get_theme_mod( 'tainacan_search_on_items_label', __( 'Items', 'tainacan-interface' ) ) ); ?>
				</label>

				<?php
			endif;
			if ( get_theme_mod( 'tainacan_search_on_collections', false ) || 'tainacan-collections' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) :
				?>

				<label for="search-on-collections">
					<input
						type="radio" 
						value="tainacan-collections" 
						name="archive"
						<?php
						if ( 'tainacan-collections' === (string) get_theme_mod( 'tainacan_search_default_option', 'global' ) ) {
							echo 'checked="checked"';}
						?>
						id="search-on-collections">
					<?php echo esc_html( get_theme_mod( 'tainacan_search_on_collections_label', __( 'Collections', 'tainacan-interface' ) ) ); ?>
				</label>

			<?php endif; ?>
		</div>
	<?php endif; ?>
</form>
