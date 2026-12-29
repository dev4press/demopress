<?php

use Dev4Press\v56\Core\Quick\KSES;
use function Dev4Press\v56\Functions\panel;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

?>
<div class="d4p-about-minor">
    <h3><?php esc_html_e( "Maintenance and Security Releases", "demopress" ); ?></h3>
    <p>
        <strong><?php esc_html_e( "Version", "demopress" ); ?> <span>3.0.1</span></strong> &minus;
        Updated library. Few fixes.
    </p>
    <p>
		<?php

		/* translators: Changelog subpanel information. %s: Subpanel URL. */
		echo KSES::standard( sprintf( __( 'For more information, see <a href=\'%s\'>the changelog</a>.', 'coreactivity' ), esc_url( panel()->a()->panel_url( 'about', 'changelog' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		?>
    </p>
</div>
