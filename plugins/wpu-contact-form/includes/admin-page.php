<?php
/**
 * Halaman admin "Pesan Masuk".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wpu_cf_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'wpu-contact-form' ) );
	}

	require_once WPU_CF_PATH . 'includes/class-wpu-cf-messages-table.php';

	$table = new WPU_CF_Messages_Table();
	$table->prepare_items();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Pesan Masuk', 'wpu-contact-form' ); ?></h1>
		<p><?php esc_html_e( 'Daftar pesan yang dikirim melalui form kontak [wpu_contact_form].', 'wpu-contact-form' ); ?></p>
		<form method="get">
			<input type="hidden" name="page" value="<?php echo esc_attr( isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'wpu-cf-messages' ); ?>">
			<?php $table->display(); ?>
		</form>
	</div>
	<?php
}
