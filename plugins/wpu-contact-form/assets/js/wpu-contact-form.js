( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var form = document.getElementById( 'wpu-contact-form' );

		if ( ! form ) {
			return;
		}

		var responseEl = document.getElementById( 'wpu-cf-response' );
		var submitBtn = document.getElementById( 'wpu_cf_submit' );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			responseEl.textContent = '';
			responseEl.className = 'wpu-cf-response';

			var formData = new FormData( form );
			formData.append( 'action', 'wpu_cf_submit' );
			formData.append( 'nonce', form.querySelector( '#wpu_cf_nonce' ).value );
			formData.append( 'name', form.querySelector( '#wpu_cf_name' ).value );
			formData.append( 'email', form.querySelector( '#wpu_cf_email' ).value );
			formData.append( 'message', form.querySelector( '#wpu_cf_message' ).value );

			submitBtn.disabled = true;
			submitBtn.textContent = wpuContactForm.i18n.sending;

			fetch( wpuContactForm.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			} )
				.then( function ( res ) {
					return res.json();
				} )
				.then( function ( data ) {
					if ( data && data.success ) {
						responseEl.textContent = data.data.message;
						responseEl.classList.add( 'wpu-cf-success' );
						form.reset();
					} else {
						var message = ( data && data.data && data.data.message )
							? data.data.message
							: wpuContactForm.i18n.generic_error;
						responseEl.textContent = message;
						responseEl.classList.add( 'wpu-cf-error' );
					}
				} )
				.catch( function () {
					responseEl.textContent = wpuContactForm.i18n.generic_error;
					responseEl.classList.add( 'wpu-cf-error' );
				} )
				.finally( function () {
					submitBtn.disabled = false;
					submitBtn.textContent = wpuContactForm.i18n.submit;
				} );
		} );
	} );
} )();
