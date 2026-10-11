<?php
/**
 * PhotoShelter v3 Media DataSource.
 *
 * @package photoshelter-importer
 */

namespace PhotoShelter\Importer\APIv3\Media;

use PhotoShelter\Importer\APIv3\RemoteSource;

/**
 * Class DataSource
 */
class DataSource extends RemoteSource {

	/**
	 * Download an image's original file through the v3 member endpoint.
	 *
	 * @param array $args Array of arguments.
	 *
	 * @return array|\WP_Error Array on success, \WP_Error on failure.
	 * @since 1.6.1
	 */
	public function download_image( $args = array() ) {
		$default_args = array(
			'media_id' => '',
		);

		$args = array_filter( wp_parse_args( $args, $default_args ) );

		$required_args = array(
			'media_id' => 1,
		);

		$missing_required_fields = array_diff_key( $required_args, $args );

		if ( count( $missing_required_fields ) ) {
			return new \WP_Error(
				'photoshelter-importer-api-v3-media-download-missing-fields',
				sprintf(
					/* translators: %1$s: list of required fields */
					__( 'Media\download_image() is missing the following required fields: %1$s', 'photoshelter-importer' ),
					implode( ', ', array_keys( $missing_required_fields ) )
				)
			);
		}

		return $this->api_request_get(
			sprintf( 'mem/image/%s/download', $args['media_id'] )
		);
	}
}
