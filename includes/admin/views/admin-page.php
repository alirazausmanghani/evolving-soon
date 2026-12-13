<?php
declare( strict_types=1 );
/**
 * Admin settings page view.
 *
 * @var \EvolvingSoon\Settings $this->settings
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Convenience alias.
$s = $this->settings;

$enabled      = (bool) $s->get( 'enabled' );
$font_options = [
	'Inter'            => 'Inter',
	'Poppins'          => 'Poppins',
	'Montserrat'       => 'Montserrat',
	'Raleway'          => 'Raleway',
	'Playfair Display' => 'Playfair Display',
	'Lato'             => 'Lato',
	'Roboto'           => 'Roboto',
	'Open Sans'        => 'Open Sans',
];

// Helper: media preview src (uses $s alias to avoid $this binding issues in included files).
$media_url = function ( string $key ) use ( $s ): string {
	$id = (int) $s->get( $key );
	if ( $id < 1 ) return '';
	return wp_get_attachment_image_url( $id, 'thumbnail' ) ?: '';
};
?>
<div id="evso-app">

<!-- Hidden file input for import -->
<input type="file" id="evso-import-file" accept=".json" style="display:none">

<!-- ── Header ───────────────────────────────────────────────────────────── -->
<div class="evso-header">
  <div class="evso-header__left">
    <div class="evso-header__icon">
      <svg viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2L2 6l8 4 8-4-8-4zM2 14l8 4 8-4M2 10l8 4 8-4"/></svg>
    </div>
    <div>
      <div class="evso-header__title">Evolving Soon</div>
      <div class="evso-header__ver">v<?php echo esc_html( EVSO_VERSION ); ?></div>
    </div>
  </div>

  <div class="evso-header__actions">
    <span id="evso-status-badge" class="evso-badge <?php echo $enabled ? 'evso-badge--on' : 'evso-badge--off'; ?>">
      <?php echo $enabled ? esc_html__( 'Active', 'evolving-soon' ) : esc_html__( 'Inactive', 'evolving-soon' ); ?>
    </span>
    <label class="evso-toggle-wrap">
      <span><?php esc_html_e( 'Maintenance Mode', 'evolving-soon' ); ?></span>
      <label class="evso-switch">
        <input type="checkbox" id="evso-quick-enabled" <?php checked( $enabled ); ?>>
        <span class="evso-switch__slider"></span>
      </label>
    </label>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="evso-btn evso-btn--secondary evso-btn--sm" rel="noopener">
      <svg viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
      <?php esc_html_e( 'Preview', 'evolving-soon' ); ?>
    </a>
  </div>
</div>

<!-- ── Settings form ────────────────────────────────────────────────────── -->
<form id="evso-settings-form">
<?php wp_nonce_field( 'evso_admin_nonce', '_wpnonce', true, true ); ?>

<!-- ── Tabs nav ─────────────────────────────────────────────────────────── -->
<nav class="evso-tabs-nav" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'evolving-soon' ); ?>">

  <button type="button" class="evso-tab-btn is-active" data-tab="general" role="tab">
    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
    <?php esc_html_e( 'General', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="branding" role="tab">
    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
    <?php esc_html_e( 'Branding', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="contact" role="tab">
    <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
    <?php esc_html_e( 'Contact', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="social" role="tab">
    <svg viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
    <?php esc_html_e( 'Social', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="content" role="tab">
    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
    <?php esc_html_e( 'Content', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="seo" role="tab">
    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
    <?php esc_html_e( 'SEO', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="advanced" role="tab">
    <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
    <?php esc_html_e( 'Advanced', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="templates" role="tab">
    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
    <?php esc_html_e( 'Templates', 'evolving-soon' ); ?>
  </button>

  <button type="button" class="evso-tab-btn" data-tab="schedule" role="tab">
    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
    <?php esc_html_e( 'Schedule', 'evolving-soon' ); ?>
  </button>

</nav>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: GENERAL
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-general" class="evso-tab-panel is-active">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <h3><?php esc_html_e( 'General Settings', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label" for="evso-field-enabled">
          <?php esc_html_e( 'Maintenance Mode', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'When enabled, visitors see the maintenance page.', 'evolving-soon' ); ?></span>
        </label>
        <div>
          <label class="evso-switch">
            <input type="checkbox" id="evso-field-enabled" name="enabled" value="1" <?php checked( (bool) $s->get( 'enabled' ) ); ?>>
            <span class="evso-switch__slider"></span>
          </label>
        </div>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-site-title">
          <?php esc_html_e( 'Site Title', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Displayed in header / branding area.', 'evolving-soon' ); ?></span>
        </label>
        <input type="text" id="field-site-title" name="site_title" class="evso-input" value="<?php echo esc_attr( (string) $s->get( 'site_title' ) ); ?>">
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-site-subtitle">
          <?php esc_html_e( 'Site Subtitle / Tagline', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Short eyebrow text above the main heading.', 'evolving-soon' ); ?></span>
        </label>
        <input type="text" id="field-site-subtitle" name="site_subtitle" class="evso-input" value="<?php echo esc_attr( (string) $s->get( 'site_subtitle' ) ); ?>">
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-main-heading">
          <?php esc_html_e( 'Main Heading', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Large hero text. e.g. "Under Construction".', 'evolving-soon' ); ?></span>
        </label>
        <input type="text" id="field-main-heading" name="main_heading" class="evso-input" value="<?php echo esc_attr( (string) $s->get( 'main_heading' ) ); ?>">
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-sub-heading">
          <?php esc_html_e( 'Sub Heading / Description', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Paragraph below the headline.', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-sub-heading" name="sub_heading" class="evso-textarea" rows="3"><?php echo esc_textarea( (string) $s->get( 'sub_heading' ) ); ?></textarea>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-footer-text">
          <?php esc_html_e( 'Footer Copyright Text', 'evolving-soon' ); ?>
        </label>
        <input type="text" id="field-footer-text" name="footer_text" class="evso-input" value="<?php echo esc_attr( (string) $s->get( 'footer_text' ) ); ?>">
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: BRANDING
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-branding" class="evso-tab-panel">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
      <h3><?php esc_html_e( 'Logos & Images', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <?php
      $media_fields = [
        [ 'logo_id',     'Company Logo',        'Display your brand logo on the maintenance page.' ],
        [ 'favicon_id',  'Favicon',             'Browser tab icon. Recommended: 32×32 PNG.' ],
        [ 'bg_image_id', 'Background Image',    'Full-screen background. Recommended: 1920×1080+.' ],
        [ 'og_image_id', 'Open Graph Image',    'Social share preview image. Recommended: 1200×630.' ],
      ];
      foreach ( $media_fields as [ $key, $label, $desc ] ) :
        $preview_src = $media_url( $key );
      ?>
      <div class="evso-field">
        <label class="evso-label">
          <?php echo esc_html( $label ); ?>
          <span class="evso-desc-text"><?php echo esc_html( $desc ); ?></span>
        </label>
        <div>
          <input type="hidden" id="field-<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( (string) $s->get( $key ) ); ?>">
          <div class="evso-media-wrap">
            <img id="preview-<?php echo esc_attr( $key ); ?>" class="evso-media-preview<?php echo $preview_src ? ' has-image' : ''; ?>"
                 src="<?php echo esc_url( $preview_src ); ?>" alt="">
            <div class="evso-media-btns">
              <button type="button" class="evso-btn evso-btn--secondary evso-btn--sm evso-upload-btn"
                      data-target="field-<?php echo esc_attr( $key ); ?>"
                      data-preview="preview-<?php echo esc_attr( $key ); ?>">
                <?php esc_html_e( 'Select Image', 'evolving-soon' ); ?>
              </button>
              <button type="button" class="evso-btn evso-btn--ghost evso-btn--sm evso-remove-btn"
                      data-target="field-<?php echo esc_attr( $key ); ?>"
                      data-preview="preview-<?php echo esc_attr( $key ); ?>">
                <?php esc_html_e( 'Remove', 'evolving-soon' ); ?>
              </button>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>

  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><circle cx="13.5" cy="6.5" r=".5"/><circle cx="17.5" cy="10.5" r=".5"/><circle cx="8.5" cy="7.5" r=".5"/><circle cx="6.5" cy="12.5" r=".5"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg>
      <h3><?php esc_html_e( 'Colors & Gradients', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Primary Accent Color', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Buttons, highlights, badges.', 'evolving-soon' ); ?></span>
        </label>
        <div class="evso-color-wrap">
          <input type="color" class="evso-color-swatch" id="field-accent-color" name="accent_color" value="<?php echo esc_attr( (string) $s->get( 'accent_color', '#6366f1' ) ); ?>">
          <input type="text" class="evso-input evso-input--sm" value="<?php echo esc_attr( (string) $s->get( 'accent_color', '#6366f1' ) ); ?>"
                 oninput="document.getElementById('field-accent-color').value=this.value">
        </div>
      </div>

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Background Gradient From', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Used when no background image is set.', 'evolving-soon' ); ?></span>
        </label>
        <div class="evso-color-wrap">
          <input type="color" class="evso-color-swatch" id="field-bg-from" name="bg_gradient_from" value="<?php echo esc_attr( (string) $s->get( 'bg_gradient_from', '#0f0f23' ) ); ?>">
          <input type="text" class="evso-input evso-input--sm" value="<?php echo esc_attr( (string) $s->get( 'bg_gradient_from', '#0f0f23' ) ); ?>"
                 oninput="document.getElementById('field-bg-from').value=this.value">
        </div>
      </div>

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Background Gradient To', 'evolving-soon' ); ?>
        </label>
        <div class="evso-color-wrap">
          <input type="color" class="evso-color-swatch" id="field-bg-to" name="bg_gradient_to" value="<?php echo esc_attr( (string) $s->get( 'bg_gradient_to', '#1a1a3e' ) ); ?>">
          <input type="text" class="evso-input evso-input--sm" value="<?php echo esc_attr( (string) $s->get( 'bg_gradient_to', '#1a1a3e' ) ); ?>"
                 oninput="document.getElementById('field-bg-to').value=this.value">
        </div>
      </div>

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Overlay Color', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Tint applied over the background image.', 'evolving-soon' ); ?></span>
        </label>
        <div class="evso-color-wrap">
          <input type="color" class="evso-color-swatch" id="field-overlay-color" name="bg_overlay_color" value="<?php echo esc_attr( (string) $s->get( 'bg_overlay_color', '#000000' ) ); ?>">
          <input type="text" class="evso-input evso-input--sm" value="<?php echo esc_attr( (string) $s->get( 'bg_overlay_color', '#000000' ) ); ?>"
                 oninput="document.getElementById('field-overlay-color').value=this.value">
        </div>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-overlay-opacity">
          <?php esc_html_e( 'Overlay Opacity', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( '0 = transparent, 100 = fully opaque.', 'evolving-soon' ); ?></span>
        </label>
        <div class="evso-range-wrap">
          <input type="range" id="field-overlay-opacity" name="bg_overlay_opacity" class="evso-range"
                 min="0" max="100" value="<?php echo esc_attr( (string) $s->get( 'bg_overlay_opacity', 55 ) ); ?>">
          <span id="field-overlay-opacity-val" class="evso-range-val"><?php echo esc_html( (string) $s->get( 'bg_overlay_opacity', 55 ) ); ?>%</span>
        </div>
      </div>

    </div>
  </div>

  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><polyline points="4 7 4 4 20 4 20 7"/><line x1="9" y1="20" x2="15" y2="20"/><line x1="12" y1="4" x2="12" y2="20"/></svg>
      <h3><?php esc_html_e( 'Typography', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label" for="field-body-font">
          <?php esc_html_e( 'Body Font', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Used for paragraphs, contact info, etc.', 'evolving-soon' ); ?></span>
        </label>
        <select id="field-body-font" name="body_font" class="evso-select">
          <?php foreach ( $font_options as $val => $label ) : ?>
          <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $s->get( 'body_font', 'Inter' ), $val ); ?>><?php echo esc_html( $label ); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-heading-font">
          <?php esc_html_e( 'Heading Font', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Used for the main headline and titles.', 'evolving-soon' ); ?></span>
        </label>
        <select id="field-heading-font" name="heading_font" class="evso-select">
          <?php foreach ( $font_options as $val => $label ) : ?>
          <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $s->get( 'heading_font', 'Poppins' ), $val ); ?>><?php echo esc_html( $label ); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: CONTACT
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-contact" class="evso-tab-panel">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.63a16 16 0 0 0 6 6l.83-.83a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16"/></svg>
      <h3><?php esc_html_e( 'Contact Information', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <?php
      $contact_fields = [
        [ 'company_name',  'text',  'Company Name',    'Displayed in footer / branding.' ],
        [ 'contact_phone', 'tel',   'Contact Number',  'Shown as a clickable phone link.' ],
        [ 'whatsapp',      'tel',   'WhatsApp Number', 'Include country code, e.g. +971501234567.' ],
        [ 'email',         'email', 'Email Address',   'Shown as a mailto link.' ],
      ];
      foreach ( $contact_fields as [ $name, $type, $label, $desc ] ) :
      ?>
      <div class="evso-field">
        <label class="evso-label" for="field-<?php echo esc_attr( $name ); ?>">
          <?php echo esc_html( $label ); ?>
          <span class="evso-desc-text"><?php echo esc_html( $desc ); ?></span>
        </label>
        <input type="<?php echo esc_attr( $type ); ?>" id="field-<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>"
               class="evso-input" value="<?php echo esc_attr( (string) $s->get( $name ) ); ?>">
      </div>
      <?php endforeach; ?>

      <div class="evso-field">
        <label class="evso-label" for="field-address">
          <?php esc_html_e( 'Office Address', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Multi-line address displayed as text.', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-address" name="address" class="evso-textarea" rows="3"><?php echo esc_textarea( (string) $s->get( 'address' ) ); ?></textarea>
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: SOCIAL
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-social" class="evso-tab-panel">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
      <h3><?php esc_html_e( 'Social Media Links', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">
      <?php
      $social_fields = [
        [ 'social_facebook',  'Facebook',  'https://facebook.com/' ],
        [ 'social_instagram', 'Instagram', 'https://instagram.com/' ],
        [ 'social_linkedin',  'LinkedIn',  'https://linkedin.com/company/' ],
        [ 'social_tiktok',    'TikTok',    'https://tiktok.com/@' ],
        [ 'social_twitter',   'X/Twitter', 'https://x.com/' ],
        [ 'social_youtube',   'YouTube',   'https://youtube.com/' ],
      ];
      foreach ( $social_fields as [ $name, $label, $placeholder ] ) :
      ?>
      <div class="evso-field">
        <label class="evso-label" for="field-<?php echo esc_attr( $name ); ?>">
          <?php echo esc_html( $label ); ?>
        </label>
        <input type="url" id="field-<?php echo esc_attr( $name ); ?>" name="<?php echo esc_attr( $name ); ?>"
               class="evso-input" placeholder="<?php echo esc_attr( $placeholder ); ?>"
               value="<?php echo esc_attr( (string) $s->get( $name ) ); ?>">
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: CONTENT
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-content" class="evso-tab-panel">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><line x1="17" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="17" y1="18" x2="3" y2="18"/></svg>
      <h3><?php esc_html_e( 'Page Content', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label" for="field-content-text">
          <?php esc_html_e( 'Main Content Text', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Supporting paragraph below the headline.', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-content-text" name="content_text" class="evso-textarea" rows="4"><?php echo esc_textarea( (string) $s->get( 'content_text' ) ); ?></textarea>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-cta-text">
          <?php esc_html_e( 'CTA Button Text', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Leave blank to hide the button.', 'evolving-soon' ); ?></span>
        </label>
        <input type="text" id="field-cta-text" name="cta_text" class="evso-input" value="<?php echo esc_attr( (string) $s->get( 'cta_text' ) ); ?>">
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-cta-url">
          <?php esc_html_e( 'CTA Button URL', 'evolving-soon' ); ?>
        </label>
        <input type="url" id="field-cta-url" name="cta_url" class="evso-input" placeholder="https://"
               value="<?php echo esc_attr( (string) $s->get( 'cta_url' ) ); ?>">
      </div>

    </div>
  </div>

  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      <h3><?php esc_html_e( 'Countdown Timer', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Show Countdown Timer', 'evolving-soon' ); ?>
        </label>
        <label class="evso-switch">
          <input type="checkbox" name="show_countdown" value="1" <?php checked( (bool) $s->get( 'show_countdown' ) ); ?>>
          <span class="evso-switch__slider"></span>
        </label>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-launch-date">
          <?php esc_html_e( 'Launch Date', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'The countdown target date/time.', 'evolving-soon' ); ?></span>
        </label>
        <input type="datetime-local" id="field-launch-date" name="launch_date" class="evso-input"
               value="<?php echo esc_attr( (string) $s->get( 'launch_date' ) ); ?>">
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: SEO
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-seo" class="evso-tab-panel">

  <!-- Crawler blocking card -->
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <h3><?php esc_html_e( 'Search Engine Crawling', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Block Search Engine Indexing', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'When ON: sends noindex headers, noindex meta tag, and Disallow: / in robots.txt — prevents Google, Bing, and all crawlers from indexing the site.', 'evolving-soon' ); ?></span>
        </label>
        <label class="evso-switch">
          <input type="checkbox" name="seo_block_indexing" value="1" <?php checked( (bool) $s->get( 'seo_block_indexing', 1 ) ); ?>>
          <span class="evso-switch__slider"></span>
        </label>
      </div>

      <!-- Status indicators -->
      <div style="margin-top:.75rem;display:flex;flex-wrap:wrap;gap:.5rem;">
        <?php
        $indicators = [
          [ '503 Header',              'HTTP/1.1 503 + Retry-After sent to all visitors',                'always' ],
          [ 'X-Robots-Tag: noindex',   'HTTP header sent on the maintenance page',                       'always' ],
          [ '<meta robots noindex>',   'HTML meta tag injected into the maintenance page',               'always' ],
          [ 'robots.txt Disallow: /',  'robots.txt updated to block all crawlers while maintenance is on', 'toggle' ],
        ];
        foreach ( $indicators as [ $label, $desc, $type ] ) :
          $color = $type === 'always' ? '#22c55e' : ( (bool) $s->get('seo_block_indexing', 1) ? '#22c55e' : '#94a3b8' );
          $bg    = $type === 'always' ? '#dcfce7' : ( (bool) $s->get('seo_block_indexing', 1) ? '#dcfce7' : '#f1f5f9' );
          $bc    = $type === 'always' ? '#bbf7d0' : ( (bool) $s->get('seo_block_indexing', 1) ? '#bbf7d0' : '#e2e8f0' );
        ?>
        <span title="<?php echo esc_attr( $desc ); ?>"
              style="display:inline-flex;align-items:center;gap:.35rem;font-size:.73rem;font-weight:600;padding:.3rem .75rem;border-radius:9999px;background:<?php echo esc_attr( $bg ); ?>;color:<?php echo esc_attr( $color ); ?>;border:1px solid <?php echo esc_attr( $bc ); ?>;">
          <span style="width:6px;height:6px;border-radius:50%;background:currentColor;flex-shrink:0"></span>
          <?php echo esc_html( $label ); ?>
        </span>
        <?php endforeach; ?>
      </div>

      <p style="font-size:.78rem;color:#64748b;margin-top:.75rem;padding:.75rem;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;line-height:1.6;">
        <strong><?php esc_html_e( 'How it works:', 'evolving-soon' ); ?></strong><br>
        <?php esc_html_e( 'While maintenance mode is active, the plugin automatically sends a 503 status code (telling search engines this is temporary), plus the X-Robots-Tag noindex header on every request. These are always enforced. The robots.txt block is an additional layer controlled by the toggle above.', 'evolving-soon' ); ?>
      </p>

    </div>
  </div>

  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <h3><?php esc_html_e( 'SEO & Meta Tags', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label" for="field-meta-title">
          <?php esc_html_e( 'Meta Title', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Browser tab title. Recommended: 50–60 chars.', 'evolving-soon' ); ?></span>
        </label>
        <input type="text" id="field-meta-title" name="meta_title" class="evso-input"
               value="<?php echo esc_attr( (string) $s->get( 'meta_title' ) ); ?>">
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-meta-description">
          <?php esc_html_e( 'Meta Description', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Recommended: 150–160 chars.', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-meta-description" name="meta_description" class="evso-textarea" rows="3"><?php echo esc_textarea( (string) $s->get( 'meta_description' ) ); ?></textarea>
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: ADVANCED
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-advanced" class="evso-tab-panel">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      <h3><?php esc_html_e( 'Access Control', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label" for="field-excluded-urls">
          <?php esc_html_e( 'Excluded URLs', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'One per line. Supports * wildcards. e.g. /my-page or /api/*', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-excluded-urls" name="excluded_urls" class="evso-textarea evso-textarea--code" rows="5" placeholder="/contact&#10;/api/*&#10;/my-special-page"><?php echo esc_textarea( (string) $s->get( 'excluded_urls' ) ); ?></textarea>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-whitelisted-ips">
          <?php esc_html_e( 'IP Whitelist', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'One IP per line. CIDR ranges supported. e.g. 192.168.1.0/24', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-whitelisted-ips" name="whitelisted_ips" class="evso-textarea evso-textarea--code" rows="4" placeholder="203.0.113.5&#10;192.168.1.0/24"><?php echo esc_textarea( (string) $s->get( 'whitelisted_ips' ) ); ?></textarea>
      </div>

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Allow by User Role', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Selected roles bypass maintenance mode.', 'evolving-soon' ); ?></span>
        </label>
        <div class="evso-checkbox-group">
          <?php
          $allowed_roles = (array) $s->get( 'allowed_roles', [] );
          $wp_roles      = wp_roles();
          foreach ( $wp_roles->roles as $role_key => $role_data ) :
            if ( 'administrator' === $role_key ) continue; // Admins always bypass.
          ?>
          <label class="evso-checkbox-pill">
            <input type="checkbox" name="allowed_roles[]" value="<?php echo esc_attr( $role_key ); ?>"
                   <?php checked( in_array( $role_key, $allowed_roles, true ) ); ?>>
            <?php echo esc_html( translate_user_role( $role_data['name'] ) ); ?>
          </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-retry-after">
          <?php esc_html_e( 'Retry-After (seconds)', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'HTTP header hint for crawlers. Default: 3600 (1 hour).', 'evolving-soon' ); ?></span>
        </label>
        <input type="number" id="field-retry-after" name="retry_after" class="evso-input evso-input--sm"
               min="60" max="86400" value="<?php echo esc_attr( (string) $s->get( 'retry_after', 3600 ) ); ?>">
      </div>

    </div>
  </div>

  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
      <h3><?php esc_html_e( 'Custom Code', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label" for="field-custom-css">
          <?php esc_html_e( 'Custom CSS', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Applied to the maintenance page only.', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-custom-css" name="custom_css" class="evso-textarea evso-textarea--code" rows="8" placeholder="/* Your custom CSS here */
