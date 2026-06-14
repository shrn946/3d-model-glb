( function () {
	'use strict';

	var selector = '.e3dmv-wrapper[data-e3dmv-widget="true"]';

	function initializeWrapper( wrapper ) {
		var errorMessage = wrapper.querySelector( '.e3dmv-error' );
		var model = wrapper.querySelector( '.e3dmv-model' );

		if ( wrapper.dataset.e3dmvInitialized === 'true' ) {
			return;
		}

		wrapper.dataset.e3dmvInitialized = 'true';

		if ( model && errorMessage ) {
			model.addEventListener( 'load', function () {
				errorMessage.hidden = true;
			} );

			model.addEventListener( 'error', function () {
				errorMessage.hidden = false;
			} );
		}
	}

	function initializeAll( scope ) {
		var root = scope && scope.querySelectorAll ? scope : document;

		root.querySelectorAll( selector ).forEach( initializeWrapper );

		if ( root.matches && root.matches( selector ) ) {
			initializeWrapper( root );
		}
	}

	function registerElementorHandler() {
		if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) {
			return;
		}

		if ( window.e3dmvElementorHandlerRegistered ) {
			return;
		}

		window.e3dmvElementorHandlerRegistered = true;
		window.elementorFrontend.hooks.addAction(
			'frontend/element_ready/e3dmv-model-viewer.default',
			function ( $scope ) {
				initializeAll( $scope[ 0 ] );
			}
		);
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			initializeAll( document );
		} );
	} else {
		initializeAll( document );
	}

	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		registerElementorHandler();
	} else {
		window.addEventListener( 'elementor/frontend/init', registerElementorHandler );
	}
}() );
