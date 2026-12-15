<?php
/**
 * WP_List_Table untuk menampilkan pesan masuk di halaman admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class WPU_CF_Messages_Table extends WP_List_Table {

	public function __construct() {
		parent::__construct(
			array(
				'singular' => 'pesan',
				'plural'   => 'pesan',
				'ajax'     => false,
			)
		);
	}

	public function get_columns() {
		return array(
			'name'       => __( 'Nama', 'wpu-contact-form' ),
			'email'      => __( 'Email', 'wpu-contact-form' ),
			'message'    => __( 'Pesan', 'wpu-contact-form' ),
			'created_at' => __( 'Tanggal Kirim', 'wpu-contact-form' ),
		);
	}

	protected function column_default( $item, $column_name ) {
		switch ( $column_name ) {
			case 'name':
				return esc_html( $item->name );
			case 'email':
				return esc_html( $item->email );
			case 'message':
				return wp_kses_post( nl2br( esc_html( $item->message ) ) );
			case 'created_at':
				$timestamp = strtotime( $item->created_at );
				return esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), $timestamp ) );
			default:
				return '';
		}
	}

	public function no_items() {
		esc_html_e( 'Belum ada pesan masuk.', 'wpu-contact-form' );
	}

	protected function get_sortable_columns() {
		return array(
			'name'       => array( 'name', false ),
			'created_at' => array( 'created_at', true ),
		);
	}

	public function prepare_items() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'wpu_cf_messages';

		$this->_column_headers = array( $this->get_columns(), array(), $this->get_sortable_columns() );

		$per_page     = 20;
		$current_page = $this->get_pagenum();

		$orderby = ! empty( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : 'created_at';
		$order   = ! empty( $_GET['order'] ) && 'asc' === strtolower( sanitize_key( wp_unslash( $_GET['order'] ) ) ) ? 'ASC' : 'DESC';

		$allowed_orderby = array( 'name', 'created_at' );
		if ( ! in_array( $orderby, $allowed_orderby, true ) ) {
			$orderby = 'created_at';
		}

		$total_items = (int) $wpdb->get_var( "SELECT COUNT(id) FROM {$table_name}" );

		$offset = ( $current_page - 1 ) * $per_page;

		$sql = $wpdb->prepare(
			"SELECT * FROM {$table_name} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d",
			$per_page,
			$offset
		);

		$this->items = $wpdb->get_results( $sql );

		$this->set_pagination_args(
			array(
				'total_items' => $total_items,
				'per_page'    => $per_page,
				'total_pages' => ceil( $total_items / $per_page ),
			)
		);
	}
}
