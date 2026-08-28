/* global fetch */

( function () {
  function createStatusIcon( statusType ) {
    var icon = document.createElement( 'i' );

    icon.setAttribute(
      'data-lucide',
      statusType === 'success' ? 'circle-check' : 'triangle-alert'
    );
    icon.className = 'qs-icon h-4 w-4';
    icon.setAttribute( 'aria-hidden', 'true' );

    return icon;
  }

  function renderLucideIcons() {
    if ( window.lucide && typeof window.lucide.createIcons === 'function' ) {
      window.lucide.createIcons();
    }
  }

  function setStatus( root, message, isError ) {
    var statusEl = root.querySelector( '[data-qs-newsletter-status]' );
    var statusType = isError ? 'error' : 'success';

    if ( ! statusEl ) {
      return;
    }

    statusEl.innerHTML = '';
    statusEl.classList.remove(
      'hidden',
      'qs-form-status--error',
      'qs-form-status--success'
    );
    statusEl.classList.add( 'qs-form-status', 'qs-form-status--' + statusType );

    var iconWrap = document.createElement( 'span' );
    iconWrap.className = 'qs-form-status__icon';
    iconWrap.setAttribute( 'aria-hidden', 'true' );
    iconWrap.appendChild( createStatusIcon( statusType ) );

    var text = document.createElement( 'span' );
    text.className = 'qs-form-status__text';
    text.textContent = message;

    statusEl.appendChild( iconWrap );
    statusEl.appendChild( text );
    renderLucideIcons();
  }

  function setSubmitting( root, isSubmitting ) {
    var fields = root.querySelectorAll( 'button, input' );
    root.classList.toggle( 'is-submitting', isSubmitting );
    fields.forEach( function ( field ) {
      field.disabled = isSubmitting;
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
      body: JSON.stringify( { email: email } ),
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
    var form = root.querySelector( '[data-qs-newsletter-form]' );
    var emailInput = root.querySelector( '[data-qs-newsletter-email]' );

    if ( ! form || ! emailInput ) {
      return;
    }

    form.addEventListener( 'submit', function ( event ) {
      var email = emailInput.value ? emailInput.value.trim() : '';
      event.preventDefault();

      if ( ! email ) {
        setStatus( root, 'Please enter your email address.', true );
        emailInput.focus();
        return;
      }

      submitNewsletter( root, email ).then( function () {
        if ( ! root.classList.contains( 'is-submitting' ) ) {
          emailInput.value = '';
        }
      } );
    } );
  }

  document.addEventListener( 'DOMContentLoaded', function () {
    document.querySelectorAll( '.qs-newsletter-signup' ).forEach( initBlock );
  } );
} )();
