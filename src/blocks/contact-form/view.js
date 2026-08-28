/* global fetch, turnstile */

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
    var statusEl = root.querySelector( '[data-qs-contact-status]' );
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
    var fields = root.querySelectorAll( 'button, input, textarea' );
    root.classList.toggle( 'is-submitting', isSubmitting );
    fields.forEach( function ( field ) {
      field.disabled = isSubmitting;
    } );
  }

  function submitContact( root, payload ) {
    var endpoint = root.getAttribute( 'data-endpoint' );
    var nonce = root.getAttribute( 'data-wp-nonce' );
    var successCopy =
      root.getAttribute( 'data-success-copy' ) ||
      'Thanks! Your message has been sent.';
    var errorCopy =
      root.getAttribute( 'data-error-copy' ) ||
      'We could not send your message right now.';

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
      body: JSON.stringify( payload ),
    } )
      .then( function ( response ) {
        return response.json().then( function ( responseBody ) {
          if ( ! response.ok ) {
            throw new Error( responseBody.message || errorCopy );
          }

          return responseBody;
        } );
      } )
      .then( function () {
        setStatus( root, successCopy, false );
        return true;
      } )
      .catch( function (error) {
        setStatus( root, error.message || errorCopy, true );
        return false;
      } )
      .finally( function () {
        setSubmitting( root, false );
      } );
  }

  function initTurnstile( root ) {
    var siteKey = root.getAttribute( 'data-turnstile-site-key' ) || '';
    var widgetContainer = root.querySelector( '[data-qs-turnstile-widget]' );
    var tokenInput = root.querySelector( '[data-qs-turnstile-token]' );

    if ( ! siteKey || ! widgetContainer || ! tokenInput ) {
      return;
    }

    if ( root.getAttribute( 'data-qs-turnstile-polling' ) ) {
      return;
    }

    renderTurnstile();

    var attempts = 0;
    var pollingId = window.setInterval( function () {
      attempts += 1;
      renderTurnstile();

      if ( root.getAttribute( 'data-qs-turnstile-rendered' ) || attempts > 30 ) {
        window.clearInterval( pollingId );
      }
    }, 250 );

    root.setAttribute( 'data-qs-turnstile-polling', '1' );

    function renderTurnstile() {
      if ( ! window.turnstile || root.getAttribute( 'data-qs-turnstile-rendered' ) ) {
        return;
      }

      var widgetId = window.turnstile.render( widgetContainer, {
        sitekey: siteKey,
        callback: function ( token ) {
          tokenInput.value = token || '';
        },
        'expired-callback': function () {
          tokenInput.value = '';
        },
        'error-callback': function () {
          tokenInput.value = '';
        },
      } );

      root.setAttribute( 'data-qs-turnstile-widget-id', widgetId );
      root.setAttribute( 'data-qs-turnstile-rendered', '1' );
    }
  }

  function initBlock( root ) {
    var form = root.querySelector( '[data-qs-contact-form]' );
    initTurnstile( root );

    if ( ! form ) {
      return;
    }

    form.addEventListener( 'submit', function ( event ) {
      var nameInput = root.querySelector( '[data-qs-contact-name]' );
      var emailInput = root.querySelector( '[data-qs-contact-email]' );
      var companyInput = root.querySelector( '[data-qs-contact-company]' );
      var messageInput = root.querySelector( '[data-qs-contact-message]' );
      var honeyPotInput = root.querySelector( '[data-qs-contact-hp]' );
      var recipientEmail = root.getAttribute( 'data-recipient-email' ) || '';
      var tokenInput = root.querySelector( '[data-qs-turnstile-token]' );
      var turnstileToken = tokenInput ? tokenInput.value.trim() : '';

      event.preventDefault();

      if ( ! nameInput || ! emailInput || ! messageInput ) {
        setStatus( root, 'Form is not ready yet.', true );
        return;
      }

      if ( ! nameInput.value.trim() || ! emailInput.value.trim() || ! messageInput.value.trim() ) {
        setStatus( root, 'Please complete all required fields.', true );
        return;
      }

      if ( ! recipientEmail ) {
        setStatus( root, 'Recipient email is not configured for this block.', true );
        return;
      }

      if ( ! turnstileToken ) {
        setStatus( root, 'Please complete the anti-spam verification.', true );
        return;
      }

      submitContact( root, {
        name: nameInput.value.trim(),
        email: emailInput.value.trim(),
        company: companyInput ? companyInput.value.trim() : '',
        message: messageInput.value.trim(),
        recipient_email: recipientEmail,
        turnstile_token: turnstileToken,
        hp_field: honeyPotInput ? honeyPotInput.value : '',
      } ).then( function (sent) {
        if ( ! sent || root.classList.contains( 'is-submitting' ) ) {
          return;
        }

        form.reset();

        if ( tokenInput ) {
          tokenInput.value = '';
        }

        if ( window.turnstile ) {
          var widgetId = root.getAttribute( 'data-qs-turnstile-widget-id' );
          if ( widgetId ) {
            window.turnstile.reset( widgetId );
          }
        }
      } );
    } );
  }

  document.addEventListener( 'DOMContentLoaded', function () {
    document.querySelectorAll( '.qs-contact-form-block' ).forEach( initBlock );
  } );
} )();
