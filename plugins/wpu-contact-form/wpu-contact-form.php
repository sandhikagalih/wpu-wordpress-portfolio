<?php
/**
 * Plugin Name: WPU Contact Form
 * Description: Form kontak sederhana via shortcode [wpu_contact_form], mengirim pesan ke admin lewat wp_mail() dan menyimpannya ke database (menu "Pesan Masuk") menggunakan AJAX (tanpa reload halaman).
 * Version: 1.1.2
 * Author: Sandhika Galih
 * Author URI: https://github.com/sandhikagalih
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wpu-contact-form
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Akses langsung tidak diizinkan.
}

define( 'WPU_CF_VERSION', '1.1.2' );
define( 'WPU_CF_DB_VERSION', '1.0' );
define( 'WPU_CF_URL', plugin_dir_url( __FILE__ ) );
define( 'WPU_CF_PATH', plugin_dir_path( __FILE__ ) );

require_once WPU_CF_PATH . 'includes/admin-page.php';

/**
 * Buat tabel khusus penyimpanan pesan saat plugin diaktifkan.
 */
register_activation_hook( __FILE__, 'wpu_cf_create_table' );

function wpu_cf_create_table() {
	global $wpdb;

	$table_name      = $wpdb->prefix . 'wpu_cf_messages';
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE {$table_name} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		name varchar(191) NOT NULL,
		email varchar(191) NOT NULL,
		message longtext NOT NULL,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id)
	) {$charset_collate};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );

	update_option( 'wpu_cf_db_version', WPU_CF_DB_VERSION );
}

/**
 * Jaga-jaga: pastikan tabel tetap ada jika plugin diperbarui tanpa reaktivasi.
 */
add_action( 'plugins_loaded', 'wpu_cf_maybe_upgrade_table' );

function wpu_cf_maybe_upgrade_table() {
	if ( get_option( 'wpu_cf_db_version' ) !== WPU_CF_DB_VERSION ) {
		wpu_cf_create_table();
	}
}

/**
 * Halaman admin "Pesan Masuk" — hanya untuk pengguna dengan kapabilitas manage_options (admin).
 */
add_action( 'admin_menu', 'wpu_cf_register_admin_menu' );

function wpu_cf_register_admin_menu() {
	add_menu_page(
		__( 'Pesan Masuk', 'wpu-contact-form' ),
		__( 'Pesan Masuk', 'wpu-contact-form' ),
		'manage_options',
		'wpu-cf-messages',
		'wpu_cf_render_admin_page',
		'dashicons-email-alt',
		26
	);
}

/**
 * Daftarkan shortcode.
 */
add_shortcode( 'wpu_contact_form', 'wpu_cf_render_form' );

