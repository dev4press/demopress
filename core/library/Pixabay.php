<?php

namespace Dev4Press\Plugin\DemoPress\Library;

use Dev4Press\Plugin\DemoPress\Base\Library;
use Dev4Press\v56\Service\Media\Pixabay\Query;
use WP_Error;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Pixabay extends Library {
	private $_object;
	private $_words = array( 'red', 'blue', 'green', 'purple', 'black', 'orange', 'yellow', 'gray' );
	private $_cache = array();

	public function __construct() {
		$this->_object = Query::instance( demopress_settings()->get( 'pixabay_api_key' ) );

		shuffle( $this->_words );
	}

	public function image( $args = array() ) {
		$defaults = array(
			'size'        => 'large',
			'image_type'  => 'photo',
			'q'           => '',
			'orientation' => '',
			'colors'      => '',
			'category'    => '',
			'per_page'    => 200
		);

		$args = wp_parse_args( $args, $defaults );

		$size = $args['size'];
		unset( $args['size'] );

		$words = explode( ',', strtolower( $args['q'] ) );
		$words = array_map( 'trim', $words );
		$words = array_merge( $words, $this->_words );
		$words = array_unique( $words );

		foreach ( $words as $word ) {
			$images = $this->find_images( $word, $args );

			if ( is_wp_error( $images ) ) {
				return $images;
			}

			foreach ( $images as $image ) {
				$slug = 'pixabay-' . $image->slug . '-' . $image->id;

				if ( in_array( $slug, $this->_cache, true ) || demopress_db()->check_if_image_exists( $slug ) ) {
					continue;
				}

				$selected = $image->by_name( $size );
				$this->_cache[] = $slug;

				return array(
					'url'  => $selected->url,
					'data' => array(
						'slug'  => $slug,
						'name'  => $slug . '.' . $image->extension,
						'title' => $image->name
					)
				);
			}
		}

		return new WP_Error( 'image_failed', __( "No unused Pixabay images found.", "demopress" ) );
	}

	private function find_images( $query, $args ) {
		$args['q'] = $query;

		$images = $this->_object->images( $args );

		if ( is_wp_error( $images ) ) {
			return $images;
		}

		shuffle( $images->results );

		return $images->results;
	}
}