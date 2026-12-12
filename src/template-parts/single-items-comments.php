<?php
/**
 * Comments section of a single Tainacan item.
 *
 * @package tainacan-interface
 */

?>
<?php if ( comments_open() || get_comments_number() ) : ?>
	<div class="tainacan-single-post tt2-comments-wrap">
		<?php comments_template(); ?>
	</div>
<?php endif; ?>
