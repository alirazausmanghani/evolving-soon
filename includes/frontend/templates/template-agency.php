<?php
declare( strict_types=1 );
/** @var \EvolvingSoon\Frontend\Renderer $this */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$accent      = $this->get_accent_color();
$accent_rgb  = implode( ',', array_map( 'hexdec', str_split( ltrim( $accent, '#' ), 2 ) ) );
$overlay     = $this->get_overlay_rgba();
$bg_image    = $this->attachment_url( 'bg_image_id' );
$logo_url    = $this->attachment_url( 'logo_id' );
$favicon_url = $this->attachment_url( 'favicon_id' );
$og_image    = $this->attachment_url( 'og_image_id' );
$socials     = $this->get_social_links();
$contacts    = $this->get_contact_items();
$font_url    = $this->get_google_fonts_url();
$body_font   = esc_attr( $this->get( 'body_font', 'Inter' ) );
$head_font   = esc_attr( $this->get( 'heading_font', 'Poppins' ) );
$grad_from   = esc_attr( $this->get( 'bg_gradient_from', '#0f0f23' ) );
$grad_to     = esc_attr( $this->get( 'bg_gradient_to', '#1a1a3e' ) );
$cta_url     = (string) $this->get( 'cta_url', '' );
$cta_text    = (string) $this->get( 'cta_text', '' );
$custom_css  = $this->get( 'custom_css', '' );
$custom_js   = $this->get( 'custom_js', '' );
$has_cd      = $this->has_countdown();
$launch_date = esc_attr( (string) $this->get( 'launch_date', '' ) );
$lang        = esc_attr( str_replace( '_', '-', is_callable( 'get_locale' ) ? get_locale() : 'en' ) );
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
:root{
  --accent:<?php echo $accent; ?>;
  --accent-rgb:<?php echo $accent_rgb; ?>;
  --body-font:'<?php echo $body_font; ?>',system-ui,sans-serif;
  --head-font:'<?php echo $head_font; ?>',system-ui,sans-serif;
  --grad-from:<?php echo $grad_from; ?>;
  --grad-to:<?php echo $grad_to; ?>;
  --overlay:<?php echo $overlay; ?>;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{
  font-family:var(--body-font);
  background:linear-gradient(135deg,var(--grad-from),var(--grad-to));
  min-height:100vh;
  display:grid;
  grid-template-rows:auto 1fr auto;
  color:#fff;
  position:relative;
  overflow-x:hidden;
}
<?php if ( $bg_image ) : ?>
body::before{
  content:'';position:fixed;inset:0;
  background:url('<?php echo esc_url( $bg_image ); ?>') center/cover no-repeat;
  z-index:0;
}
body::after{
  content:'';position:fixed;inset:0;
  background:var(--overlay);z-index:1;
}
<?php endif; ?>
/* Animated background blobs */
.evso-blobs{
  position:fixed;inset:0;z-index:1;pointer-events:none;overflow:hidden;
}
.evso-blob{
  position:absolute;border-radius:50%;
  filter:blur(80px);
  animation:ag-blob 12s ease-in-out infinite alternate;
}
.evso-blob-1{
  width:600px;height:600px;
  background:rgba(var(--accent-rgb),.15);
  top:-200px;left:-200px;
  animation-duration:15s;
}
.evso-blob-2{
  width:400px;height:400px;
  background:rgba(150,80,250,.1);
  bottom:-100px;right:-100px;
  animation-duration:18s;animation-delay:3s;
}
.evso-blob-3{
  width:300px;height:300px;
  background:rgba(var(--accent-rgb),.08);
  top:50%;right:15%;
  animation-duration:20s;animation-delay:6s;
}
@keyframes ag-blob{
  from{transform:translate(0,0) scale(1)}
  to{transform:translate(40px,30px) scale(1.1)}
}
/* Nav */
nav{
  position:relative;z-index:10;
  display:flex;align-items:center;justify-content:space-between;
  padding:1.75rem 3rem;
}
.evso-nav-logo img{max-height:42px;max-width:160px;object-fit:contain}
.evso-nav-logo span{
  font-family:var(--head-font);font-weight:700;font-size:1.1rem;
  color:#fff;letter-spacing:-.01em;
}
.evso-nav-tag{
  font-size:.72rem;
  letter-spacing:.15em;
  text-transform:uppercase;
  color:rgba(255,255,255,.5);
  border:1px solid rgba(255,255,255,.15);
  padding:.35rem .85rem;
  border-radius:9999px;
  backdrop-filter:blur(8px);
  background:rgba(255,255,255,.05);
}
/* Main */
main{
  position:relative;z-index:2;
  display:flex;align-items:center;
  padding:3rem 3rem;
}
.evso-content{
  max-width:700px;
  animation:ag-in 1s cubic-bezier(.22,1,.36,1) both;
}
@keyframes ag-in{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:none}}
.evso-num{
  font-family:var(--head-font);
  font-size:clamp(5rem,15vw,12rem);
  font-weight:900;
  line-height:.85;
  letter-spacing:-.05em;
  color:transparent;
  -webkit-text-stroke:2px rgba(255,255,255,.12);
  display:block;
  margin-bottom:-.5em;
  user-select:none;
  animation:ag-in 1s .05s ease both;
}
.evso-label{
  display:inline-flex;align-items:center;gap:.6rem;
  background:rgba(var(--accent-rgb),.15);
  border:1px solid rgba(var(--accent-rgb),.3);
  color:var(--accent);
  font-size:.72rem;font-weight:600;
  letter-spacing:.18em;text-transform:uppercase;
  padding:.4rem 1rem;border-radius:9999px;
  margin-bottom:1.5rem;
  animation:ag-in 1s .1s ease both;
}
.evso-label::before{
  content:'';width:6px;height:6px;border-radius:50%;
  background:currentColor;
  animation:ag-pulse 2s ease infinite;
}
@keyframes ag-pulse{
  0%,100%{opacity:1}50%{opacity:.3}
}
.evso-headline{
  font-family:var(--head-font);
  font-size:clamp(2.5rem,6vw,4.5rem);
  font-weight:800;
  letter-spacing:-.03em;
  line-height:1.05;
  margin-bottom:1.25rem;
  animation:ag-in 1s .15s ease both;
}
.evso-desc{
  font-size:1.05rem;
  color:rgba(255,255,255,.6);
  line-height:1.75;
  max-width:520px;
  margin-bottom:2.5rem;
  animation:ag-in 1s .2s ease both;
}
/* Countdown */
.evso-countdown{
  display:flex;gap:1rem;flex-wrap:wrap;
  margin-bottom:2.5rem;
  animation:ag-in 1s .25s ease both;
}
.evso-cd-unit{
  position:relative;overflow:hidden;
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.1);
  border-radius:14px;padding:1.1rem 1.3rem;
  min-width:80px;text-align:center;
  backdrop-filter:blur(12px);
}
.evso-cd-unit::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(255,255,255,.05),transparent);
}
.evso-cd-num{display:block;font-family:var(--head-font);font-size:2.25rem;font-weight:700;line-height:1;position:relative}
.evso-cd-label{display:block;font-size:.6rem;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-top:.35rem;position:relative}
/* Actions */
.evso-actions{
  display:flex;align-items:center;gap:1rem;flex-wrap:wrap;
  margin-bottom:3rem;
  animation:ag-in 1s .3s ease both;
}
.evso-btn{
  display:inline-flex;align-items:center;gap:.5rem;
  background:var(--accent);color:#fff;
  text-decoration:none;font-weight:600;font-size:.9rem;
  padding:.9rem 2rem;border-radius:10px;
  transition:all .25s cubic-bezier(.22,1,.36,1);
  box-shadow:0 8px 24px rgba(var(--accent-rgb),.35);
}
.evso-btn:hover{transform:translateY(-3px) scale(1.02);box-shadow:0 16px 40px rgba(var(--accent-rgb),.5)}
/* Info row */
.evso-info{
  display:flex;flex-wrap:wrap;gap:.5rem 2rem;
  margin-bottom:2.5rem;
  animation:ag-in 1s .35s ease both;
}
.evso-info a,.evso-info span{
  display:flex;align-items:center;gap:.4rem;
  font-size:.82rem;color:rgba(255,255,255,.5);
  text-decoration:none;transition:color .2s;
}
.evso-info a:hover{color:#fff}
.evso-info svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
/* Social */
.evso-social{
  display:flex;gap:.6rem;
  animation:ag-in 1s .4s ease both;
}
.evso-social a{
  display:flex;align-items:center;justify-content:center;
  width:40px;height:40px;border-radius:10px;
  border:1px solid rgba(255,255,255,.1);
  background:rgba(255,255,255,.05);
  backdrop-filter:blur(8px);
  color:rgba(255,255,255,.6);
  text-decoration:none;
  transition:all .2s cubic-bezier(.22,1,.36,1);
}
.evso-social a:hover{
  border-color:rgba(var(--accent-rgb),.5);
  background:rgba(var(--accent-rgb),.15);
  color:#fff;
  transform:translateY(-4px) scale(1.05);
}
.evso-social svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
/* Footer */
footer{
  position:relative;z-index:2;
  display:flex;align-items:center;justify-content:space-between;
  padding:1.5rem 3rem;
  border-top:1px solid rgba(255,255,255,.06);
  font-size:.75rem;color:rgba(255,255,255,.25);
  flex-wrap:wrap;gap:.5rem;
}
@media(max-width:768px){
  nav,main,footer{padding-left:1.5rem;padding-right:1.5rem}
  .evso-num{font-size:clamp(3rem,20vw,8rem)}
  .evso-social{flex-wrap:wrap}
}
</style>
<?php if ( $custom_css ) : ?>
<style><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore ?></style>
<?php endif; ?>
</head>
<body>
<div class="evso-blobs" aria-hidden="true">
  <div class="evso-blob evso-blob-1"></div>
  <div class="evso-blob evso-blob-2"></div>
  <div class="evso-blob evso-blob-3"></div>
</div>

<nav>
  <div class="evso-nav-logo">
    <?php if ( $logo_url ) : ?>
    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php $this->e( 'company_name' ); ?>" loading="eager">
    <?php else : ?>
    <span><?php $this->e( 'company_name' ); ?></span>
    <?php endif; ?>
  </div>
  <span class="evso-nav-tag"><?php $this->e( 'site_subtitle' ); ?></span>
</nav>

<main>
  <div class="evso-content">
    <span class="evso-num" aria-hidden="true">:)</span>
    <div class="evso-label"><?php $this->e( 'site_subtitle' ); ?></div>
    <h1 class="evso-headline"><?php $this->e( 'main_heading' ); ?></h1>
    <p class="evso-desc"><?php echo wp_kses_post( (string) $this->get( 'sub_heading' ) ); ?></p>

    <?php if ( $has_cd ) : ?>
    <div class="evso-countdown" id="evso-countdown" data-target="<?php echo $launch_date; ?>" role="timer">
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-d">00</span><span class="evso-cd-label">Days</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-h">00</span><span class="evso-cd-label">Hours</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-m">00</span><span class="evso-cd-label">Min</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-s">00</span><span class="evso-cd-label">Sec</span></div>
    </div>
    <?php endif; ?>

    <div class="evso-actions">
      <?php if ( $cta_text && $cta_url ) : ?>
      <a href="<?php echo esc_url( $cta_url ); ?>" class="evso-btn" rel="noopener"><?php echo esc_html( $cta_text ); ?></a>
      <?php endif; ?>
    </div>

    <?php if ( $contacts ) : ?>
    <address class="evso-info" style="font-style:normal">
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

    <?php if ( $socials ) : ?>
    <div class="evso-social" role="navigation" aria-label="Social media">
      <?php foreach ( $socials as $data ) : ?>
      <a href="<?php echo esc_url( $data['url'] ); ?>" aria-label="<?php echo esc_attr( $data['label'] ); ?>" rel="noopener noreferrer" target="_blank">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $data['path'] ); ?>"/></svg>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</main>

<footer>
  <span><?php echo wp_kses_post( (string) $this->get( 'footer_text' ) ); ?></span>
</footer>

<?php if ( $has_cd ) : ?>
<script>
(function(){
  var t=new Date('<?php echo esc_js( $launch_date ); ?>').getTime();
  var z=function(n){return String(n).padStart(2,'0')};
  var tick=function(){
    var diff=t-Date.now();if(diff<=0)return;
    document.getElementById('evso-cd-d').textContent=z(Math.floor(diff/864e5));
    document.getElementById('evso-cd-h').textContent=z(Math.floor(diff%864e5/36e5));
    document.getElementById('evso-cd-m').textContent=z(Math.floor(diff%36e5/6e4));
    document.getElementById('evso-cd-s').textContent=z(Math.floor(diff%6e4/1e3));
  };
  setInterval(tick,1000);tick();
})();
</script>
<?php endif; ?>
<?php if ( $custom_js ) : ?>
<script><?php echo $custom_js; // phpcs:ignore ?></script>
<?php endif; ?>
</body>
</html>
