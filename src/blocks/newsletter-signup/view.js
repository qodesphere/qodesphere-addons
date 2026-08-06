( function () {
	function createStatusIcon( statusType ) {
		var svgNs = 'http://www.w3.org/2000/svg';
		var icon = document.createElementNS( svgNs, 'svg' );

		icon.setAttribute( 'viewBox', '0 0 24 24' );
		icon.setAttribute( 'fill', 'none' );
		icon.setAttribute( 'stroke', 'currentColor' );
		icon.setAttribute( 'stroke-width', '2' );
		icon.setAttribute( 'stroke-linecap', 'round' );
		icon.setAttribute( 'stroke-linejoin', 'round' );
		icon.setAttribute( 'aria-hidden', 'true' );

		if ( 'success' === statusType ) {
			var successCircle = document.createElementNS( svgNs, 'circle' );
			successCircle.setAttribute( 'cx', '12' );
			successCircle.setAttribute( 'cy', '12' );
			successCircle.setAttribute( 'r', '10' );
			icon.appendChild( successCircle );

			var successPath = document.createElementNS( svgNs, 'path' );
			successPath.setAttribute( 'd', 'm9 12 2 2 4-4' );
			icon.appendChild( successPath );
		} else {
			var errorPath = document.createElementNS( svgNs, 'path' );
			errorPath.setAttribute(
				'd',
				'M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z'
			);
			icon.appendChild( errorPath );

			var errorLine = document.createElementNS( svgNs, 'line' );
			errorLine.setAttribute( 'x1', '12' );
			errorLine.setAttribute( 'y1', '9' );
			errorLine.setAttribute( 'x2', '12' );
			errorLine.setAttribute( 'y2', '13' );
			icon.appendChild( errorLine );

			var errorDot = document.createElementNS( svgNs, 'line' );
			errorDot.setAttribute( 'x1', '12' );
			errorDot.setAttribute( 'y1', '17' );
			errorDot.setAttribute( 'x2', '12.01' );
			errorDot.setAttribute( 'y2', '17' );
			icon.appendChild( errorDot );
		}

		return icon;
	}

	function setStatus( root, message, isError ) {
		var status = root.querySelector( '[data-qs-newsletter-status]' );
		var statusType = isError ? 'error' : 'success';

		if ( ! status ) {
			return;
		}

		status.innerHTML = '';
		status.classList.remove(
			'hidden',
			'qs-form-status--error',
			'qs-form-status--success'
		);
		status.classList.add( 'qs-form-status', 'qs-form-status--' + statusType );

		var iconWrapper = document.createElement( 'span' );
		iconWrapper.className = 'qs-form-status__icon';
		iconWrapper.setAttribute( 'aria-hidden', 'true' );
		iconWrapper.appendChild( createStatusIcon( statusType ) );

		var textWrapper = document.createElement( 'span' );
		textWrapper.className = 'qs-form-status__text';
		textWrapper.textContent = message;

		status.appendChild( iconWrapper );
		status.appendChild( textWrapper );
	}

	function setSubmitting( root, isSubmitting ) {
		var controls = root.querySelectorAll( 'button, input' );

		root.classList.toggle( 'is-submitting', isSubmitting );
		controls.forEach( function ( control ) {
			control.disabled = isSubmitting;
		} );
	}

	function submitNewsletter( root, email ) {
		var endpoint = root.getAttribute( 'data-endpoint' );
		var nonce = root.getAttribute( 'data-wp-nonce' );
		var successCopy = root.getAttribute( 'data-success-copy' );
		var errorCopy = root.getAttribute( 'data-error-copy' );

		if ( root.classList.contains( 'is-submitting' ) ) {
			return Promise.resolve();
		}

		setSubmitting( root, true );

		return fetch( endpoint, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': nonce || '',
			},
			body: JSON.stringify( {
				email: email,
			} ),
		} )
			.then( function ( response ) {
				return response.json().then( function ( data ) {
					if ( ! response.ok ) {
						throw new Error( data.message || errorCopy );
					}

					return data;
				} );
			} )
			.then( function () {
				setStatus( root, successCopy, false );
			} )
			.catch( function ( error ) {
				setStatus( root, error.message || errorCopy, true );
			} )
			.finally( function () {
				setSubmitting( root, false );
			} );
	}

	function initNewsletterBlock( root ) {
		var form = root.querySelector( '[data-qs-newsletter-form]' );
		var input = root.querySelector( '[data-qs-newsletter-email]' );

		if ( ! form || ! input ) {
			return;
		}

		form.addEventListener( 'submit', function ( event ) {
			var email = input.value ? input.value.trim() : '';

			event.preventDefault();

			if ( ! email ) {
				setStatus( root, 'Please enter your email address.', true );
				input.focus();
				return;
			}

			submitNewsletter( root, email ).then( function () {
				if ( ! root.classList.contains( 'is-submitting' ) ) {
					input.value = '';
				}
			} );
		} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var blocks = document.querySelectorAll( '.qs-newsletter-signup' );

		blocks.forEach( initNewsletterBlock );
	} );
} )();
