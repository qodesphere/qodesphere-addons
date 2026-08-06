/* global fetch */

( function () {
  function setStatus( root, message, isError ) {
    var statusEl = root.querySelector( '[data-qs-feedback-status]' );

    if ( ! statusEl ) {
      return;
    }

    statusEl.textContent = message;
    statusEl.classList.remove( 'hidden', 'text-text-muted', 'text-primary' );
    statusEl.classList.add( isError ? 'text-text-muted' : 'text-primary' );
  }

  function setSubmitting( root, isSubmitting ) {
    var fields = root.querySelectorAll( 'button, textarea' );
    root.classList.toggle( 'is-submitting', isSubmitting );
    fields.forEach( function ( field ) {
      field.disabled = isSubmitting;
    } );
  }

  function sendFeedback( root, rating, comment ) {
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
        return response.json().then( function ( payload ) {
          if ( ! response.ok ) {
            throw new Error( payload.message || errorCopy );
          }

          return payload;
        } );
      } )
      .then( function () {
        var actions = root.querySelector( '[data-qs-feedback-actions]' );
        var detailsForm = root.querySelector( '[data-qs-feedback-form]' );

        if ( actions ) {
          actions.classList.add( 'hidden' );
        }

        if ( detailsForm ) {
          detailsForm.classList.add( 'hidden' );
        }

        setStatus( root, successCopy, false );
      } )
      .catch( function (error) {
        setStatus( root, error.message || errorCopy, true );
      } )
      .finally( function () {
        setSubmitting( root, false );
      } );
  }

  function initBlock( root ) {
    var actions = root.querySelector( '[data-qs-feedback-actions]' );
    var detailsForm = root.querySelector( '[data-qs-feedback-form]' );
    var commentInput = root.querySelector( '[data-qs-feedback-comment]' );
    var cancelButton = root.querySelector( '[data-qs-feedback-cancel]' );

    if ( ! actions ) {
      return;
    }

    actions.addEventListener( 'click', function ( event ) {
      var button = event.target.closest( '[data-qs-feedback-rating]' );

      if ( ! button ) {
        return;
      }

      var rating = button.getAttribute( 'data-qs-feedback-rating' );

      if ( rating !== 'yes' ) {
        if ( detailsForm ) {
          detailsForm.classList.remove( 'hidden' );
        }

        if ( commentInput ) {
          commentInput.focus();
        }

        return;
      }

      sendFeedback( root, 'yes', '' );
    } );

    if ( cancelButton && detailsForm ) {
      cancelButton.addEventListener( 'click', function () {
        detailsForm.classList.add( 'hidden' );
      } );
    }

    if ( ! detailsForm ) {
      return;
    }

    detailsForm.addEventListener( 'submit', function ( event ) {
      var comment = commentInput ? commentInput.value.trim() : '';
      var minLength = parseInt(
        root.getAttribute( 'data-min-comment-length' ) || '10',
        10
      );
      var emptyCopy =
        root.getAttribute( 'data-empty-copy' ) ||
        'Please add your feedback before sending.';
      var shortCopy =
        root.getAttribute( 'data-too-short-copy' ) ||
        'Please enter more details before sending.';

      event.preventDefault();

      if ( Number.isNaN( minLength ) || minLength < 1 ) {
        minLength = 1;
      }

      if ( ! comment ) {
        setStatus( root, emptyCopy, true );
        if ( commentInput ) {
          commentInput.focus();
        }
        return;
      }

      if ( comment.length < minLength ) {
        setStatus( root, shortCopy, true );
        if ( commentInput ) {
          commentInput.focus();
        }
        return;
      }

      sendFeedback( root, 'needs_detail', comment );
    } );
  }

  document.addEventListener( 'DOMContentLoaded', function () {
    document.querySelectorAll( '.qs-post-feedback' ).forEach( initBlock );
  } );
} )();
