<?php
declare( strict_types=1 );
/** @var \EvolvingSoon\Frontend\Renderer $this */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$accent      = $this->get_accent_color();
// Derive a "tech green" or use accent for neon color
$neon        = '#00ff88';
$neon_dim    = '#00cc66';
$accent_rgb  = implode( ',', array_map( 'hexdec', str_split( ltrim( $accent, '#' ), 2 ) ) );
$logo_url    = $this->attachment_url( 'logo_id' );
$favicon_url = $this->attachment_url( 'favicon_id' );
$og_image    = $this->attachment_url( 'og_image_id' );
$socials     = $this->get_social_links();
$contacts    = $this->get_contact_items();
$font_url    = $this->get_google_fonts_url();
$head_font   = esc_attr( $this->get( 'heading_font', 'Poppins' ) );
$cta_url     = (string) $this->get( 'cta_url', '' );
$cta_text    = (string) $this->get( 'cta_text', '' );
$custom_css  = $this->get( 'custom_css', '' );
$custom_js   = $this->get( 'custom_js', '' );
$has_cd      = $this->has_countdown();
$launch_date = esc_attr( (string) $this->get( 'launch_date', '' ) );
$lang        = esc_attr( str_replace( '_', '-', is_callable( 'get_locale' ) ? get_locale() : 'en' ) );
$company     = esc_html( (string) $this->get( 'company_name', '' ) );
$headline    = esc_html( (string) $this->get( 'main_heading', 'Under Construction' ) );
$sub_heading = wp_kses_post( (string) $this->get( 'sub_heading' ) );
$subtitle    = esc_html( (string) $this->get( 'site_subtitle', '' ) );
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php $this->e( 'meta_title', 'Under Construction' ); ?></title>
<meta name="description" content="<?php $this->e( 'meta_description' ); ?>">
<meta name="robots" content="noindex,nofollow">
<?php if ( $favicon_url ) : ?><link rel="icon" href="<?php echo esc_url( $favicon_url ); ?>"><?php endif; ?>
<?php if ( $og_image ) : ?><meta property="og:image" content="<?php echo esc_url( $og_image ); ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?php echo esc_url( $font_url ); ?>" rel="stylesheet">
<style>
/* ── Reset & base ─────────────────────────────── */
:root {
  --neon:      <?php echo $neon; ?>;
  --neon-dim:  <?php echo $neon_dim; ?>;
  --accent:    <?php echo $accent; ?>;
  --accent-rgb:<?php echo $accent_rgb; ?>;
  --head-font: '<?php echo $head_font; ?>',system-ui,sans-serif;
  --bg:        #000810;
  --panel-bg:  rgba(0,20,10,.75);
  --border:    rgba(0,255,136,.18);
  --text:      #c8ffd4;
  --text-dim:  rgba(180,255,200,.55);
}
*,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
html { scroll-behavior:smooth; }
body {
  background: var(--bg);
  color: var(--text);
  font-family: 'Courier New', Courier, monospace;
  min-height: 100vh;
  overflow-x: hidden;
  position: relative;
}

/* ── Matrix canvas ────────────────────────────── */
#evso-matrix {
  position: fixed;
  inset: 0;
  z-index: 0;
  opacity: .35;
}

/* ── Scanlines overlay ────────────────────────── */
.evso-scanlines {
  position: fixed;
  inset: 0;
  z-index: 1;
  pointer-events: none;
  background: repeating-linear-gradient(
    0deg,
    transparent,
    transparent 3px,
    rgba(0,0,0,.08) 3px,
    rgba(0,0,0,.08) 4px
  );
}

/* ── CRT vignette ─────────────────────────────── */
.evso-vignette {
  position: fixed;
  inset: 0;
  z-index: 1;
  pointer-events: none;
  background: radial-gradient(
    ellipse at center,
    transparent 60%,
    rgba(0,0,0,.6) 100%
  );
}

