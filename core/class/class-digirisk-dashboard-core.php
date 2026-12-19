<?php
/**
 * La classe principale de l'application.
 *
 * @package DigiRisk_Dashboard
 *
 * @since 0.1.0
 * @version 0.2.0
 */

namespace digirisk_dashboard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Appelle la vue permettant d'afficher la navigation
 */
class Class_Digirisk_Dashboard_Core extends \eoxia\Singleton_Util {

	public $menu = array();

	/**
	 * Le constructeur
	 *
	 * @since 0.1.0
	 */
	protected function construct() {
		$menu_def = array(
			'digirisk-dashboard-sites' => array(
				'link'  => admin_url( 'admin.php?page=digirisk-dashboard-sites' ),
				'title' => __( 'Sites', 'digirisk' ),
				'class' => '',
			),
			'digirisk-dashboard-add' => array(
				'link'  => admin_url( 'admin.php?page=digirisk-dashboard-add' ),
				'title' => __( 'Add Site', 'digirisk' ),
				'class' => '',
			),
			'digirisk-dashboard-duer' => array(
				'link'  => admin_url( 'admin.php?page=digirisk-dashboard-duer' ),
				'title' => __( 'DUER', 'digirisk' ),
				'class' => '',
			),
			'digirisk-dashboard-model' => array(
				'link'  => admin_url( 'admin.php?page=digirisk-dashboard-model' ),
				'title' => __( 'ODT Model', 'digirisk' ),
				'class' => '',
			),
		);

		$this->menu = apply_filters( 'digi_nav_items', $menu_def );

		$menu_bottom_def = array(
			'digirisk' => array(
				'link'  => admin_url( 'admin.php?page=digirisk-welcome' ),
				'title' => __( 'Go to DigiRisk', 'digirisk' ),
				'class' => 'item-bottom',
				'right' => '',
			),
			'back-to-wp' => array(
				'link'  => admin_url( 'index.php' ),
				'title' => __( 'Go to WP Admin', 'digirisk' ),
				'class' => 'item-bottom',
				'right' => '',
			),
		);

		$this->menu_bottom = apply_filters( 'digi_nav_items_bottom', $menu_bottom_def );

	}

	public function display_header() {
		$current_user = wp_get_current_user();
		$link         = '';

		if ( class_exists( 'user_switching' ) ) {
			$old_user = \user_switching::get_old_user();
			if ( !empty( $old_user ) ) {
				$link = add_query_arg(
					array(
						'redirect_to' => urlencode( \user_switching::current_url() ),
					), \user_switching::switch_back_url( $old_user ) );
			}
		}

		if ( defined( 'PLUGIN_DIGIRISK_PATH' ) && file_exists( PLUGIN_DIGIRISK_PATH . '/core/view/main-header.view.php' ) ) {
			require PLUGIN_DIGIRISK_PATH . '/core/view/main-header.view.php';
		}
	}

	/**
	 * Affichage de la page du menu "Digirisk Dashboard".
	 *
	 * @since 0.2.0
	 */
	public function display_page() {
		require_once \eoxia\Config_Util::$init['digirisk_dashboard']->core->path . 'view/main-page.view.php';
	}

	/**
	 * Affiches la vue pour mêttre à jour les données de DigiRisk dans le réseau.
	 *
	 * @since 0.1.0
	 */
	public function display_network() {
		$url = '';

		if ( is_multisite() && ! empty( \eoxia\Config_Util::$init['digirisk'] ) ) {
			$version = (int) str_replace( '.', '', \eoxia\Config_Util::$init['digirisk']->version );
			if ( 3 === strlen( (string) $version ) ) {
				$version *= 10;
			}

			$sites = get_sites();

			if ( ! empty( $sites ) ) {
				foreach ( $sites as $site ) {
					switch_to_blog( $site->blog_id );

					$digirisk_core       = get_option( \eoxia\Config_Util::$init['digirisk']->core_option );
					$last_update_version = get_option( '_digirisk_last_update_version', true );

					if ( (int) $version > (int) $last_update_version && ! empty( $digirisk_core['installed'] ) ) {
						delete_option( \eoxia\Config_Util::$init['digirisk']->key_waiting_updates );
						$url = admin_url( 'admin.php?page=digirisk-update' );
						restore_current_blog();
						break;
					}

					restore_current_blog();
				}
			}
		}

		if ( ! empty( $url ) ) {
			echo '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Lancer la MAJ', 'digirisk-dashboard' ) . '</a>';
		} else {
			echo '<p>' . esc_html__( 'Tous les sites DigiRisk sont déjà à jour.', 'digirisk-dashboard' ) . '</p>';
		}
	}
}

new Class_Digirisk_Dashboard_Core();