function wpu_cf_render_form( $atts ) {
	ob_start();
	?>
	<form id="wpu-contact-form" class="wpu-contact-form schematic-card" novalidate>
		<?php wp_nonce_field( 'wpu_cf_nonce', 'wpu_cf_nonce' ); ?>

		<p class="wpu-cf-field">
			<label for="wpu_cf_name"><?php esc_html_e( 'Nama', 'wpu-contact-form' ); ?> <span aria-hidden="true">*</span></label>
			<input type="text" id="wpu_cf_name" name="wpu_cf_name" required>
		</p>

		<p class="wpu-cf-field">
			<label for="wpu_cf_email"><?php esc_html_e( 'Email', 'wpu-contact-form' ); ?> <span aria-hidden="true">*</span></label>
			<input type="email" id="wpu_cf_email" name="wpu_cf_email" required>
		</p>

		<p class="wpu-cf-field">
			<label for="wpu_cf_message"><?php esc_html_e( 'Pesan', 'wpu-contact-form' ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="wpu_cf_message" name="wpu_cf_message" rows="5" required></textarea>
		</p>

		<!-- Honeypot anti-spam: kolom tersembunyi, hanya bot yang akan mengisinya. -->
		<p class="wpu-cf-field wpu-cf-honeypot" aria-hidden="true">
			<label for="wpu_cf_website"><?php esc_html_e( 'Website', 'wpu-contact-form' ); ?></label>
			<input type="text" id="wpu_cf_website" name="wpu_cf_website" tabindex="-1" autocomplete="off">
		</p>

		<p class="wpu-cf-field wpu-cf-submit">
			<button type="submit" id="wpu_cf_submit"><?php esc_html_e( 'Kirim', 'wpu-contact-form' ); ?></button>
		</p>

		<div id="wpu-cf-response" class="wpu-cf-response" role="status" aria-live="polite"></div>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * Muat CSS & JS hanya di halaman yang memuat shortcode-nya.
 */
add_action( 'wp_enqueue_scripts', 'wpu_cf_enqueue_assets' );

function wpu_cf_enqueue_assets() {
	if ( ! is_singular() || ! has_shortcode( get_post()->post_content, 'wpu_contact_form' ) ) {
		return;
	}

	wp_enqueue_style( 'wpu-contact-form', WPU_CF_URL . 'assets/css/wpu-contact-form.css', array(), WPU_CF_VERSION );

	wp_enqueue_script( 'wpu-contact-form', WPU_CF_URL . 'assets/js/wpu-contact-form.js', array(), WPU_CF_VERSION, true );

	wp_localize_script(
		'wpu-contact-form',
		'wpuContactForm',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'i18n'    => array(
				'sending'       => __( 'Mengirim...', 'wpu-contact-form' ),
				'submit'        => __( 'Kirim', 'wpu-contact-form' ),
				'generic_error' => __( 'Terjadi kesalahan, silakan coba lagi.', 'wpu-contact-form' ),
			),
		)
	);
}

/**
 * Handler AJAX: dilayani untuk pengguna login maupun tamu.
 */
add_action( 'wp_ajax_wpu_cf_submit', 'wpu_cf_handle_submit' );
add_action( 'wp_ajax_nopriv_wpu_cf_submit', 'wpu_cf_handle_submit' );

function wpu_cf_handle_submit() {
	check_ajax_referer( 'wpu_cf_nonce', 'nonce' );

	// Honeypot: jika terisi, kemungkinan besar bot. Pura-pura sukses agar bot tidak tahu.
	if ( ! empty( $_POST['wpu_cf_website'] ) ) {
		wp_send_json_success( array( 'message' => __( 'Terima kasih, pesan Anda telah terkirim.', 'wpu-contact-form' ) ) );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$errors = array();

	if ( '' === $name ) {
		$errors[] = __( 'Nama wajib diisi.', 'wpu-contact-form' );
	}

	if ( '' === $email || ! is_email( $email ) ) {
		$errors[] = __( 'Email tidak valid.', 'wpu-contact-form' );
	}

	if ( '' === $message ) {
		$errors[] = __( 'Pesan wajib diisi.', 'wpu-contact-form' );
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error( array( 'message' => implode( ' ', $errors ) ), 400 );
	}

	// Simpan ke database dulu, supaya pesan tidak hilang meski pengiriman email gagal.
	global $wpdb;

	$inserted = $wpdb->insert(
		$wpdb->prefix . 'wpu_cf_messages',
		array(
			'name'       => $name,
			'email'      => $email,
			'message'    => $message,
			'created_at' => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s' )
	);

	if ( false === $inserted ) {
		wp_send_json_error(
			array( 'message' => __( 'Gagal menyimpan pesan. Silakan coba lagi nanti.', 'wpu-contact-form' ) ),
			500
		);
	}

	$admin_email = get_option( 'admin_email' );
	$site_name   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	$subject = sprintf(
		/* translators: 1: site name, 2: sender name */
		__( '[%1$s] Pesan baru dari %2$s', 'wpu-contact-form' ),
		$site_name,
		$name
	);

	$body  = __( 'Anda menerima pesan baru melalui form kontak:', 'wpu-contact-form' ) . "\r\n\r\n";
	$body .= __( 'Nama', 'wpu-contact-form' ) . ': ' . $name . "\r\n";
	$body .= __( 'Email', 'wpu-contact-form' ) . ': ' . $email . "\r\n\r\n";
	$body .= __( 'Pesan', 'wpu-contact-form' ) . ':' . "\r\n" . $message . "\r\n";

	$headers   = array( 'Content-Type: text/plain; charset=UTF-8' );
	$headers[] = sprintf( 'Reply-To: %1$s <%2$s>', $name, $email );

	// Email cuma notifikasi. Pesannya udah kesimpen di menu "Pesan Masuk",
	// jadi pengunjung tetap dapat pesan sukses walau email gagal terkirim.
	// Detail galat nggak ditampilkan ke pengunjung, cukup dicatat di log.
	$sent = wp_mail( $admin_email, $subject, $body, $headers );

	if ( ! $sent && defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
		error_log( 'WPU Contact Form: pesan tersimpan, tetapi notifikasi email gagal dikirim.' );
	}

	wp_send_json_success( array( 'message' => __( 'Terima kasih, pesan Anda telah terkirim.', 'wpu-contact-form' ) ) );
}
