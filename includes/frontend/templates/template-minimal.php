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
$grad_from   = esc_attr( $this->get( 'bg_gradient_from', '#0f0f23' ) );
$grad_to     = esc_attr( $this->get( 'bg_gradient_to', '#1a1a3e' ) );
$cta_url     = (string) $this->get( 'cta_url', '' );
$cta_text    = (string) $this->get( 'cta_text', '' );
$custom_css  = $this->get( 'custom_css', '' );
$custom_js   = $this->get( 'custom_js', '' );
$has_cd      = $this->has_countdown();
$launch_date = esc_attr( (string) $this->get( 'launch_date', '' ) );
$locale      = is_callable( 'get_locale' ) ? get_locale() : 'en';
$lang        = esc_attr( str_replace( '_', '-', $locale ) );
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?php $this->e( 'meta_title', 'Under Construction' ); ?></title>
<meta name="description" content="<?php $this->e( 'meta_description' ); ?>">
<meta name="robots" content="noindex,nofollow">
<?php if ( $favicon_url ) : ?>
<link rel="icon" href="<?php echo esc_url( $favicon_url ); ?>">
<?php endif; ?>
<?php if ( $og_image ) : ?>
<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>">
<?php endif; ?>
<meta property="og:title" content="<?php $this->e( 'meta_title' ); ?>">
<meta property="og:description" content="<?php $this->e( 'meta_description' ); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?php echo esc_url( $font_url ); ?>" rel="stylesheet">
<style>
:root{
  --accent:<?php echo $accent; ?>;
  --accent-rgb:<?php echo implode(',',array_map('hexdec',str_split(ltrim($accent,'#'),2))); ?>;
  --body-font:'<?php echo $body_font; ?>',system-ui,sans-serif;
  --head-font:'<?php echo $head_font; ?>',system-ui,sans-serif;
  --grad-from:<?php echo $grad_from; ?>;
  --grad-to:<?php echo $grad_to; ?>;
  --overlay:<?php echo $overlay; ?>;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{
  font-family:var(--body-font);
  background:linear-gradient(135deg,var(--grad-from),var(--grad-to));
  min-height:100vh;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  color:#fff;
  position:relative;
  overflow-x:hidden;
}
<?php if ( $bg_image ) : ?>
body::before{
  content:'';
  position:fixed;inset:0;
  background:url('<?php echo esc_url( $bg_image ); ?>') center/cover no-repeat;
  z-index:0;
}
body::after{
  content:'';
  position:fixed;inset:0;
  background:var(--overlay);
  z-index:1;
}
<?php endif; ?>
.evso-wrap{
  position:relative;z-index:2;
  display:flex;flex-direction:column;align-items:center;
  text-align:center;
  padding:2rem 1.5rem;
  max-width:760px;
  width:100%;
  animation:evso-fade-up .8s ease both;
}
@keyframes evso-fade-up{
  from{opacity:0;transform:translateY(32px)}
  to{opacity:1;transform:translateY(0)}
}
.evso-logo{
  margin-bottom:2.5rem;
  animation:evso-fade-up .8s .1s ease both;
}
.evso-logo img{
  max-height:60px;max-width:220px;
  object-fit:contain;
}
.evso-eyebrow{
  font-size:.75rem;
  letter-spacing:.25em;
  text-transform:uppercase;
  color:rgba(255,255,255,.55);
  margin-bottom:1.25rem;
  animation:evso-fade-up .8s .15s ease both;
}
.evso-eyebrow span{
  display:inline-flex;align-items:center;gap:.5rem;
}
.evso-eyebrow span::before,
.evso-eyebrow span::after{
  content:'';
  display:block;
  height:1px;width:2rem;
  background:rgba(255,255,255,.25);
}
.evso-headline{
  font-family:var(--head-font);
  font-size:clamp(2.5rem,7vw,5rem);
  font-weight:800;
  line-height:1.05;
  letter-spacing:-.02em;
  background:linear-gradient(135deg,#fff 40%,rgba(255,255,255,.55));
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
  background-clip:text;
  margin-bottom:1.5rem;
  animation:evso-fade-up .8s .2s ease both;
}
.evso-desc{
  font-size:1.05rem;
  line-height:1.75;
  color:rgba(255,255,255,.72);
  max-width:520px;
  margin:0 auto 2.5rem;
  animation:evso-fade-up .8s .25s ease both;
}
/* Countdown */
.evso-countdown{
  display:flex;gap:1.5rem;justify-content:center;flex-wrap:wrap;
  margin-bottom:2.5rem;
  animation:evso-fade-up .8s .3s ease both;
}
.evso-countdown__unit{
  display:flex;flex-direction:column;align-items:center;
  background:rgba(255,255,255,.07);
  border:1px solid rgba(255,255,255,.12);
  border-radius:16px;
  backdrop-filter:blur(10px);
  padding:1.25rem 1.5rem;
  min-width:90px;
}
.evso-countdown__num{
  font-family:var(--head-font);
  font-size:2.5rem;
  font-weight:700;
  line-height:1;
  color:#fff;
}
.evso-countdown__label{
  font-size:.65rem;
  letter-spacing:.12em;
  text-transform:uppercase;
  color:rgba(255,255,255,.45);
  margin-top:.4rem;
}
/* CTA */
.evso-cta{
  margin-bottom:3rem;
  animation:evso-fade-up .8s .35s ease both;
}
.evso-btn{
  display:inline-flex;align-items:center;gap:.5rem;
  background:var(--accent);
  color:#fff;
  text-decoration:none;
  font-weight:600;
  font-size:.95rem;
  letter-spacing:.02em;
  padding:.9rem 2.25rem;
  border-radius:9999px;
  border:none;
  cursor:pointer;
  transition:transform .2s ease,box-shadow .2s ease,background .2s ease;
  box-shadow:0 8px 32px rgba(var(--accent-rgb),.35);
}
.evso-btn:hover{
  transform:translateY(-2px);
  box-shadow:0 12px 40px rgba(var(--accent-rgb),.5);
  background:color-mix(in srgb,var(--accent) 85%,#fff);
}
/* Divider */
.evso-divider{
  width:48px;height:1px;
  background:rgba(255,255,255,.2);
  margin:0 auto 2.5rem;
  animation:evso-fade-up .8s .4s ease both;
}
/* Contact */
.evso-contact{
  display:flex;flex-wrap:wrap;gap:.75rem 2rem;
  justify-content:center;
  margin-bottom:2.5rem;
  animation:evso-fade-up .8s .45s ease both;
}
.evso-contact__item{
  display:flex;align-items:center;gap:.5rem;
  font-size:.875rem;
  color:rgba(255,255,255,.65);
  text-decoration:none;
  transition:color .2s;
}
.evso-contact__item:hover{color:#fff}
.evso-contact__item svg{
  width:16px;height:16px;
  stroke:currentColor;
  fill:none;
  stroke-width:1.75;
  stroke-linecap:round;
  stroke-linejoin:round;
}
/* Social */
.evso-social{
  display:flex;gap:.75rem;
  margin-bottom:3rem;
  animation:evso-fade-up .8s .5s ease both;
}
.evso-social__link{
  display:flex;align-items:center;justify-content:center;
  width:42px;height:42px;
  border-radius:50%;
  border:1px solid rgba(255,255,255,.15);
  background:rgba(255,255,255,.06);
  color:rgba(255,255,255,.7);
  text-decoration:none;
  backdrop-filter:blur(6px);
  transition:border-color .2s,background .2s,color .2s,transform .2s;
}
.evso-social__link:hover{
  border-color:var(--accent);
  background:rgba(var(--accent-rgb),.15);
  color:#fff;
  transform:translateY(-3px);
}
.evso-social__link svg{
  width:17px;height:17px;
  stroke:currentColor;
  fill:none;
  stroke-width:1.75;
  stroke-linecap:round;
  stroke-linejoin:round;
}
/* Footer */
.evso-footer{
  position:relative;z-index:2;
  font-size:.78rem;
  color:rgba(255,255,255,.3);
  padding:1.5rem;
  text-align:center;
  margin-top:auto;
  animation:evso-fade-up .8s .6s ease both;
}
/* Particles */
.evso-particles{
  position:fixed;inset:0;z-index:1;
  pointer-events:none;overflow:hidden;
}
.evso-particles span{
  position:absolute;
  width:2px;height:2px;
  background:rgba(255,255,255,.4);
  border-radius:50%;
  animation:evso-float linear infinite;
}
@keyframes evso-float{
  0%{transform:translateY(100vh) scale(0);opacity:0}
  10%{opacity:1}
  90%{opacity:.4}
  100%{transform:translateY(-10vh) scale(1);opacity:0}
}
/* Responsive */
@media(max-width:600px){
  .evso-countdown{gap:.75rem}
  .evso-countdown__unit{padding:.9rem 1rem;min-width:70px}
  .evso-countdown__num{font-size:1.9rem}
  .evso-contact{gap:.5rem 1.25rem}
}
</style>
<?php if ( $custom_css ) : ?>
<style><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore WordPress.Security.EscapeOutput ?></style>
<?php endif; ?>
</head>
<body>
<div class="evso-particles" aria-hidden="true">
<?php for ( $i = 0; $i < 18; $i++ ) :
  $size  = wp_rand( 2, 6 );
  $left  = wp_rand( 0, 100 );
  $delay = wp_rand( 0, 15 );
  $dur   = wp_rand( 10, 22 );
?>
<span style="left:<?php echo $left; ?>%;width:<?php echo $size; ?>px;height:<?php echo $size; ?>px;animation-duration:<?php echo $dur; ?>s;animation-delay:<?php echo $delay; ?>s"></span>
<?php endfor; ?>
</div>

<main class="evso-wrap" role="main">

  <?php if ( $logo_url ) : ?>
  <div class="evso-logo">
    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php $this->e( 'company_name' ); ?>" loading="eager">
  </div>
  <?php endif; ?>

  <p class="evso-eyebrow" aria-label="<?php $this->e( 'site_subtitle' ); ?>">
    <span><?php $this->e( 'site_subtitle' ); ?></span>
  </p>

  <h1 class="evso-headline"><?php $this->e( 'main_heading', 'Under Construction' ); ?></h1>

  <p class="evso-desc"><?php echo wp_kses_post( (string) $this->get( 'sub_heading' ) ); ?></p>

  <?php if ( $has_cd ) : ?>
  <div class="evso-countdown" id="evso-countdown" data-target="<?php echo $launch_date; ?>" role="timer" aria-label="Countdown">
    <div class="evso-countdown__unit"><span class="evso-countdown__num" id="evso-cd-d">00</span><span class="evso-countdown__label">Days</span></div>
    <div class="evso-countdown__unit"><span class="evso-countdown__num" id="evso-cd-h">00</span><span class="evso-countdown__label">Hours</span></div>
    <div class="evso-countdown__unit"><span class="evso-countdown__num" id="evso-cd-m">00</span><span class="evso-countdown__label">Minutes</span></div>
    <div class="evso-countdown__unit"><span class="evso-countdown__num" id="evso-cd-s">00</span><span class="evso-countdown__label">Seconds</span></div>
  </div>
  <?php endif; ?>

  <?php if ( $cta_text && $cta_url ) : ?>
  <div class="evso-cta">
    <a href="<?php echo esc_url( $cta_url ); ?>" class="evso-btn" rel="noopener">
      <?php echo esc_html( $cta_text ); ?>
    </a>
  </div>
  <?php endif; ?>

  <?php if ( $contacts || $socials ) : ?>
  <div class="evso-divider" aria-hidden="true"></div>
  <?php endif; ?>

  <?php if ( $contacts ) : ?>
  <address class="evso-contact" style="font-style:normal">
    <?php foreach ( $contacts as $c ) :
      $label = esc_html( $c['value'] );
      $icon  = match( $c['type'] ) {
        'phone'    => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.63a16 16 0 0 0 6 6l.83-.83a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16"/>',
        'whatsapp' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
        'email'    => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
        default    => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
      };
    ?>
    <?php if ( $c['href'] ) : ?>
    <a href="<?php echo esc_url( $c['href'] ); ?>" class="evso-contact__item" rel="noopener noreferrer">
      <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon; // phpcs:ignore ?></svg>
      <?php echo $label; ?>
    </a>
    <?php else : ?>
    <span class="evso-contact__item">
      <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon; // phpcs:ignore ?></svg>
      <?php echo $label; ?>
    </span>
    <?php endif; ?>
    <?php endforeach; ?>
  </address>
  <?php endif; ?>

  <?php if ( $socials ) : ?>
  <nav class="evso-social" aria-label="Social media">
    <?php foreach ( $socials as $key => $data ) : ?>
    <a href="<?php echo esc_url( $data['url'] ); ?>" class="evso-social__link" aria-label="<?php echo esc_attr( $data['label'] ); ?>" rel="noopener noreferrer" target="_blank">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $data['path'] ); ?>"/></svg>
    </a>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>

</main>

<footer class="evso-footer">
  <?php echo wp_kses_post( (string) $this->get( 'footer_text' ) ); ?>
</footer>

<?php if ( $has_cd ) : ?>
<script>
(function(){
  var target=new Date('<?php echo esc_js( $launch_date ); ?>').getTime();
  function tick(){
    var now=Date.now(),diff=target-now;
    if(diff<=0){clearInterval(t);return}
    var d=Math.floor(diff/864e5),
        h=Math.floor(diff%864e5/36e5),
        m=Math.floor(diff%36e5/6e4),
        s=Math.floor(diff%6e4/1e3);
    var z=function(n){return String(n).padStart(2,'0')};
    document.getElementById('evso-cd-d').textContent=z(d);
    document.getElementById('evso-cd-h').textContent=z(h);
    document.getElementById('evso-cd-m').textContent=z(m);
    document.getElementById('evso-cd-s').textContent=z(s);
  }
  var t=setInterval(tick,1000);tick();
})();
</script>
<?php endif; ?>
<?php if ( $custom_js ) : ?>
<script><?php echo $custom_js; // phpcs:ignore WordPress.Security.EscapeOutput ?></script>
<?php endif; ?>
</body>
</html>