/* ── Floating hex decorations ─────────────────── */
.evso-hex-bg {
  position: fixed;
  inset: 0;
  z-index: 1;
  pointer-events: none;
  overflow: hidden;
}
.evso-hex-bg span {
  position: absolute;
  font-size: .65rem;
  color: rgba(0,255,136,.08);
  font-family: 'Courier New', monospace;
  white-space: nowrap;
  animation: hex-float linear infinite;
  user-select: none;
}
@keyframes hex-float {
  from { transform: translateY(110vh) rotate(0deg); opacity: 0; }
  5%   { opacity: 1; }
  95%  { opacity: .6; }
  to   { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
}

/* ── Page layout ──────────────────────────────── */
.evso-page {
  position: relative;
  z-index: 2;
  min-height: 100vh;
  display: grid;
  grid-template-rows: auto 1fr auto;
  padding: 1.5rem;
}

/* ── Top bar ──────────────────────────────────── */
.evso-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: .75rem 1.5rem;
  border: 1px solid var(--border);
  border-radius: 8px;
  background: var(--panel-bg);
  backdrop-filter: blur(12px);
  margin-bottom: 1.5rem;
  animation: tech-in .6s ease both;
}
.evso-topbar__logo img {
  max-height: 36px;
  max-width: 160px;
  object-fit: contain;
}
.evso-topbar__brand {
  font-family: var(--head-font);
  font-weight: 700;
  font-size: .9rem;
  color: var(--neon);
  letter-spacing: .05em;
}
.evso-topbar__status {
  display: flex;
  align-items: center;
  gap: .5rem;
  font-size: .72rem;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--text-dim);
}
.evso-topbar__dot {
  width: 7px; height: 7px;
  border-radius: 50%;
  background: var(--neon);
  box-shadow: 0 0 8px var(--neon);
  animation: blink-dot 1.5s ease-in-out infinite;
}
@keyframes blink-dot {
  0%,100% { opacity: 1; box-shadow: 0 0 8px var(--neon); }
  50%     { opacity: .4; box-shadow: none; }
}

/* ── Main terminal card ───────────────────────── */
main {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem 0;
}
.evso-terminal {
  width: 100%;
  max-width: 760px;
  background: var(--panel-bg);
  border: 1px solid var(--border);
  border-radius: 12px;
  backdrop-filter: blur(20px);
  box-shadow:
    0 0 0 1px rgba(0,255,136,.06),
    0 0 40px rgba(0,255,136,.06),
    0 30px 60px rgba(0,0,0,.5),
    inset 0 1px 0 rgba(0,255,136,.12);
  overflow: hidden;
  animation: tech-in .8s .1s cubic-bezier(.22,1,.36,1) both;
}
@keyframes tech-in {
  from { opacity:0; transform:translateY(32px) scale(.98); }
  to   { opacity:1; transform:none; }
}

