<?php
/**
 * PhotoShelter v3 Media Client.
 *
 * @package photoshelter-importer
 */

namespace PhotoShelter\Importer\APIv3\Media;

use PhotoShelter\Importer\APIv3\ClientRemote;

/**
 * Class Client
 */
class Client extends ClientRemote {
	/**
	 * Download an image's original file.
	 *
	 * @param array $args Array of arguments.
	 *
	 * @return string|\WP_Error File contents on success, \WP_Error on failure.
	 * @since 1.6.1
	 */
	public function download_image( $args = array() ) {
		$response = $this->get_data_source()->download_image( $args );

		if ( true === is_wp_error( $response ) ) {
			return $response;
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		$response_body = wp_remote_retrieve_body( $response );

		if ( 200 === $response_code ) {
			return $response_body;
		}

		// v3 error messages may be strings or arrays, so keep the raw body
		// rather than going through handle_response().
		return new \WP_Error(
			'photoshelter-api-v3-bad-response',
			sprintf(
				/* translators: %1$d: Numeric HTTP status code (e.g. 400, 403, 500, etc.), %2$s Error message, if any. */
				__( 'Bad response from API (%1$d): %2$s', 'photoshelter-importer' ),
				$response_code,
				substr( $response_body, 0, 200 )
			),
			$response_body
		);
	}
}
