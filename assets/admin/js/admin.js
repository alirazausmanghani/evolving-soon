/* Evolving Soon — Admin JS */
/* global evsoAdmin, wp */
( function () {
	'use strict';

	var cfg = window.evsoAdmin || {};

	// ── Tabs ─────────────────────────────────────────────────────────────────

	function initTabs() {
		var buttons = document.querySelectorAll( '.evso-tab-btn' );
		var panels  = document.querySelectorAll( '.evso-tab-panel' );

		if ( ! buttons.length ) return;

		buttons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				var target = btn.dataset.tab;
				buttons.forEach( function ( b ) { b.classList.remove( 'is-active' ); } );
				panels.forEach( function ( p ) { p.classList.remove( 'is-active' ); } );
				btn.classList.add( 'is-active' );
				var panel = document.getElementById( 'evso-tab-' + target );
				if ( panel ) panel.classList.add( 'is-active' );
				try { localStorage.setItem( 'evso_active_tab', target ); } catch( e ) {}
			} );
		} );

		// Restore last active tab.
		try {
			var saved = localStorage.getItem( 'evso_active_tab' );
			if ( saved ) {
				var savedBtn = document.querySelector( '[data-tab="' + saved + '"]' );
				if ( savedBtn ) savedBtn.click();
			}
		} catch( e ) {}
	}

	// ── Toast ─────────────────────────────────────────────────────────────────

	var toastEl = null;
	var toastTimer = null;

	function showToast( message, isError ) {
		if ( ! toastEl ) {
			toastEl = document.createElement( 'div' );
			toastEl.className = 'evso-toast';
			toastEl.innerHTML =
				'<svg class="evso-toast__icon" viewBox="0 0 24 24"><polyline points="20,6 9,17 4,12"/></svg>' +
				'<span class="evso-toast__msg"></span>';
			document.body.appendChild( toastEl );
		}

		toastEl.querySelector( '.evso-toast__msg' ).textContent = message;
		toastEl.classList.toggle( 'evso-toast--error', !! isError );
		toastEl.classList.add( 'is-visible' );

		clearTimeout( toastTimer );
		toastTimer = setTimeout( function () {
			toastEl.classList.remove( 'is-visible' );
		}, 4000 );
	}

	// ── AJAX helper ───────────────────────────────────────────────────────────

	function ajaxPost( action, extraData, onSuccess, onError ) {
		var data = new FormData();
		data.append( 'action', action );
		data.append( 'nonce', cfg.nonce || '' );
		if ( extraData ) {
			Object.keys( extraData ).forEach( function ( k ) {
				data.append( k, extraData[ k ] );
			} );
		}

		fetch( cfg.ajaxUrl, { method: 'POST', body: data } )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				if ( res.success ) {
					if ( onSuccess ) onSuccess( res.data );
				} else {
					if ( onError ) onError( res.data );
				}
			} )
			.catch( function () {
				if ( onError ) onError( { message: cfg.i18n.saveError } );
			} );
	}

	// ── Save ──────────────────────────────────────────────────────────────────

	function initSave() {
		var btn = document.getElementById( 'evso-save-btn' );
		if ( ! btn ) return;

		btn.addEventListener( 'click', function () {
			var form = document.getElementById( 'evso-settings-form' );
			if ( ! form ) return;

			btn.classList.add( 'evso-btn--loading' );
			btn.disabled = true;

			var formData = new FormData( form );
			var params   = new URLSearchParams();
			formData.forEach( function ( v, k ) { params.append( k, v ); } );

			ajaxPost(
				'evso_save_settings',
				{ settings: params.toString() },
				function ( data ) {
					btn.classList.remove( 'evso-btn--loading' );
					btn.disabled = false;
					showToast( data.message || cfg.i18n.saved );
					updateStatusBadge();
				},
				function ( data ) {
					btn.classList.remove( 'evso-btn--loading' );
					btn.disabled = false;
					showToast( ( data && data.message ) || cfg.i18n.saveError, true );
				}
			);
		} );
	}

	function updateStatusBadge() {
		var badge    = document.getElementById( 'evso-status-badge' );
		var checkbox = document.getElementById( 'evso-field-enabled' );
		if ( ! badge || ! checkbox ) return;

		if ( checkbox.checked ) {
			badge.className = 'evso-badge evso-badge--on';
			badge.childNodes[ badge.childNodes.length - 1 ].textContent = ' Active';
		} else {
			badge.className = 'evso-badge evso-badge--off';
			badge.childNodes[ badge.childNodes.length - 1 ].textContent = ' Inactive';
		}
	}

	// ── Export ────────────────────────────────────────────────────────────────

	function initExport() {
		var btn = document.getElementById( 'evso-export-btn' );
		if ( ! btn ) return;

		btn.addEventListener( 'click', function () {
			ajaxPost( 'evso_export_settings', {}, function ( data ) {
				var blob = new Blob(
					[ atob( data.data ) ],
					{ type: 'application/json' }
				);
				var url  = URL.createObjectURL( blob );
				var link = document.createElement( 'a' );
				link.href     = url;
				link.download = data.filename || 'evso-settings.json';
				link.click();
				URL.revokeObjectURL( url );
				showToast( cfg.i18n.exported );
			} );
		} );
	}

	// ── Import ────────────────────────────────────────────────────────────────

	function initImport() {
		var btn    = document.getElementById( 'evso-import-btn' );
		var fileEl = document.getElementById( 'evso-import-file' );
		if ( ! btn || ! fileEl ) return;

		btn.addEventListener( 'click', function () {
			fileEl.click();
		} );

		fileEl.addEventListener( 'change', function () {
			var file = fileEl.files[ 0 ];
			if ( ! file ) return;

			var reader = new FileReader();
			reader.onload = function ( e ) {
				var encoded = btoa( e.target.result );
				ajaxPost(
					'evso_import_settings',
					{ import_data: encoded },
					function ( data ) {
						showToast( data.message || cfg.i18n.imported );
						setTimeout( function () { window.location.reload(); }, 1200 );
					},
					function () {
						showToast( cfg.i18n.importError, true );
					}
				);
			};
			reader.readAsText( file );
			fileEl.value = '';
		} );
	}

	// ── Reset ─────────────────────────────────────────────────────────────────

	function initReset() {
		var btn = document.getElementById( 'evso-reset-btn' );
		if ( ! btn ) return;

		btn.addEventListener( 'click', function () {
			if ( ! window.confirm( cfg.i18n.confirmReset ) ) return;

			ajaxPost( 'evso_reset_settings', {}, function () {
				window.location.reload();
			} );
		} );
	}

	// ── Range sliders ─────────────────────────────────────────────────────────

	function initRanges() {
		document.querySelectorAll( '.evso-range' ).forEach( function ( range ) {
			var valEl = document.getElementById( range.id + '-val' );
			if ( ! valEl ) return;
			valEl.textContent = range.value + '%';
			range.addEventListener( 'input', function () {
				valEl.textContent = range.value + '%';
			} );
		} );
	}

	// ── Media uploader ────────────────────────────────────────────────────────

	function initMediaUpload() {
		document.querySelectorAll( '.evso-upload-btn' ).forEach( function ( btn ) {
			var targetId  = btn.dataset.target;
			var previewId = btn.dataset.preview;

			btn.addEventListener( 'click', function ( e ) {
				e.preventDefault();

				var frame = wp.media( {
					title:    cfg.i18n.selectImage || 'Select Image',
					multiple: false,
					library:  { type: 'image' },
					button:   { text: cfg.i18n.useImage || 'Use This Image' },
				} );

				frame.on( 'select', function () {
					var attachment = frame.state().get( 'selection' ).first().toJSON();
					var idInput    = document.getElementById( targetId );
					var preview    = document.getElementById( previewId );

					if ( idInput ) idInput.value = attachment.id;
					if ( preview ) {
						preview.src = attachment.url;
						preview.classList.add( 'has-image' );
					}
				} );

				frame.open();
			} );
		} );

		document.querySelectorAll( '.evso-remove-btn' ).forEach( function ( btn ) {
			var targetId  = btn.dataset.target;
			var previewId = btn.dataset.preview;

			btn.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				var idInput = document.getElementById( targetId );
				var preview = document.getElementById( previewId );
				if ( idInput ) idInput.value = '';
				if ( preview ) {
					preview.src = '';
					preview.classList.remove( 'has-image' );
				}
			} );
		} );
	}

	// ── Template picker ───────────────────────────────────────────────────────

	function initTemplatePicker() {
		document.querySelectorAll( '.evso-template-option' ).forEach( function ( opt ) {
			opt.addEventListener( 'click', function () {
				document.querySelectorAll( '.evso-template-option' ).forEach( function ( o ) {
					o.classList.remove( 'is-selected' );
				} );
				opt.classList.add( 'is-selected' );
				var radio = opt.querySelector( 'input[type="radio"]' );
				if ( radio ) radio.checked = true;
			} );
		} );
	}

	// ── Main enable toggle sync ───────────────────────────────────────────────

	function initEnableSync() {
		var main  = document.getElementById( 'evso-field-enabled' );
		var quick = document.getElementById( 'evso-quick-enabled' );
		if ( ! main ) return;

		function syncToggles( source, target ) {
			if ( target ) target.checked = source.checked;
			updateStatusBadge();
		}

		if ( main ) main.addEventListener( 'change', function () { syncToggles( main, quick ); } );
		if ( quick ) quick.addEventListener( 'change', function () { syncToggles( quick, main ); } );
	}

	// ── Init ──────────────────────────────────────────────────────────────────

	document.addEventListener( 'DOMContentLoaded', function () {
		initTabs();
		initSave();
		initExport();
		initImport();
		initReset();
		initRanges();
		initMediaUpload();
		initTemplatePicker();
		initEnableSync();
	} );

} )();
