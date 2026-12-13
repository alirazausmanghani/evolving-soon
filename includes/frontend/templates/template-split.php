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
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;overflow-x:hidden}
body{font-family:var(--body-font);display:flex;min-height:100vh}
/* Left content panel */
.evso-left{
  flex:0 0 50%;
  display:flex;flex-direction:column;justify-content:center;
  padding:4rem 4rem;
  background:#fff;
  position:relative;
  z-index:2;
  animation:sp-slide-in .8s cubic-bezier(.22,1,.36,1) both;
}
@keyframes sp-slide-in{from{opacity:0;transform:translateX(-30px)}to{opacity:1;transform:none}}
/* Right image panel */
.evso-right{
  flex:1;
  position:relative;
  background:linear-gradient(135deg,var(--grad-from),var(--grad-to));
  overflow:hidden;
}
<?php if ( $bg_image ) : ?>
.evso-right::before{
  content:'';position:absolute;inset:0;
  background:url('<?php echo esc_url( $bg_image ); ?>') center/cover no-repeat;
}
.evso-right::after{
  content:'';position:absolute;inset:0;
  background:<?php echo $overlay; ?>;
}
<?php else : ?>
.evso-right::before{
  content:'';position:absolute;inset:0;
  background:radial-gradient(ellipse at 30% 40%,rgba(var(--accent-rgb),.25) 0,transparent 65%),
             radial-gradient(ellipse at 70% 70%,rgba(150,100,255,.2) 0,transparent 55%),
             linear-gradient(135deg,var(--grad-from),var(--grad-to));
}
<?php endif; ?>
.evso-right-inner{
  position:absolute;inset:0;z-index:2;
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  padding:2rem;text-align:center;
}
.evso-right-tagline{
  font-family:var(--head-font);
  font-size:clamp(1.5rem,3.5vw,2.5rem);
  font-weight:700;
  color:#fff;
  line-height:1.2;
  text-shadow:0 2px 20px rgba(0,0,0,.3);
}
.evso-right-sub{
  font-size:.95rem;
  color:rgba(255,255,255,.7);
  margin-top:1rem;
  max-width:300px;
}
/* Decorative shapes */
.evso-shape{
  position:absolute;border-radius:50%;
  background:rgba(255,255,255,.04);
  border:1px solid rgba(255,255,255,.06);
}
.evso-shape-1{width:300px;height:300px;top:-100px;right:-100px}
.evso-shape-2{width:200px;height:200px;bottom:80px;left:-60px}
.evso-shape-3{width:120px;height:120px;top:50%;right:10%;transform:translateY(-50%)}
/* Left panel content */
.evso-logo{margin-bottom:2.5rem}
.evso-logo img{max-height:48px;max-width:180px;object-fit:contain}
.evso-tag{
  display:inline-block;
  background:rgba(var(--accent-rgb),.08);
  color:var(--accent);
  font-size:.7rem;
  font-weight:600;
  letter-spacing:.15em;
  text-transform:uppercase;
  padding:.3rem .75rem;
  border-radius:9999px;
  margin-bottom:1.5rem;
}
.evso-headline{
  font-family:var(--head-font);
  font-size:clamp(2rem,5vw,3.5rem);
  font-weight:800;
  letter-spacing:-.03em;
  line-height:1.05;
  color:#0f172a;
  margin-bottom:1.25rem;
  animation:sp-slide-in .8s .1s ease both;
}
.evso-desc{
  font-size:1rem;
  color:#64748b;
  line-height:1.75;
  margin-bottom:2.5rem;
  max-width:400px;
  animation:sp-slide-in .8s .15s ease both;
}
/* Countdown */
.evso-countdown{
  display:flex;gap:.75rem;flex-wrap:wrap;
  margin-bottom:2.5rem;
  animation:sp-slide-in .8s .2s ease both;
}
.evso-cd-unit{
  text-align:center;
  background:#f8fafc;
  border:1px solid #e2e8f0;
  border-radius:12px;
  padding:.9rem 1.1rem;
  min-width:72px;
}
.evso-cd-num{
  display:block;
  font-family:var(--head-font);
  font-size:1.75rem;
  font-weight:700;
  color:#0f172a;
  line-height:1;
}
.evso-cd-label{
  display:block;
  font-size:.6rem;
  letter-spacing:.1em;
  text-transform:uppercase;
  color:#94a3b8;
  margin-top:.35rem;
}
/* Buttons */
.evso-cta{
  display:flex;gap:.75rem;flex-wrap:wrap;
  margin-bottom:2.5rem;
  animation:sp-slide-in .8s .25s ease both;
}
.evso-btn{
  display:inline-flex;align-items:center;
  background:var(--accent);
  color:#fff;
  text-decoration:none;
  font-weight:600;
  font-size:.9rem;
  padding:.8rem 1.75rem;
  border-radius:10px;
  transition:all .2s ease;
  box-shadow:0 4px 14px rgba(var(--accent-rgb),.4);
}
.evso-btn:hover{
  transform:translateY(-2px);
  box-shadow:0 8px 24px rgba(var(--accent-rgb),.5);
}
/* Contact */
.evso-contact{
  display:flex;flex-direction:column;gap:.6rem;
  margin-bottom:2rem;
  animation:sp-slide-in .8s .3s ease both;
}
.evso-contact a,.evso-contact span{
  display:flex;align-items:center;gap:.5rem;
  font-size:.85rem;color:#475569;
  text-decoration:none;transition:color .2s;
}
.evso-contact a:hover{color:var(--accent)}
.evso-contact svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
/* Social */
.evso-social{
  display:flex;gap:.5rem;
  animation:sp-slide-in .8s .35s ease both;
}
.evso-social a{
  display:flex;align-items:center;justify-content:center;
  width:36px;height:36px;border-radius:8px;
  border:1px solid #e2e8f0;
  color:#94a3b8;text-decoration:none;
  transition:all .2s;
}
.evso-social a:hover{border-color:var(--accent);color:var(--accent);background:rgba(var(--accent-rgb),.06);transform:translateY(-2px)}
.evso-social svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
/* Footer */
footer{
  position:absolute;bottom:1.5rem;left:0;width:50%;
  text-align:center;
  font-size:.75rem;color:#94a3b8;
  z-index:3;
}
/* Responsive */
@media(max-width:768px){
  body{flex-direction:column}
  .evso-left{flex:none;padding:3rem 1.75rem 2rem;order:2}
  .evso-right{flex:0 0 260px;order:1}
  footer{position:static;width:100%;padding:1rem 1.75rem 1.5rem;order:3;background:#fff}
}
</style>
<?php if ( $custom_css ) : ?>
<style><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore ?></style>
<?php endif; ?>
</head>
<body>
<section class="evso-left">
  <?php if ( $logo_url ) : ?>
  <div class="evso-logo">
    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php $this->e( 'company_name' ); ?>" loading="eager">
  </div>
  <?php endif; ?>
  <span class="evso-tag"><?php $this->e( 'site_subtitle' ); ?></span>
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

  <?php if ( $cta_text && $cta_url ) : ?>
  <div class="evso-cta">
    <a href="<?php echo esc_url( $cta_url ); ?>" class="evso-btn" rel="noopener"><?php echo esc_html( $cta_text ); ?></a>
  </div>
  <?php endif; ?>

  <?php if ( $contacts ) : ?>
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
</section>

<div class="evso-right" aria-hidden="true">
  <div class="evso-shape evso-shape-1"></div>
  <div class="evso-shape evso-shape-2"></div>
  <div class="evso-shape evso-shape-3"></div>
  <div class="evso-right-inner">
    <p class="evso-right-tagline"><?php $this->e( 'site_title' ); ?></p>
    <p class="evso-right-sub"><?php $this->e( 'site_subtitle' ); ?></p>
  </div>
</div>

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
