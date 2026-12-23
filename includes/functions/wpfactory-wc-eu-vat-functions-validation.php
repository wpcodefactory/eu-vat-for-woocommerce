<?php
/**
 * EU VAT for WooCommerce - Functions - Validation
 *
 * @version 4.8.4
 * @since   1.0.0
 *
 * @author  WPFactory
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wpfactory_wc_eu_vat_extract_country' ) ) {
	/**
	 * wpfactory_wc_eu_vat_extract_country.
	 *
	 * @version 4.7.0
	 * @since   4.3.8
	 */
	function wpfactory_wc_eu_vat_extract_country( $full_vat_number ) {
		return (
			(
				(
					strlen( $full_vat_number ) > 3 &&
					( $country = substr( $full_vat_number, 0, 3 ) ) &&
					'CHE' === $country // Switzerland
				) ||
				(
					strlen( $full_vat_number ) > 2 &&
					( $country = substr( $full_vat_number, 0, 2 ) ) &&
					ctype_alpha( $country )
				)
			) ?
			$country :
			false
		);
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_match_billing_country' ) ) {
	/**
	 * Match billing country by VAT ID country.
	 *
	 * @version 4.7.0
	 * @since   4.3.8
	 */
	function wpfactory_wc_eu_vat_match_billing_country( $vat_id_country ) {
		switch ( $vat_id_country ) {
			case 'EL':
				return 'GR';
			case 'CHE':
				return 'CH';
			default:
				return $vat_id_country;
		}
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_match_vat_id_country' ) ) {
	/**
	 * Match VAT ID country by billing country.
	 *
	 * @version 4.7.0
	 * @since   4.3.8
	 */
	function wpfactory_wc_eu_vat_match_vat_id_country( $billing_country ) {
		switch ( $billing_country ) {
			case 'GR':
				return 'EL';
			case 'CH':
				return 'CHE';
			default:
				return $billing_country;
		}
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_parse_vat' ) ) {
	/**
	 * wpfactory_wc_eu_vat_parse_vat.
	 *
	 * @version 4.7.0
	 * @since   1.1.0
	 *
	 * @todo    (v4.2.9) `VAT_NOT_VALID`: better `country` and `number`?
	 * @todo    (dev) `wpfactory_wc_eu_vat_log`: extract ID from `$full_vat_number`?
	 */
	function wpfactory_wc_eu_vat_parse_vat( $full_vat_number, $billing_country ) {

		// Remove non-alphanumeric (spaces, dots and hyphens) symbols
		if ( 'yes' === get_option( 'alg_wc_eu_vat_allow_non_alphanumeric', 'no' ) ) {
			$full_vat_number = str_replace(
				array( '-', '.', ' ' ),
				'',
				$full_vat_number
			);
		}

		// Only letters and digits
		if ( ! preg_match( '/^[a-zA-Z0-9]+$/', $full_vat_number ) ) {
			return array(
				'country'   => '',
				'number'    => '',
				'error_msg' => 'VAT_NOT_VALID',
			);
		}

		// Error msg
		$error_msg = '';

		// To uppercase
		$full_vat_number = strtoupper( $full_vat_number );
		$billing_country = strtoupper( $billing_country );

		// Check
		if ( false !== ( $country = wpfactory_wc_eu_vat_extract_country( $full_vat_number ) ) ) {

			if (
				'no' === get_option( 'alg_wc_eu_vat_check_billing_country_code', 'no' ) ||
				wpfactory_wc_eu_vat_match_billing_country( $country ) == $billing_country
			) {

				// Success
				$number = substr( $full_vat_number, strlen( $country ) );

			} else {

				// Wrong billing country
				wpfactory_wc_eu_vat_debug_log(
					sprintf(
						/* Translators: %s: Billing country. */
						__( 'Error: Country code does not match (%s)', 'eu-vat-for-woocommerce' ),
						$billing_country
					),
					array(
						'Country' => $billing_country,
						'VAT ID'  => $full_vat_number
					)
				);
				$country   = '';
				$number    = '';
				$error_msg = 'WRONG_BILLING_COUNTRY';

			}

		} elseif ( 'yes' === get_option( 'alg_wc_eu_vat_allow_without_country_code', 'no' ) ) {

			// Success (without country code)
			$country = wpfactory_wc_eu_vat_match_vat_id_country( $billing_country );
			$number  = $full_vat_number;

		} else {

			// Error
			$country = '';
			$number  = $full_vat_number;

		}

		// Result
		return array(
			'country'   => $country,
			'number'    => $number,
			'error_msg' => $error_msg,
		);

	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_get_temporary_vies_error_codes' ) ) {
	/**
	 * wpfactory_wc_eu_vat_get_temporary_vies_error_codes.
	 *
	 * @version 4.8.4
	 * @since   4.8.4
	 */
	function wpfactory_wc_eu_vat_get_temporary_vies_error_codes() {
		return array(
			'SERVICE_UNAVAILABLE',
			'MS_UNAVAILABLE',
			'TIMEOUT',
			'VAT_BLOCKED',
			'IP_BLOCKED',
			'GLOBAL_MAX_CONCURRENT_REQ',
			'GLOBAL_MAX_CONCURRENT_REQ_TIME',
			'MS_MAX_CONCURRENT_REQ',
			'MS_MAX_CONCURRENT_REQ_TIME',
		);
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_is_temporary_vies_error' ) ) {
	/**
	 * wpfactory_wc_eu_vat_is_temporary_vies_error.
	 *
	 * @version 4.8.4
	 * @since   4.8.4
	 */
	function wpfactory_wc_eu_vat_is_temporary_vies_error( $error_message ) {
		return in_array(
			strtoupper( trim( (string) $error_message ) ),
			wpfactory_wc_eu_vat_get_temporary_vies_error_codes(),
			true
		);
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_is_vies_error_code' ) ) {
	/**
	 * wpfactory_wc_eu_vat_is_vies_error_code.
	 *
	 * @version 4.8.4
	 * @since   4.8.4
	 */
	function wpfactory_wc_eu_vat_is_vies_error_code( $error_message ) {
		return 1 === preg_match( '/^[A-Z][A-Z0-9_]*$/', strtoupper( trim( (string) $error_message ) ) );
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_validate_vat_no_soap' ) ) {
	/**
	 * wpfactory_wc_eu_vat_validate_vat_no_soap.
	 *
	 * @version 4.8.4
	 * @since   1.0.0
	 *
	 * @return  mixed: bool on successful checking, null otherwise
	 */
	function wpfactory_wc_eu_vat_validate_vat_no_soap( $country_code, $vat_number, $billing_company, $method ) {

		$country_code = strtoupper( $country_code );

		$api_url = apply_filters(
			'alg_wc_eu_vat_validation_no_soap_api_url',
			"https://ec.europa.eu/taxation_customs/vies/rest-api/ms/{$country_code}/vat/{$vat_number}",
			$country_code,
			$vat_number,
			$method
		);

		// Request identifier
		$requester_enabled      = 'yes' === get_option( 'alg_wc_eu_vat_request_identifier', 'no' );
		$requester_country_code = get_option( 'alg_wc_eu_vat_requester_country_code', '' );
		$requester_vat_number   = get_option( 'alg_wc_eu_vat_requester_vat_number', '' );

		if (
			$requester_enabled &&
			'' !== $requester_country_code &&
			'' !== $requester_vat_number
		) {
			$api_url = add_query_arg(
				array(
					'requesterMemberStateCode' => $requester_country_code,
					'requesterNumber'          => $requester_vat_number,
				),
				$api_url
			);
		}

		$log_context = array(
			'Country' => $country_code,
			'VAT ID'  => $vat_number,
			'Method'  => $method,
		);

		switch ( $method ) {
			case 'file_get_contents':
				if ( ini_get( 'allow_url_fopen' ) ) {
					$response = @file_get_contents( $api_url );
				} else {
					wpfactory_wc_eu_vat_debug_log(
						sprintf(
							/* Translators: %s: allow_url_fopen. */
							__( 'Error: %s is disabled', 'eu-vat-for-woocommerce' ),
							'allow_url_fopen'
						),
						$log_context
					);

					return null;
				}
				break;

			default: // 'curl'
				$args = array(
					'timeout'   => apply_filters( 'wpfactory_wc_eu_vat_vat_api_connection_timeout', 10 ),
					'sslverify' => ! apply_filters(
						'alg_wc_eu_vat_validation_curl_disable_ssl',
						false
					),
				);
				$remote_response = wp_remote_get( $api_url, $args );

				if ( is_wp_error( $remote_response ) ) {

					wpfactory_wc_eu_vat_debug_log(
						sprintf(
							/* Translators: %s: Error message. */
							__( 'Error: VIES connection failed (%s)', 'eu-vat-for-woocommerce' ),
							$remote_response->get_error_message()
						),
						$log_context
					);

					wpfactory_wc_eu_vat_session_set(
						'wpfactory_wc_eu_vat_vies_error_message',
						$remote_response->get_error_message()
					);

					return null;
				}
				$response = wp_remote_retrieve_body( $remote_response );
				break;
		}

		// Filter response
		$response = apply_filters(
			'alg_wc_eu_vat_validation_response',
			$response,
			$method,
			$country_code,
			$vat_number
		);

		// No response
		if ( ! $response ) {

			wpfactory_wc_eu_vat_debug_log(
				__( 'Error: VIES No Response', 'eu-vat-for-woocommerce' ),
				$log_context
			);

			wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_vies_error_message', 'NO_RESPONSE' );

			return null;
		}

		// Save response to the variable
		wpfactory_wc_eu_vat()->core->eu_vat_response_data = wp_json_encode( $response, false );

		// Save response to the session
		wpfactory_wc_eu_vat_session_set(
			'wpfactory_wc_eu_vat_response_data',
			wpfactory_wc_eu_vat()->core->eu_vat_response_data
		);

		// Decode response
		$decoded_result = json_decode( $response, true );

		// Non-JSON response
		if ( ! is_array( $decoded_result ) ) {

			wpfactory_wc_eu_vat_debug_log(
				sprintf(
					/* Translators: %s: JSON error message. */
					__( 'Error: VIES returned an invalid response (%s)', 'eu-vat-for-woocommerce' ),
					json_last_error_msg()
				),
				$log_context
			);

			wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_vies_error_message', 'INVALID_RESPONSE' );

			return null;
		}

		// Valid VAT
		if (
			isset( $decoded_result['isValid'] ) &&
			$decoded_result['isValid']
		) {

			$company_name = $decoded_result['name'] ?? '';

			wpfactory_wc_eu_vat_session_set(
				'wpfactory_wc_eu_vat_to_return_company_name',
				$company_name
			);

			// Store result to session
			wpfactory_wc_eu_vat_store_validation_session(
				$country_code,
				$vat_number,
				true,
				$billing_company,
				$decoded_result
			);

			wpfactory_wc_eu_vat_debug_log(
				__( 'Success: VAT ID valid', 'eu-vat-for-woocommerce' ),
				$log_context
			);

			return true;

		}

		$user_error = ! empty( $decoded_result['userError'] ) ? $decoded_result['userError'] : '';

		// VIES service errors
		if (
			'' !== $user_error &&
			wpfactory_wc_eu_vat_is_temporary_vies_error( $user_error )
		) {
			wpfactory_wc_eu_vat_debug_log(
				sprintf(
					/* Translators: %s: Error code. */
					__( 'Error: VIES unavailable (%s)', 'eu-vat-for-woocommerce' ),
					$user_error
				),
				$log_context
			);

			wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_vies_error_message', $user_error );

			return null;
		}

		wpfactory_wc_eu_vat_debug_log(
			__( 'Error: VAT ID not valid', 'eu-vat-for-woocommerce' ),
			$log_context
		);

		return false;
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_validate_vat_soap' ) ) {
	/**
	 * wpfactory_wc_eu_vat_validate_vat_soap.
	 *
	 * @version 4.8.4
	 * @since   1.0.0
	 *
	 * @return  mixed: bool on successful checking, null otherwise
	 */
	function wpfactory_wc_eu_vat_validate_vat_soap( $country_code, $vat_number, $billing_company ) {
		$log_context = array(
			'Country' => $country_code,
			'VAT ID'  => $vat_number,
			'Method'  => 'soap',
		);

		try {

			// Check if SOAP is available
			if ( ! class_exists( 'SoapClient' ) ) {

				wpfactory_wc_eu_vat_debug_log(
					__( 'Error: SoapClient class does not exist', 'eu-vat-for-woocommerce' ),
					$log_context
				);

				return null;
			}

			// Create SSL context
			$context_options = array(
				'ssl' => array(
					'verify_peer'       => false,
					'verify_peer_name'  => false,
					'allow_self_signed' => true,
				)
			);
			$ssl_context     = stream_context_create( $context_options );

			// Initialize SOAP client
			$client = new SoapClient(
				'https://ec.europa.eu/taxation_customs/vies/checkVatService.wsdl',
				array(
					'exceptions'         => true,
					'stream_context'     => $ssl_context,
					'connection_timeout' => apply_filters( 'wpfactory_wc_eu_vat_soap_connection_timeout', 10 ),
				)
			);

			// Request identifier
			$requester_enabled      = 'yes' === get_option( 'alg_wc_eu_vat_request_identifier', 'no' );
			$requester_country_code = get_option( 'alg_wc_eu_vat_requester_country_code', '' );
			$requester_vat_number   = get_option( 'alg_wc_eu_vat_requester_vat_number', '' );

			if (
				! $requester_enabled ||
				'' === $requester_country_code ||
				'' === $requester_vat_number
			) {

				$respond = $client->checkVat( array(
					'countryCode' => $country_code,
					'vatNumber'   => $vat_number,
				) );

			} else {

				$respond = $client->checkVatApprox( array(
					'countryCode'          => $country_code,
					'vatNumber'            => $vat_number,
					'requesterCountryCode' => $requester_country_code,
					'requesterVatNumber'   => $requester_vat_number,
				) );

				// Copy VAT details
				if (
					isset( $respond->traderName ) &&
					! isset( $respond->name )
				) {
					$respond->name = $respond->traderName;
				}

				if (
					isset( $respond->traderAddress ) &&
					! isset( $respond->address )
				) {
					$respond->address = $respond->traderAddress;
				}

			}

			// Filter response
			$respond = apply_filters(
				'alg_wc_eu_vat_validation_response',
				$respond,
				'soap',
				$country_code,
				$vat_number
			);

			// Save response to the variable
			wpfactory_wc_eu_vat()->core->eu_vat_response_data = $respond;

			// Save response to the session
			wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_response_data', $respond );

			if ( ! isset( $respond->valid ) ) {

				wpfactory_wc_eu_vat_debug_log(
					__( 'Error: Result is not set', 'eu-vat-for-woocommerce' ),
					$log_context
				);

				wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_vies_error_message', 'NO_RESPONSE' );

				return null;
			}

			if ( $respond->valid ) {
				if ( isset( $respond->name ) ) {
					wpfactory_wc_eu_vat_session_set(
						'wpfactory_wc_eu_vat_to_return_company_name',
						wp_kses_post( $respond->name )
					);
				}

				wpfactory_wc_eu_vat_debug_log(
					__( 'Success: VAT ID is valid', 'eu-vat-for-woocommerce' ),
					$log_context
				);
				$result = true;
			} else {
				wpfactory_wc_eu_vat_debug_log(
					__( 'Error: VAT ID not valid', 'eu-vat-for-woocommerce' ),
					$log_context
				);
				$result = null;
			}

			// Store result to session
			wpfactory_wc_eu_vat_store_validation_session(
				$country_code,
				$vat_number,
				$result,
				$billing_company,
				$respond
			);

			return $result;

		} catch ( SoapFault $fault ) {

			$error_message = trim( $fault->getMessage() );

			wpfactory_wc_eu_vat_debug_log(
				sprintf(
					/* Translators: %s: Error message. */
					__( 'Error: SoapFault: %s', 'eu-vat-for-woocommerce' ),
					$error_message
				),
				$log_context
			);

			if (
				wpfactory_wc_eu_vat_is_vies_error_code( $error_message ) &&
				! wpfactory_wc_eu_vat_is_temporary_vies_error( $error_message )
			) {
				return null;
			}

			wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_vies_error_message', $error_message );

			return null;

		} catch ( Exception $exception ) {

			$error_message = trim( $exception->getMessage() );

			wpfactory_wc_eu_vat_debug_log(
				sprintf(
					/* Translators: %s: Error message. */
					__( 'Error: Exception: %s', 'eu-vat-for-woocommerce' ),
					$error_message
				),
				$log_context
			);

			if (
				wpfactory_wc_eu_vat_is_vies_error_code( $error_message ) &&
				! wpfactory_wc_eu_vat_is_temporary_vies_error( $error_message )
			) {
				return null;
			}

			wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_vies_error_message', $error_message );

			return null;
		}
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_validate_vat_with_method' ) ) {
	/**
	 * wpfactory_wc_eu_vat_validate_vat_with_method.
	 *
	 * @version 4.7.0
	 * @since   1.0.0
	 *
	 * @return  mixed: bool on successful checking, null otherwise
	 */
	function wpfactory_wc_eu_vat_validate_vat_with_method( $country_code, $vat_number, $billing_company ) {

		// Get validation methods
		switch ( get_option( 'alg_wc_eu_vat_first_method', 'soap' ) ) {
			case 'curl':
				$methods = array( 'curl', 'file_get_contents', 'soap' );
				break;
			case 'file_get_contents':
				$methods = array( 'file_get_contents', 'curl', 'soap' );
				break;
			default: // 'soap'
				$methods = array( 'soap', 'curl', 'file_get_contents' );
				break;
		}
		$methods         = apply_filters( 'alg_wc_eu_vat_validation_methods', $methods );

		// Validate
		foreach ( $methods as $method ) {
			$result = ( 'soap' === $method ) ?
				wpfactory_wc_eu_vat_validate_vat_soap( $country_code, $vat_number, $billing_company ) :
				wpfactory_wc_eu_vat_validate_vat_no_soap( $country_code, $vat_number, $billing_company, $method );

			if ( null !== $result ) {
				return apply_filters(
					'alg_wc_eu_vat_check_alternative',
					$result,
					$country_code,
					$vat_number,
					$billing_company
				);
			}
		}

		return null;
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_validate_vat' ) ) {
	/**
	 * wpfactory_wc_eu_vat_validate_vat.
	 *
	 * @version 4.7.0
	 * @since   1.0.0
	 *
	 * @return  mixed: bool on successful checking, null otherwise
	 */
	function wpfactory_wc_eu_vat_validate_vat( $country_code, $vat_number, $billing_company = '' ) {

		wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_vies_error_message', null );
		wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_response_data', null );

		wpfactory_wc_eu_vat()->core->vat_details_data     = null;
		wpfactory_wc_eu_vat()->core->eu_vat_response_data = null;

		$billing_company = strtolower( $billing_company );

		// VATSense VAT validation
		if ( in_array( $country_code, array( 'GB', 'AU', 'NO', 'CHE' ) ) ) { // UK, Australia, Norway, Switzerland
			$result = wpfactory_wc_eu_vat_validate_vat_vatsense( $country_code, $vat_number, $billing_company );

			return apply_filters(
				'alg_wc_eu_vat_check_alternative',
				$result,
				$country_code,
				$vat_number,
				$billing_company
			);
		}

		// VIES VAT validation
		$result = wpfactory_wc_eu_vat_validate_vat_with_method( $country_code, $vat_number, $billing_company );

		// Fallback VATSense VAT validation if VIES validation returns null
		$key = apply_filters(
			'alg_wc_eu_vat_vatsense_key',
			get_option( 'alg_wc_eu_vat_vatsense_key', '' )
		);
		if (
			null === $result &&
			'yes' === get_option( 'alg_wc_eu_vat_vatsense_fallback', 'no' ) &&
			! empty( $key )
		) {
			$result = wpfactory_wc_eu_vat_validate_vat_vatsense( $country_code, $vat_number, $billing_company );
		}

		return apply_filters(
			'alg_wc_eu_vat_check_alternative',
			$result,
			$country_code,
			$vat_number,
			$billing_company
		);
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_validate_vat_vatsense' ) ) {
	/**
	 * wpfactory_wc_eu_vat_validate_vat_vatsense.
	 *
	 * E.g.: UK: GB333289454 (BBC STUDIOS PRODUCTIONS LIMITED) (https://www.tax.service.gov.uk/check-vat-number/enter-vat-details)
	 * E.g.: CH: CHE104793742 (CHE-104.793.742) (Microsoft Global Resources GmbH) (https://www.zefix.ch/en/search/entity/welcome)
	 * E.g.: AU: 69074966466 (69 074 966 466) (SUNCORP CORPORATE SERVICES PTY LTD) (https://abr.business.gov.au/)
	 * E.g.: NO: NO975534707 (ROLLS-ROYCE AB) (https://www.brreg.no/en/)
	 *
	 * @version 4.8.4
	 * @since   4.3.2
	 *
	 * @return  mixed: bool on successful checking, null otherwise
	 *
	 * @see     https://vatsense.com/documentation#validate_number
	 *
	 * @todo    (v4.3.2) `wpfactory_wc_eu_vat_store_validation_session()`: `$api_response`!
	 * @todo    (v4.3.2) test: `wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_to_check_company_name', $company_name )`
	 * @todo    (v4.3.2) better log messages
	 */
	function wpfactory_wc_eu_vat_validate_vat_vatsense( $country_code, $vat_number, $billing_company = '' ) {

		$key = apply_filters(
			'alg_wc_eu_vat_vatsense_key',
			get_option( 'alg_wc_eu_vat_vatsense_key', '' )
		);
		if ( ! $key ) {
			wpfactory_wc_eu_vat_debug_log(
				__( 'Error: "VAT Sense" key not set', 'eu-vat-for-woocommerce' ),
				array(
					'Country' => $country_code,
					'VAT ID'  => $vat_number,
				)
			);
			return null;
		}

		$country_code = strtoupper( $country_code );

		$res = wp_remote_get(
			"https://api.vatsense.com/1.0/validate?vat_number={$country_code}{$vat_number}",
			array(
				'timeout' => apply_filters( 'wpfactory_wc_eu_vat_vat_api_connection_timeout', 10 ),
				'headers' => array(
					'Authorization' => 'Basic ' . base64_encode( "user:{$key}" ),
				),
			)
		);

		if ( is_wp_error( $res ) ) {
			wpfactory_wc_eu_vat_debug_log(
				sprintf(
					/* Translators: %s: Error message. */
					__( 'Error: "VAT Sense" connection failed (%s)', 'eu-vat-for-woocommerce' ),
					$res->get_error_message()
				),
				array(
					'Country' => $country_code,
					'VAT ID'  => $vat_number,
				)
			);

			wpfactory_wc_eu_vat_session_set(
				'wpfactory_wc_eu_vat_vies_error_message',
				$res->get_error_message()
			);

			return null;
		}

		if ( ! empty( $res['response']['code'] ) ) {
			switch ( $res['response']['code'] ) {

				case 200:
					if ( ! empty( $res['body'] ) ) {
						$res_body = json_decode( $res['body'], true );
						if ( isset( $res_body['data']['valid'] ) ) {

							if ( empty( $res_body['data']['valid'] ) ) {

								wpfactory_wc_eu_vat_debug_log(
									__( 'Error: VAT ID not valid', 'eu-vat-for-woocommerce' ),
									array(
										'Country' => $country_code,
										'VAT ID'  => $vat_number,
									)
								);
								return false;

							} else {

								// Check company name
								$company_name = ( $res_body['data']['company']['company_name'] ?? false );
								wpfactory_wc_eu_vat_session_set(
									'wpfactory_wc_eu_vat_to_return_company_name',
									$company_name
								);

								// Store result to session
								wpfactory_wc_eu_vat_store_validation_session(
									$country_code,
									$vat_number,
									true,
									$billing_company,
									$res_body['data']
								);

								wpfactory_wc_eu_vat_debug_log(
									__( 'Success: VAT ID valid', 'eu-vat-for-woocommerce' ),
									array(
										'Country' => $country_code,
										'VAT ID'  => $vat_number,
									)
								);

								return true;

							}

						}
					}
					break;

				case 400:
					wpfactory_wc_eu_vat_debug_log(
						sprintf(
							/* Translators: %s: Error message or code. */
							__( 'Error: VAT ID not valid (%s)', 'eu-vat-for-woocommerce' ),
							(
								! empty( $res['response']['message'] ) ?
								$res['response']['message'] :
								'#' . $res['response']['code']
							)
						),
						array(
							'Country' => $country_code,
							'VAT ID'  => $vat_number,
						)
					);
					return false;

				/**
				 * All responses.
				 *
				 * @see https://vatsense.com/documentation#responses
				 *
				 * 200 - OK - Everything worked as expected.
				 * 400 - Bad Request - The request was unacceptable, often due to missing a required parameter.
				 * 401 - Unauthorized - No valid API key provided.
				 * 402 - Request Failed - The parameters were valid but the request failed.
				 * 404 - Not Found - The requested resource doesn't exist.
				 * 409 - Conflict - The request conflicts with another request (perhaps due to using the same idempotent key).
				 * 412 - VIES Service Unavailable - The EU VIES service is temporarily unavailable. Please try again later.
				 * 429 - Too Many Requests - Too many requests hit the API too quickly. We recommend an exponential backoff of your requests.
				 * 500, 502, 503, 504 - Server Errors - Something went wrong on our end. (These are rare.)
				 */

			}
		}

		wpfactory_wc_eu_vat_debug_log(
			__( 'Error: Something went wrong', 'eu-vat-for-woocommerce' ),
			array(
				'Country' => $country_code,
				'VAT ID'  => $vat_number,
			)
		);
		return null;

	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_store_validation_session' ) ) {
	/**
	 * wpfactory_wc_eu_vat_store_validation_session.
	 *
	 * @version 4.7.0
	 * @since   2.9.22
	 *
	 * @return  mixed: array of stored value
	 *
	 * @todo    (dev) store VAT number validation result to reduce request number to VIES
	 */
	function wpfactory_wc_eu_vat_store_validation_session( $country_code, $vat_number, $status, $billing_company = '', $api_response = array() ) {
		$store_array_each = array(
			'country_code'    => $country_code,
			'vat_number'      => $vat_number,
			'billing_company' => $billing_company,
			'status'          => $status,
		);

		wpfactory_wc_eu_vat_response( (array) $api_response, $country_code );

		if ( 'yes' !== get_option( 'alg_wc_eu_vat_reduce_concurrent_request_enable', 'no' ) ) {
			return $store_array_each;
		}

		$validation_saved = wpfactory_wc_eu_vat_session_get( 'wpfactory_wc_eu_vat_validation_storage', array() );

		if ( empty( $validation_saved ) ) {
			$validation_saved = array();
		}

		if ( is_array( $validation_saved ) && isset( $validation_saved[ $vat_number ] ) ) {
			return $store_array_each;
		}

		$validation_saved[ $vat_number ] = $store_array_each;

		wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_validation_storage', $validation_saved );
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_validate_from_session' ) ) {
	/**
	 * wpfactory_wc_eu_vat_validate_from_session.
	 *
	 * @version 4.7.0
	 * @since   2.9.22
	 *
	 * @return  mixed: bool on successful checking, null otherwise
	 *
	 * @todo    (dev) validate vat number from session to reduce request number to VIES
	 */
	function wpfactory_wc_eu_vat_validate_from_session( $country_code, $vat_number, $billing_company = '' ) {
		if ( 'yes' !== get_option( 'alg_wc_eu_vat_reduce_concurrent_request_enable', 'no' ) ) {
			return false;
		}

		$validation_results = wpfactory_wc_eu_vat_session_get( 'wpfactory_wc_eu_vat_validation_storage', array() );
		if (
			! empty( $vat_number ) &&
			! empty( $validation_results ) &&
			is_array( $validation_results ) &&
			isset( $validation_results[ $vat_number ] )
		) {
			if ( '1' == $validation_results[ $vat_number ]['status'] ) {
				return true;
			}
		}

		return false;
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_response' ) ) {
	/**
	 * Processes VAT response data and updates VAT details.
	 *
	 * @version 4.7.0
	 * @since   4.0.0
	 *
	 * @param array $vat_response_data The VAT response data received.
	 * @param string $country_code The country code associated with the VAT response.
	 *
	 * @return void
	 */
	function wpfactory_wc_eu_vat_response( $vat_response_data, $country_code ) {
		$details = array(
			'business_name'    => array(
				'label' => __( 'Business Name', 'eu-vat-for-woocommerce' ),
			),
			'business_address' => array(
				'label' => __( 'Business Address', 'eu-vat-for-woocommerce' ),
			),
			'country_code'     => array(
				'label' => __( 'Country Code', 'eu-vat-for-woocommerce' ),
			),
			'vat_number'       => array(
				'label' => __( 'VAT Number', 'eu-vat-for-woocommerce' ),
			)
		);

		if ( ! empty( $vat_response_data['target'] ) ) {
			$data    = $vat_response_data['target'];
			$details = wpfactory_wc_eu_vat_get_details( $data, $details, $country_code );
		} elseif (
			( ! empty( $vat_response_data['isValid'] ) && true === $vat_response_data['isValid'] ) ||
			( ! empty( $vat_response_data['valid'] )   && true === $vat_response_data['valid'] )
		) {
			$details = wpfactory_wc_eu_vat_get_details( $vat_response_data, $details, $country_code );
		} else {
			return;
		}

		wpfactory_wc_eu_vat_session_set( 'wpfactory_wc_eu_vat_details', $details );
		wpfactory_wc_eu_vat()->core->vat_details_data = $details;
	}
}

if ( ! function_exists( 'wpfactory_wc_eu_vat_get_details' ) ) {
	/**
	 * Retrieves and sets VAT details from the VAT response data.
	 *
	 * @version 4.7.0
	 * @since   4.0.0
	 *
	 * @param       $vat_response_data
	 * @param array $details
	 * @param       $country_code
	 *
	 * @return array
	 */
	function wpfactory_wc_eu_vat_get_details( $vat_response_data, $details, $country_code ) {

		$business_name    = '';
		$business_address = '';
		$vat_number       = '';

		// New VIES REST API format
		if (
			isset( $vat_response_data['address'] ) &&
			is_array( $vat_response_data['address'] )
		) {
			$address_parts = array();

			foreach ( array( 'line1', 'line2', 'line3', 'postcode' ) as $key ) {
				if ( ! empty( $vat_response_data['address'][ $key ] ) ) {
					$address_parts[] = $vat_response_data['address'][ $key ];
				}
			}

			$business_address = implode( ', ', $address_parts );
		}

		// Legacy or fallback format
		if (
			isset( $vat_response_data['company'] ) &&
			is_array( $vat_response_data['company'] )
		) {
			$vat_number       = $vat_response_data['company']['vat_number'] ?? '';
			$business_name    = $vat_response_data['company']['company_name'] ?? '';
			$business_address = $vat_response_data['company']['company_address'] ?? $business_address;
		}

		// Use direct fields if not set from 'company'
		if (
			empty( $vat_number ) &&
			isset( $vat_response_data['vatNumber'] )
		) {
			$vat_number = $vat_response_data['vatNumber'];
		}
		if (
			empty( $business_name ) &&
			isset( $vat_response_data['name'] )
		) {
			$business_name = $vat_response_data['name'];
		}
		if (
			empty( $business_address ) &&
			isset( $vat_response_data['address'] ) &&
			is_string( $vat_response_data['address'] )
		) {
			$business_address = $vat_response_data['address'];
		}

		// Assign to return array
		$details['vat_number']['data']       = $vat_number;
		$details['business_name']['data']    = $business_name;
		$details['business_address']['data'] = $business_address;
		$details['country_code']['data']     = $country_code;

		return $details;
	}
}