.evso-headline { color: #fff; }"><?php echo esc_textarea( (string) $s->get( 'custom_css' ) ); ?></textarea>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-custom-js">
          <?php esc_html_e( 'Custom JavaScript', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Added before </body> on the maintenance page.', 'evolving-soon' ); ?></span>
        </label>
        <textarea id="field-custom-js" name="custom_js" class="evso-textarea evso-textarea--code" rows="6" placeholder="// Your custom JS here"><?php echo esc_textarea( (string) $s->get( 'custom_js' ) ); ?></textarea>
      </div>

    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: TEMPLATES
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-templates" class="evso-tab-panel">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
      <h3><?php esc_html_e( 'Select Template', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">
      <p style="font-size:.875rem;color:#64748b;margin-bottom:1.25rem;"><?php esc_html_e( 'Choose a design template for your maintenance page. Each has a unique premium layout.', 'evolving-soon' ); ?></p>

      <?php
      $current_tpl = (string) $s->get( 'template', 'minimal' );
      $templates   = [
        'minimal'   => [ 'Minimal Dark',      'evso-thumb-minimal',   '🌙', 'Centered dark layout with glassmorphism cards and particle effects.' ],
        'split'     => [ 'Split Screen',       'evso-thumb-split',     '⟺', 'Left content panel + right visual panel. Clean & modern.' ],
        'corporate' => [ 'Corporate',          'evso-thumb-corporate', '🏢', 'Light professional layout with progress bar and contact cards.' ],
        'dark'      => [ 'Luxury Dark',        'evso-thumb-dark',      '✦', 'Deep dark premium with glassmorphism card and radial glows.' ],
        'agency'    => [ 'Creative Agency',    'evso-thumb-agency',    '⚡', 'Bold agency style with animated blobs and oversized type.' ],
        'tech'      => [ 'Tech / Cyberpunk',   'evso-thumb-tech',      '⌨', 'Matrix rain + glitch headline + terminal UI. Full animated.' ],
        'workshop'  => [ 'Developer Workshop', 'evso-thumb-workshop',  '☕', 'Warm illustrated scene: animated developer, typing code, sound toggle. Follows your accent color.' ],
      ];
      ?>
      <div class="evso-template-grid">
        <?php foreach ( $templates as $key => [ $name, $thumb_class, $emoji, $desc ] ) : ?>
        <label class="evso-template-option <?php echo $current_tpl === $key ? 'is-selected' : ''; ?>">
          <input type="radio" name="template" value="<?php echo esc_attr( $key ); ?>" <?php checked( $current_tpl, $key ); ?>>
          <div class="evso-template-thumb <?php echo esc_attr( $thumb_class ); ?>">
            <span style="font-size:2.5rem;z-index:1;position:relative"><?php echo $emoji; // phpcs:ignore ?></span>
          </div>
          <div class="evso-template-label">
            <span><?php echo esc_html( $name ); ?></span>
            <span class="evso-check"></span>
          </div>
        </label>
        <?php endforeach; ?>
      </div>

      <div style="margin-top:1.25rem;padding:1rem;background:#f8fafc;border-radius:8px;border:1px solid #e2e8f0;font-size:.8rem;color:#64748b;">
        <strong style="color:#0f172a"><?php esc_html_e( 'Custom Templates:', 'evolving-soon' ); ?></strong>
        <?php esc_html_e( 'Place custom template files in your theme folder at', 'evolving-soon' ); ?>
        <code style="background:#e2e8f0;padding:.1rem .35rem;border-radius:4px;font-size:.78rem">/your-theme/evso-templates/template-{name}.php</code>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════════════════════
     TAB: SCHEDULE
══════════════════════════════════════════════════════════════════════════ -->
<div id="evso-tab-schedule" class="evso-tab-panel">
  <div class="evso-card">
    <div class="evso-card__head">
      <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      <h3><?php esc_html_e( 'Scheduled Maintenance', 'evolving-soon' ); ?></h3>
    </div>
    <div class="evso-card__body">

      <div class="evso-field">
        <label class="evso-label">
          <?php esc_html_e( 'Enable Scheduled Mode', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Automatically enable maintenance within the date range below.', 'evolving-soon' ); ?></span>
        </label>
        <label class="evso-switch">
          <input type="checkbox" name="scheduled_enabled" value="1" <?php checked( (bool) $s->get( 'scheduled_enabled' ) ); ?>>
          <span class="evso-switch__slider"></span>
        </label>
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-scheduled-start">
          <?php esc_html_e( 'Start Date & Time', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Leave blank for no start limit.', 'evolving-soon' ); ?></span>
        </label>
        <input type="datetime-local" id="field-scheduled-start" name="scheduled_start" class="evso-input"
               value="<?php echo esc_attr( (string) $s->get( 'scheduled_start' ) ); ?>">
      </div>

      <div class="evso-field">
        <label class="evso-label" for="field-scheduled-end">
          <?php esc_html_e( 'End Date & Time', 'evolving-soon' ); ?>
          <span class="evso-desc-text"><?php esc_html_e( 'Leave blank for no end limit.', 'evolving-soon' ); ?></span>
        </label>
        <input type="datetime-local" id="field-scheduled-end" name="scheduled_end" class="evso-input"
               value="<?php echo esc_attr( (string) $s->get( 'scheduled_end' ) ); ?>">
      </div>

      <div style="padding:1rem;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;font-size:.82rem;color:#92400e;margin-top:.5rem">
        <strong><?php esc_html_e( 'Note:', 'evolving-soon' ); ?></strong>
        <?php esc_html_e( 'Scheduled mode uses your server time. Admin users always bypass maintenance regardless of schedule.', 'evolving-soon' ); ?>
      </div>

    </div>
  </div>
</div>

</form><!-- end #evso-settings-form -->

<!-- ── Action bar ────────────────────────────────────────────────────────── -->
<div class="evso-action-bar">
  <div class="evso-action-bar__left">
    <button type="button" id="evso-export-btn" class="evso-btn evso-btn--ghost">
      <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      <?php esc_html_e( 'Export', 'evolving-soon' ); ?>
    </button>
    <button type="button" id="evso-import-btn" class="evso-btn evso-btn--ghost">
      <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
      <?php esc_html_e( 'Import', 'evolving-soon' ); ?>
    </button>
    <button type="button" id="evso-reset-btn" class="evso-btn evso-btn--danger">
      <svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.9L1 10"/></svg>
      <?php esc_html_e( 'Reset Defaults', 'evolving-soon' ); ?>
    </button>
  </div>

  <div class="evso-action-bar__right">
    <button type="button" id="evso-save-btn" class="evso-btn evso-btn--primary">
      <span class="evso-btn__spinner"></span>
      <svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
      <?php esc_html_e( 'Save Changes', 'evolving-soon' ); ?>
    </button>
  </div>
</div>

</div><!-- end #evso-app -->
