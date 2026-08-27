/* global fetch, turnstile */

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

    if ( statusType === 'success' ) {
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
    var statusEl = root.querySelector( '[data-qs-support-status]' );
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
  }

  function setSubmitting( root, isSubmitting ) {
    var fields = root.querySelectorAll( 'button, input, textarea, select' );
    root.classList.toggle( 'is-submitting', isSubmitting );
    fields.forEach( function ( field ) {
      field.disabled = isSubmitting;
    } );
  }

  function submitSupportRequest( root, payload ) {
    var endpoint = root.getAttribute( 'data-endpoint' );
    var nonce = root.getAttribute( 'data-wp-nonce' );
    var successCopy =
      root.getAttribute( 'data-success-copy' ) ||
      'Thanks! Your support request has been sent.';
    var errorCopy =
      root.getAttribute( 'data-error-copy' ) ||
      'We could not send your support request right now.';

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
    var form = root.querySelector( '[data-qs-wordpress-support-form]' );
    initTurnstile( root );

    if ( ! form ) {
      return;
    }

    form.addEventListener( 'submit', function ( event ) {
      var nameInput = root.querySelector( '[data-qs-support-name]' );
      var emailInput = root.querySelector( '[data-qs-support-email]' );
      var urlInput = root.querySelector( '[data-qs-support-url]' );
      var issueInput = root.querySelector( '[data-qs-support-issue]' );
      var triedInput = root.querySelector( '[data-qs-support-tried]' );
      var urgencyInput = root.querySelector( '[data-qs-support-urgency]' );
      var honeyPotInput = root.querySelector( '[data-qs-support-hp]' );
      var recipientEmail = root.getAttribute( 'data-recipient-email' ) || '';
      var tokenInput = root.querySelector( '[data-qs-turnstile-token]' );
      var turnstileToken = tokenInput ? tokenInput.value.trim() : '';

      event.preventDefault();

      if ( ! nameInput || ! emailInput || ! issueInput ) {
        setStatus( root, 'Form is not ready yet.', true );
        return;
      }

      if ( ! nameInput.value.trim() || ! emailInput.value.trim() || ! issueInput.value.trim() ) {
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

      var message = [
        'Website URL: ' + ( urlInput ? urlInput.value.trim() : '' ),
        'Urgency: ' + ( urgencyInput ? urgencyInput.value.trim() : '' ),
        '',
        'What is happening?',
        issueInput.value.trim(),
        '',
        'What has already been tried?',
        triedInput ? triedInput.value.trim() : '',
      ].join( '\n' );

      submitSupportRequest( root, {
        name: nameInput.value.trim(),
        email: emailInput.value.trim(),
        company: '',
        message: message,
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
    document.querySelectorAll( '.qs-wordpress-support-form-block' ).forEach( initBlock );
  } );
} )();
