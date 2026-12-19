<?php
/**
 * La classe principale de l'application.
 *
 * @package DigiRisk_Dashboard
 *
 * @since 0.2.0
 */

namespace digirisk_dashboard;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Appelle la vue permettant d'afficher la navigation
 */
class Request_Util extends \eoxia\Singleton_Util {

	/**
	 * Le constructeur
	 *
	 * @since 0.2.0
	 */
	protected function construct() {}

	/**
	 * Requête POST.
	 *
	 * @since 0.2.0
	 *
	 * @param  string $api_url   L'url a appeller
	 * @param  array $body       Les données du formulaire.
	 * @param  array $auth_basic Les données pour le paramètre auth_basic
	 * @param  string $hash      Le token
	 *
	 * @return array|boolean   Retournes les données de la requête ou false.
	 */
	public static function post( $api_url, $body, $auth_basic = array(), $hash = '' ) {
		set_time_limit(0);

		$data = array();

		if ( ! empty( $hash ) ) {
			$data['hash'] = $hash;
		}

		$data = array_merge( $data, $body );

		$headers = array(
			'Content-Type' => 'application/json',
		);

		if ( ! empty( $auth_basic ) && ! empty( $auth_basic['auth_user'] ) && ! empty( $auth_basic['auth_password'] ) ) {
			$headers['Authorization'] = 'Basic ' . base64_encode( $auth_basic['auth_user'] . ':' . $auth_basic['auth_password'] );
		}

		if ( ! wp_http_validate_url( $api_url ) ) {
			return false;
		}

		$data_request = array(
			'method'   => 'POST',
			'headers'  => $headers,
			'sslverify' => apply_filters( 'digirisk_dashboard_sslverify', true ),
			'blocking'  => true,
			'body'      => wp_json_encode( $data ),
		);

		$request = wp_remote_post( $api_url, $data_request );

		if ( ! is_wp_error( $request ) ) {
			if ( $request['response']['code'] == 200 ) {
				$response = json_decode( $request['body'] );
				return $response;
			} else {
				return $request;
			}
		} else {
			return $request;
		}

		return false;
	}

	/**
	 * Requête GET.
	 * @param  string $api_url L'url a appeller
	 * @param  string $hash    Le token
	 *
	 * @return array|boolean   Retournes les données de la requête ou false.
	 */
	public static function get( $api_url, $hash ) {
		$api_url = add_query_arg( 'hash', rawurlencode( (string) $hash ), $api_url );

		if ( ! wp_http_validate_url( $api_url ) ) {
			return false;
		}

		$request = wp_remote_get( $api_url );

		if ( ! is_wp_error( $request ) ) {
			if ( $request['response']['code'] == 200 ) {
				$response = json_decode( $request['body'] );
				return $response;
			}
		}

		return false;
	}
}

new Request_Util();
