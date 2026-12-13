<?php
declare( strict_types=1 );
/** @var \EvolvingSoon\Frontend\Renderer $this */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$accent      = $this->get_accent_color();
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
$cta_url     = (string) $this->get( 'cta_url', '' );
$cta_text    = (string) $this->get( 'cta_text', '' );
$custom_css  = $this->get( 'custom_css', '' );
$custom_js   = $this->get( 'custom_js', '' );
$has_cd      = $this->has_countdown();
$launch_date = esc_attr( (string) $this->get( 'launch_date', '' ) );
$locale      = is_callable( 'get_locale' ) ? get_locale() : 'en';
$lang        = esc_attr( str_replace( '_', '-', $locale ) );

// Derive gold accent for luxury feel
$accent_rgb  = implode( ',', array_map( 'hexdec', str_split( ltrim( $accent, '#' ), 2 ) ) );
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
  --overlay:<?php echo $overlay; ?>;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{
  font-family:var(--body-font);
  background:#060612;
  min-height:100vh;
  color:#fff;
  display:grid;
  grid-template-rows:1fr auto;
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
<?php else : ?>
body::before{
  content:'';position:fixed;inset:0;
  background:radial-gradient(ellipse at 20% 50%,rgba(var(--accent-rgb),.12) 0,transparent 60%),
             radial-gradient(ellipse at 80% 20%,rgba(120,80,220,.1) 0,transparent 55%),
             radial-gradient(ellipse at 50% 80%,rgba(var(--accent-rgb),.06) 0,transparent 50%),
             #060612;
  z-index:0;
}
<?php endif; ?>
/* Noise texture overlay */
body::after{
  content:'';position:fixed;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
  z-index:1;pointer-events:none;
}
.evso-grid-line{
  position:fixed;inset:0;z-index:1;pointer-events:none;
  background-image:linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),
                   linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
  background-size:60px 60px;
}
main{
  position:relative;z-index:2;
  display:grid;
  place-items:center;
  padding:5rem 1.5rem 3rem;
  min-height:80vh;
}
.evso-card{
  max-width:720px;width:100%;
  background:rgba(255,255,255,.03);
  border:1px solid rgba(255,255,255,.07);
  border-radius:28px;
  padding:4rem 3rem;
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
  box-shadow:0 40px 80px rgba(0,0,0,.4),
             inset 0 1px 0 rgba(255,255,255,.08);
  text-align:center;
  animation:dk-rise .9s cubic-bezier(.22,1,.36,1) both;
}
@keyframes dk-rise{
  from{opacity:0;transform:translateY(40px) scale(.97)}
  to{opacity:1;transform:translateY(0) scale(1)}
}
.evso-logo{margin-bottom:2rem}
.evso-logo img{max-height:52px;max-width:200px;object-fit:contain}
.evso-badge{
  display:inline-flex;align-items:center;gap:.5rem;
  background:rgba(var(--accent-rgb),.1);
  border:1px solid rgba(var(--accent-rgb),.25);
  color:rgba(var(--accent-rgb), 1);
  color:var(--accent);
  font-size:.72rem;
  letter-spacing:.18em;
  text-transform:uppercase;
  padding:.35rem .9rem;
  border-radius:9999px;
  margin-bottom:2rem;
  animation:dk-rise .9s .1s ease both;
}
.evso-badge::before{
  content:'';width:6px;height:6px;border-radius:50%;
  background:var(--accent);
  animation:dk-pulse 2s ease infinite;
}
@keyframes dk-pulse{
  0%,100%{box-shadow:0 0 0 0 rgba(var(--accent-rgb),.5)}
  50%{box-shadow:0 0 0 6px rgba(var(--accent-rgb),0)}
}
.evso-headline{
  font-family:var(--head-font);
  font-size:clamp(2.25rem,6vw,4.25rem);
  font-weight:800;
  letter-spacing:-.03em;
  line-height:1.05;
  margin-bottom:1.25rem;
  animation:dk-rise .9s .15s ease both;
  background:linear-gradient(135deg,#fff 30%,rgba(var(--accent-rgb),.7) 100%);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
}
.evso-desc{
  font-size:1rem;
  color:rgba(255,255,255,.55);
  line-height:1.8;
  max-width:500px;
  margin:0 auto 2.5rem;
  animation:dk-rise .9s .2s ease both;
}
/* Countdown */
.evso-countdown{
  display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;
  margin-bottom:2.5rem;
  animation:dk-rise .9s .25s ease both;
}
.evso-cd-unit{
  background:rgba(255,255,255,.04);
  border:1px solid rgba(255,255,255,.08);
  border-radius:16px;
  padding:1.1rem 1.25rem;
  min-width:80px;
  text-align:center;
}
.evso-cd-num{
  font-family:var(--head-font);
  font-size:2.25rem;
  font-weight:700;
  color:#fff;
  display:block;
  line-height:1;
}
.evso-cd-label{
  font-size:.6rem;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:rgba(255,255,255,.35);
  margin-top:.4rem;
  display:block;
}
/* Separator */
.evso-sep{
  display:flex;align-items:center;gap:1rem;
  margin:2rem 0;
  animation:dk-rise .9s .3s ease both;
}
.evso-sep::before,.evso-sep::after{
  content:'';flex:1;height:1px;
  background:linear-gradient(90deg,transparent,rgba(255,255,255,.1),transparent);
}
.evso-sep span{
  font-size:.7rem;letter-spacing:.1em;
  text-transform:uppercase;
  color:rgba(255,255,255,.3);
}
/* CTA */
.evso-cta{
  display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap;
  margin-bottom:2.5rem;
  animation:dk-rise .9s .35s ease both;
}
.evso-btn{
  display:inline-flex;align-items:center;gap:.5rem;
  background:var(--accent);
  color:#fff;
  text-decoration:none;
  font-weight:600;
  font-size:.9rem;
  padding:.85rem 2rem;
  border-radius:9999px;
  transition:all .25s ease;
  box-shadow:0 0 32px rgba(var(--accent-rgb),.3);
}
.evso-btn:hover{
  transform:translateY(-2px) scale(1.02);
  box-shadow:0 0 48px rgba(var(--accent-rgb),.5);
}
/* Contact */
.evso-contact{
  display:flex;flex-wrap:wrap;gap:.5rem 1.5rem;
  justify-content:center;
  margin-bottom:2rem;
  animation:dk-rise .9s .4s ease both;
}
.evso-contact a,.evso-contact span{
  display:flex;align-items:center;gap:.4rem;
  font-size:.82rem;
  color:rgba(255,255,255,.5);
  text-decoration:none;
  transition:color .2s;
}
.evso-contact a:hover{color:var(--accent)}
.evso-contact svg{
  width:14px;height:14px;stroke:currentColor;fill:none;
  stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round;
}
/* Social */
.evso-social{
  display:flex;gap:.6rem;justify-content:center;
  animation:dk-rise .9s .45s ease both;
}
.evso-social a{
  display:flex;align-items:center;justify-content:center;
  width:38px;height:38px;border-radius:10px;
  border:1px solid rgba(255,255,255,.08);
  background:rgba(255,255,255,.04);
  color:rgba(255,255,255,.55);
  text-decoration:none;
  transition:all .2s ease;
}
.evso-social a:hover{
  border-color:rgba(var(--accent-rgb),.4);
  background:rgba(var(--accent-rgb),.12);
  color:#fff;
  transform:translateY(-3px);
}
.evso-social svg{
  width:15px;height:15px;stroke:currentColor;fill:none;
  stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round;
}
footer{
  position:relative;z-index:2;
  text-align:center;
  padding:1.5rem;
  font-size:.75rem;
  color:rgba(255,255,255,.2);
}
@media(max-width:600px){
  .evso-card{padding:2.5rem 1.5rem;border-radius:20px}
  .evso-cd-unit{min-width:66px;padding:.9rem .75rem}
  .evso-cd-num{font-size:1.75rem}
}
</style>
<?php if ( $custom_css ) : ?>
<style><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore ?></style>
<?php endif; ?>
</head>
<body>
<div class="evso-grid-line" aria-hidden="true"></div>
<main>
  <div class="evso-card">
    <?php if ( $logo_url ) : ?>
    <div class="evso-logo">
      <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php $this->e( 'company_name' ); ?>" loading="eager">
    </div>
    <?php endif; ?>
    <div class="evso-badge"><?php $this->e( 'site_subtitle' ); ?></div>
    <h1 class="evso-headline"><?php $this->e( 'main_heading', 'Under Construction' ); ?></h1>
    <p class="evso-desc"><?php echo wp_kses_post( (string) $this->get( 'sub_heading' ) ); ?></p>

    <?php if ( $has_cd ) : ?>
    <div class="evso-countdown" id="evso-countdown" data-target="<?php echo $launch_date; ?>" role="timer">
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-d">00</span><span class="evso-cd-label">Days</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-h">00</span><span class="evso-cd-label">Hours</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-m">00</span><span class="evso-cd-label">Min</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-s">00</span><span class="evso-cd-label">Sec</span></div>
    </div>
    <?php endif; ?>

    <?php if ( $cta_text && $cta_url ) : ?>
    <div class="evso-cta">
      <a href="<?php echo esc_url( $cta_url ); ?>" class="evso-btn" rel="noopener"><?php echo esc_html( $cta_text ); ?></a>
    </div>
    <?php endif; ?>

    <?php if ( $contacts ) : ?>
    <div class="evso-sep"><span>Contact</span></div>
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

    <?php if ( $socials ) : ?>
    <nav class="evso-social" aria-label="Social media">
      <?php foreach ( $socials as $data ) : ?>
      <a href="<?php echo esc_url( $data['url'] ); ?>" aria-label="<?php echo esc_attr( $data['label'] ); ?>" rel="noopener noreferrer" target="_blank">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $data['path'] ); ?>"/></svg>
      </a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>
  </div>
</main>
<footer><?php echo wp_kses_post( (string) $this->get( 'footer_text' ) ); ?></footer>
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