/* Terminal title bar */
.evso-terminal__bar {
  display: flex;
  align-items: center;
  gap: .5rem;
  padding: .75rem 1.25rem;
  background: rgba(0,255,136,.05);
  border-bottom: 1px solid var(--border);
}
.evso-terminal__dots {
  display: flex;
  gap: .4rem;
}
.evso-terminal__dots span {
  width: 11px; height: 11px;
  border-radius: 50%;
}
.evso-terminal__dots span:nth-child(1) { background: #ff5f57; box-shadow: 0 0 6px #ff5f57; }
.evso-terminal__dots span:nth-child(2) { background: #febc2e; box-shadow: 0 0 6px #febc2e; }
.evso-terminal__dots span:nth-child(3) { background: #28c840; box-shadow: 0 0 6px #28c840; }
.evso-terminal__title {
  flex: 1;
  text-align: center;
  font-size: .72rem;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--text-dim);
}
.evso-terminal__conn {
  font-size: .65rem;
  color: var(--neon-dim);
  letter-spacing: .08em;
}

/* Terminal body */
.evso-terminal__body {
  padding: 2rem 2.5rem 2.5rem;
}

/* Prompt line */
.evso-prompt {
  display: flex;
  align-items: center;
  gap: .5rem;
  font-size: .8rem;
  color: var(--text-dim);
  margin-bottom: .5rem;
  animation: tech-in .6s .3s ease both;
}
.evso-prompt__sym { color: var(--neon); }
.evso-prompt__text {
  overflow: hidden;
  white-space: nowrap;
  border-right: 2px solid var(--neon);
  width: 0;
  animation: typewriter 1.8s .4s steps(30) forwards, cursor-blink .8s step-end infinite;
}
@keyframes typewriter {
  to { width: 100%; }
}
@keyframes cursor-blink {
  0%,100% { border-color: var(--neon); }
  50%     { border-color: transparent; }
}

/* Glitch headline */
.evso-headline {
  font-family: var(--head-font);
  font-size: clamp(2rem,6vw,4rem);
  font-weight: 800;
  letter-spacing: -.02em;
  line-height: 1.05;
  margin: 1.25rem 0 1rem;
  color: #fff;
  position: relative;
  animation: tech-in .6s .5s ease both;
}
.evso-headline::before,
.evso-headline::after {
  content: attr(data-text);
  position: absolute;
  inset: 0;
  font: inherit;
}
.evso-headline::before {
  color: #0ff;
  animation: glitch-top 3.5s .8s infinite;
  clip-path: polygon(0 0,100% 0,100% 35%,0 35%);
}
.evso-headline::after {
  color: #f0f;
  animation: glitch-bot 3.5s 1s infinite;
  clip-path: polygon(0 65%,100% 65%,100% 100%,0 100%);
}
@keyframes glitch-top {
  0%,90%,100% { transform:none; opacity:0; }
  91%          { transform:translate(-3px,0); opacity:.7; }
  92%          { transform:translate(3px,0);  opacity:.7; }
  93%          { transform:translate(-2px,0); opacity:.8; }
  94%          { transform:none;              opacity:0; }
}
@keyframes glitch-bot {
  0%,86%,100% { transform:none; opacity:0; }
  87%          { transform:translate(4px,1px);  opacity:.7; }
  88%          { transform:translate(-4px,-1px); opacity:.7; }
  89%          { transform:translate(2px,0);     opacity:.5; }
  90%          { transform:none;                 opacity:0; }
}

/* Description */
.evso-desc {
  font-size: .9rem;
  color: var(--text-dim);
  line-height: 1.75;
  max-width: 560px;
  margin-bottom: 2rem;
  animation: tech-in .6s .6s ease both;
}

/* ── Countdown ────────────────────────────────── */
.evso-countdown {
  display: flex;
  gap: .75rem;
  flex-wrap: wrap;
  margin-bottom: 2rem;
  animation: tech-in .6s .65s ease both;
}
.evso-cd-unit {
  border: 1px solid var(--border);
  border-radius: 8px;
  padding: .85rem 1.1rem;
  min-width: 76px;
  text-align: center;
  background: rgba(0,255,136,.04);
  position: relative;
  overflow: hidden;
}
.evso-cd-unit::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--neon), transparent);
}
.evso-cd-num {
  display: block;
  font-family: 'Courier New', monospace;
  font-size: 2rem;
  font-weight: 700;
  color: var(--neon);
  text-shadow: 0 0 16px rgba(0,255,136,.5);
  line-height: 1;
}
.evso-cd-label {
  display: block;
  font-size: .58rem;
  letter-spacing: .15em;
  text-transform: uppercase;
  color: var(--text-dim);
  margin-top: .35rem;
}

