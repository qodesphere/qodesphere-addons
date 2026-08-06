( function () {
	function setStatus( root, message, isError ) {
		var status = root.querySelector( '[data-qs-feedback-status]' );

		if ( ! status ) {
			return;
		}

		status.textContent = message;
		status.classList.remove( 'hidden', 'text-text-muted', 'text-primary' );
		status.classList.add( isError ? 'text-text-muted' : 'text-primary' );
	}

	function setSubmitting( root, isSubmitting ) {
		var controls = root.querySelectorAll( 'button, textarea' );

		root.classList.toggle( 'is-submitting', isSubmitting );

		controls.forEach( function ( control ) {
			control.disabled = isSubmitting;
		} );
	}

	function submitFeedback( root, rating, comment ) {
		var endpoint = root.getAttribute( 'data-endpoint' );
		var postId = root.getAttribute( 'data-post-id' );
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
				post_id: postId,
				rating: rating,
				comment: comment || '',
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
				var actions = root.querySelector( '[data-qs-feedback-actions]' );
				var form = root.querySelector( '[data-qs-feedback-form]' );

				if ( actions ) {
					actions.classList.add( 'hidden' );
				}

				if ( form ) {
					form.classList.add( 'hidden' );
				}

				setStatus( root, successCopy, false );
			} )
			.catch( function ( error ) {
				setStatus( root, error.message || errorCopy, true );
			} )
			.finally( function () {
				setSubmitting( root, false );
			} );
	}

	function initFeedbackBlock( root ) {
		var actions = root.querySelector( '[data-qs-feedback-actions]' );
		var form = root.querySelector( '[data-qs-feedback-form]' );
		var textarea = root.querySelector( '[data-qs-feedback-comment]' );
		var cancel = root.querySelector( '[data-qs-feedback-cancel]' );

		if ( ! actions ) {
			return;
		}

		actions.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[data-qs-feedback-rating]' );

			if ( ! button ) {
				return;
			}

			var rating = button.getAttribute( 'data-qs-feedback-rating' );

			if ( 'yes' === rating ) {
				submitFeedback( root, 'yes', '' );
				return;
			}

			if ( form ) {
				form.classList.remove( 'hidden' );
				if ( textarea ) {
					textarea.focus();
				}
			}
		} );

		if ( cancel && form ) {
			cancel.addEventListener( 'click', function () {
				form.classList.add( 'hidden' );
			} );
		}

		if ( form ) {
			form.addEventListener( 'submit', function ( event ) {
				var commentValue = textarea ? textarea.value.trim() : '';
				var minCommentLength = parseInt(
					root.getAttribute( 'data-min-comment-length' ) || '10',
					10
				);
				var emptyCopy =
					root.getAttribute( 'data-empty-copy' ) ||
					'Please add your feedback before sending.';
				var tooShortCopy =
					root.getAttribute( 'data-too-short-copy' ) ||
					'Please enter more details before sending.';

				event.preventDefault();

				if ( Number.isNaN( minCommentLength ) || minCommentLength < 1 ) {
					minCommentLength = 1;
				}

				if ( ! commentValue ) {
					setStatus( root, emptyCopy, true );
					if ( textarea ) {
						textarea.focus();
					}
					return;
				}

				if ( commentValue.length < minCommentLength ) {
					setStatus( root, tooShortCopy, true );
					if ( textarea ) {
						textarea.focus();
					}
					return;
				}

				submitFeedback( root, 'needs_detail', commentValue );
			} );
		}
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		var blocks = document.querySelectorAll( '.qs-post-feedback' );

		blocks.forEach( initFeedbackBlock );
	} );
} )();