/* ── CTA button ───────────────────────────────── */
.evso-cta {
  margin-bottom: 2rem;
  animation: tech-in .6s .7s ease both;
}
.evso-btn {
  display: inline-flex;
  align-items: center;
  gap: .5rem;
  background: transparent;
  color: var(--neon);
  text-decoration: none;
  font-family: 'Courier New', monospace;
  font-size: .85rem;
  font-weight: 700;
  letter-spacing: .08em;
  padding: .75rem 1.75rem;
  border: 1px solid var(--neon);
  border-radius: 6px;
  transition: all .2s ease;
  position: relative;
  overflow: hidden;
}
.evso-btn::before {
  content: '';
  position: absolute;
  inset: 0;
  background: var(--neon);
  transform: translateX(-101%);
  transition: transform .25s ease;
}
.evso-btn:hover::before { transform: translateX(0); }
.evso-btn:hover { color: #000; box-shadow: 0 0 24px rgba(0,255,136,.4); }
.evso-btn span { position: relative; }

/* ── Divider ──────────────────────────────────── */
.evso-div {
  display: flex;
  align-items: center;
  gap: .75rem;
  margin: 1.75rem 0;
  color: var(--text-dim);
  font-size: .65rem;
  letter-spacing: .14em;
  text-transform: uppercase;
}
.evso-div::before, .evso-div::after {
  content: '';
  flex: 1;
  height: 1px;
  background: var(--border);
}

/* ── Contact ──────────────────────────────────── */
.evso-contact {
  display: flex;
  flex-wrap: wrap;
  gap: .5rem 1.5rem;
  margin-bottom: 1.75rem;
  animation: tech-in .6s .75s ease both;
}
.evso-contact a,
.evso-contact span {
  display: flex;
  align-items: center;
  gap: .4rem;
  font-size: .78rem;
  color: var(--text-dim);
  text-decoration: none;
  transition: color .2s;
  font-family: 'Courier New', monospace;
}
.evso-contact a:hover { color: var(--neon); }
.evso-contact svg {
  width: 14px; height: 14px;
  stroke: currentColor; fill: none;
  stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round;
}
.evso-contact a:hover svg { filter: drop-shadow(0 0 4px var(--neon)); }

/* ── Social ───────────────────────────────────── */
.evso-social {
  display: flex;
  gap: .6rem;
  animation: tech-in .6s .8s ease both;
}
.evso-social a {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 38px; height: 38px;
  border-radius: 8px;
  border: 1px solid var(--border);
  background: rgba(0,255,136,.03);
  color: var(--text-dim);
  text-decoration: none;
  transition: all .2s ease;
}
.evso-social a:hover {
  border-color: var(--neon);
  color: var(--neon);
  box-shadow: 0 0 16px rgba(0,255,136,.2), inset 0 0 16px rgba(0,255,136,.05);
  transform: translateY(-3px);
}
.evso-social svg {
  width: 14px; height: 14px;
  stroke: currentColor; fill: none;
  stroke-width: 1.75; stroke-linecap: round; stroke-linejoin: round;
}

/* ── Footer ───────────────────────────────────── */
footer {
  position: relative;
  z-index: 2;
  text-align: center;
  padding: 1.25rem;
  font-size: .72rem;
  color: rgba(0,255,136,.2);
  letter-spacing: .06em;
  animation: tech-in .6s 1s ease both;
}

/* ── Responsive ───────────────────────────────── */
@media (max-width: 640px) {
  .evso-page { padding: .75rem; }
  .evso-terminal__body { padding: 1.5rem 1.25rem; }
  .evso-topbar { flex-direction:column; gap:.5rem; text-align:center; }
  .evso-countdown { gap:.5rem; }
  .evso-cd-unit { min-width:64px; padding:.7rem .85rem; }
  .evso-cd-num { font-size:1.6rem; }
}
</style>
<?php if ( $custom_css ) : ?>
<style><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore ?></style>
<?php endif; ?>
</head>
<body>

<!-- Matrix rain canvas -->
<canvas id="evso-matrix" aria-hidden="true"></canvas>
<!-- Scanlines & vignette -->
<div class="evso-scanlines" aria-hidden="true"></div>
<div class="evso-vignette" aria-hidden="true"></div>

<!-- Floating hex strings -->
<div class="evso-hex-bg" aria-hidden="true" id="evso-hex-bg"></div>

<div class="evso-page">

  <!-- Top bar -->
  <header class="evso-topbar">
    <div class="evso-topbar__logo">
      <?php if ( $logo_url ) : ?>
      <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo $company; ?>" loading="eager">
      <?php else : ?>
      <span class="evso-topbar__brand"><?php echo $company ?: 'SYSTEM'; ?></span>
      <?php endif; ?>
    </div>
    <div class="evso-topbar__status">
      <span class="evso-topbar__dot"></span>
      <?php echo esc_html( $subtitle ?: 'MAINTENANCE MODE' ); ?>
    </div>
  </header>

  <!-- Terminal window -->
  <main>
    <div class="evso-terminal" role="main">

      <!-- Title bar -->
      <div class="evso-terminal__bar" aria-hidden="true">
        <div class="evso-terminal__dots">
          <span></span><span></span><span></span>
        </div>
        <span class="evso-terminal__title">system_maintenance.sh — bash</span>
        <span class="evso-terminal__conn">SSH SECURE</span>
      </div>

      <!-- Body -->
      <div class="evso-terminal__body">

        <!-- Animated prompt -->
        <p class="evso-prompt" aria-label="Terminal prompt">
          <span class="evso-prompt__sym">root@system:~$</span>
          <span class="evso-prompt__text">./maintenance --mode=active --eta=soon</span>
        </p>

        <!-- Glitched headline -->
        <h1 class="evso-headline" data-text="<?php echo $headline; ?>"><?php echo $headline; ?></h1>

        <!-- Description -->
        <p class="evso-desc"><?php echo $sub_heading; ?></p>

        <!-- Countdown -->
        <?php if ( $has_cd ) : ?>
        <div class="evso-countdown" id="evso-countdown" data-target="<?php echo $launch_date; ?>" role="timer" aria-label="Countdown to launch">
          <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-d">00</span><span class="evso-cd-label">Days</span></div>
          <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-h">00</span><span class="evso-cd-label">Hours</span></div>
          <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-m">00</span><span class="evso-cd-label">Min</span></div>
          <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-s">00</span><span class="evso-cd-label">Sec</span></div>
        </div>
        <?php endif; ?>

        <!-- CTA -->
        <?php if ( $cta_text && $cta_url ) : ?>
        <div class="evso-cta">
          <a href="<?php echo esc_url( $cta_url ); ?>" class="evso-btn" rel="noopener">
            <span>&gt; <?php echo esc_html( $cta_text ); ?></span>
          </a>
        </div>
        <?php endif; ?>

        <!-- Contact -->
        <?php if ( $contacts ) : ?>
        <div class="evso-div">CONTACT</div>
        <address class="evso-contact" style="font-style:normal">
          <?php foreach ( $contacts as $c ) :
            $icon = match( $c['type'] ) {
              'phone'    => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.63a16 16 0 0 0 6 6l.83-.83a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16"/>',
              'whatsapp' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
              'email'    => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
              default    => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
            };
          ?>
          <?php if ( $c['href'] ) : ?>
          <a href="<?php echo esc_url( $c['href'] ); ?>" rel="noopener noreferrer">
            <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon; // phpcs:ignore ?></svg>
            <?php echo esc_html( $c['value'] ); ?>
          </a>
          <?php else : ?>
          <span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon; // phpcs:ignore ?></svg>
            <?php echo esc_html( $c['value'] ); ?>
          </span>
          <?php endif; ?>
          <?php endforeach; ?>
        </address>
        <?php endif; ?>

        <!-- Social -->
        <?php if ( $socials ) : ?>
        <nav class="evso-social" aria-label="Social media">
          <?php foreach ( $socials as $data ) : ?>
          <a href="<?php echo esc_url( $data['url'] ); ?>" aria-label="<?php echo esc_attr( $data['label'] ); ?>" rel="noopener noreferrer" target="_blank">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $data['path'] ); ?>"/></svg>
          </a>
          <?php endforeach; ?>
        </nav>
        <?php endif; ?>

      </div><!-- /.evso-terminal__body -->
    </div><!-- /.evso-terminal -->
  </main>

  <footer><?php echo wp_kses_post( (string) $this->get( 'footer_text' ) ); ?></footer>

</div><!-- /.evso-page -->

<!-- ── Scripts ─────────────────────────────────────────────────────────── -->
<script>
(function(){
'use strict';

/* ── Matrix rain ───────────────────────────────────────────────────── */
var canvas = document.getElementById('evso-matrix');
var ctx    = canvas.getContext('2d');

function resize() {
  canvas.width  = window.innerWidth;
  canvas.height = window.innerHeight;
}
resize();
window.addEventListener('resize', resize, { passive:true });

var chars   = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$%<>{}[]|;:,.?/\\~`ΑΒΓΔΕΖΗΘΙΚΛΜΝΞΠΡΣΤΦΨΩαβγδεζθκλμξπρσφψω01';
var fontSize = 13;
var cols, drops;

function initDrops() {
  cols  = Math.floor(canvas.width / fontSize);
  drops = new Array(cols).fill(1).map(function(){ return Math.random() * -50; });
}
initDrops();
window.addEventListener('resize', initDrops, { passive:true });

function drawMatrix() {
  ctx.fillStyle = 'rgba(0,8,16,.06)';
  ctx.fillRect(0, 0, canvas.width, canvas.height);
  ctx.font = fontSize + 'px "Courier New",monospace';
  for (var i = 0; i < drops.length; i++) {
    var ch = chars[Math.floor(Math.random() * chars.length)];
    // Brighter "head" character
    if (Math.random() > .98) {
      ctx.fillStyle = '#fff';
    } else {
      var alpha = Math.random() * .5 + .3;
      ctx.fillStyle = 'rgba(0,255,136,' + alpha + ')';
    }
    ctx.fillText(ch, i * fontSize, drops[i] * fontSize);
    if (drops[i] * fontSize > canvas.height && Math.random() > .975) {
      drops[i] = 0;
    }
    drops[i] += .4 + Math.random() * .3;
  }
}
setInterval(drawMatrix, 40);

/* ── Floating hex strings ──────────────────────────────────────────── */
var hexContainer = document.getElementById('evso-hex-bg');
var hexChars     = '0123456789ABCDEF';
function randHex(len) {
  var s = '0x';
  for (var i=0;i<len;i++) s+=hexChars[Math.floor(Math.random()*16)];
  return s;
}
for (var h = 0; h < 28; h++) {
  var el = document.createElement('span');
  el.textContent = randHex(Math.floor(Math.random()*8+4));
  el.style.left  = Math.random()*100+'%';
  el.style.animationDuration  = (Math.random()*20+15)+'s';
  el.style.animationDelay     = (Math.random()*20)+'s';
  hexContainer.appendChild(el);
}

/* ── Countdown timer ───────────────────────────────────────────────── */
<?php if ( $has_cd ) : ?>
var cdTarget = new Date('<?php echo esc_js( $launch_date ); ?>').getTime();
var z = function(n){ return String(n).padStart(2,'0'); };
function tickCountdown() {
  var diff = cdTarget - Date.now();
  if (diff <= 0) return;
  document.getElementById('evso-cd-d').textContent = z(Math.floor(diff/864e5));
  document.getElementById('evso-cd-h').textContent = z(Math.floor(diff%864e5/36e5));
  document.getElementById('evso-cd-m').textContent = z(Math.floor(diff%36e5/6e4));
  document.getElementById('evso-cd-s').textContent = z(Math.floor(diff%6e4/1e3));
}
setInterval(tickCountdown, 1000); tickCountdown();
<?php endif; ?>

/* ── Randomize hex strings every 4s ───────────────────────────────── */
setInterval(function(){
  var spans = hexContainer.querySelectorAll('span');
  spans.forEach(function(s){
    if (Math.random() > .7) s.textContent = randHex(Math.floor(Math.random()*8+4));
  });
}, 4000);

})();
</script>
<?php if ( $custom_js ) : ?>
<script><?php echo $custom_js; // phpcs:ignore ?></script>
<?php endif; ?>
</body>
</html>
