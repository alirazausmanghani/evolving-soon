<?php
declare( strict_types=1 );
/** @var \EvolvingSoon\Frontend\Renderer $this */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$accent      = $this->get_accent_color();
$accent_rgb  = implode( ',', array_map( 'hexdec', str_split( ltrim( $accent, '#' ), 2 ) ) );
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
$lang        = esc_attr( str_replace( '_', '-', is_callable( 'get_locale' ) ? get_locale() : 'en' ) );
$company     = (string) $this->get( 'company_name', '' );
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
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{
  font-family:var(--body-font);
  background:#f8fafc;
  color:#0f172a;
  min-height:100vh;
  display:flex;flex-direction:column;
}
/* Top accent stripe */
.evso-topbar{
  height:4px;
  background:linear-gradient(90deg,var(--accent),color-mix(in srgb,var(--accent) 60%,#8b5cf6));
}
/* Header */
header{
  background:#fff;
  border-bottom:1px solid #e2e8f0;
  padding:1.25rem 2rem;
  display:flex;align-items:center;justify-content:space-between;
}
.evso-brand{
  display:flex;align-items:center;gap:.75rem;
  font-family:var(--head-font);
  font-weight:700;
  font-size:1.1rem;
  color:#0f172a;
}
.evso-brand img{max-height:38px;max-width:160px;object-fit:contain}
.evso-status{
  display:flex;align-items:center;gap:.5rem;
  font-size:.78rem;
  color:#64748b;
  background:#f1f5f9;
  border:1px solid #e2e8f0;
  padding:.35rem .9rem;
  border-radius:9999px;
}
.evso-status::before{
  content:'';width:7px;height:7px;border-radius:50%;
  background:var(--accent);
  animation:co-pulse 2s ease infinite;
}
@keyframes co-pulse{
  0%,100%{box-shadow:0 0 0 0 rgba(var(--accent-rgb),.5)}
  50%{box-shadow:0 0 0 5px rgba(var(--accent-rgb),0)}
}
/* Main */
main{
  flex:1;display:flex;align-items:center;justify-content:center;
  padding:4rem 1.5rem;
  position:relative;
  overflow:hidden;
}
<?php if ( $bg_image ) : ?>
main::before{
  content:'';position:absolute;inset:0;
  background:url('<?php echo esc_url( $bg_image ); ?>') center/cover no-repeat;
  opacity:.06;
}
<?php endif; ?>
.evso-wrap{
  position:relative;z-index:1;
  max-width:680px;width:100%;
  text-align:center;
  animation:co-up .8s cubic-bezier(.22,1,.36,1) both;
}
@keyframes co-up{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:none}}
.evso-subtitle{
  display:inline-flex;align-items:center;gap:.5rem;
  font-size:.72rem;
  font-weight:600;
  letter-spacing:.15em;
  text-transform:uppercase;
  color:var(--accent);
  margin-bottom:1.5rem;
  animation:co-up .8s .1s ease both;
}
.evso-subtitle::before,.evso-subtitle::after{
  content:'';height:1px;width:24px;
  background:rgba(var(--accent-rgb),.4);
}
.evso-headline{
  font-family:var(--head-font);
  font-size:clamp(2.25rem,6vw,4rem);
  font-weight:800;
  letter-spacing:-.03em;
  line-height:1.05;
  color:#0f172a;
  margin-bottom:1.25rem;
  animation:co-up .8s .15s ease both;
}
.evso-headline span{color:var(--accent)}
.evso-desc{
  font-size:1.05rem;
  color:#475569;
  line-height:1.75;
  max-width:500px;
  margin:0 auto 3rem;
  animation:co-up .8s .2s ease both;
}
/* Progress bar */
.evso-progress{
  width:100%;
  background:#e2e8f0;
  border-radius:9999px;
  height:4px;
  margin-bottom:1rem;
  overflow:hidden;
  animation:co-up .8s .25s ease both;
}
.evso-progress-bar{
  height:100%;border-radius:9999px;
  background:linear-gradient(90deg,var(--accent),color-mix(in srgb,var(--accent) 60%,#8b5cf6));
  animation:co-progress 2s .5s ease-out forwards;
  width:0;
}
@keyframes co-progress{to{width:72%}}
.evso-progress-label{
  font-size:.75rem;color:#94a3b8;
  margin-bottom:3rem;
  animation:co-up .8s .3s ease both;
  text-align:right;
}
/* Countdown */
.evso-countdown{
  display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;
  margin-bottom:2.5rem;
  animation:co-up .8s .3s ease both;
}
.evso-cd-unit{
  background:#fff;border:1px solid #e2e8f0;
  border-radius:12px;padding:1rem 1.25rem;
  min-width:80px;text-align:center;
  box-shadow:0 1px 3px rgba(0,0,0,.05);
}
.evso-cd-num{display:block;font-family:var(--head-font);font-size:2rem;font-weight:700;color:#0f172a;line-height:1}
.evso-cd-label{display:block;font-size:.6rem;letter-spacing:.1em;text-transform:uppercase;color:#94a3b8;margin-top:.35rem}
/* CTA */
.evso-cta{
  display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap;
  margin-bottom:3rem;
  animation:co-up .8s .35s ease both;
}
.evso-btn{
  display:inline-flex;align-items:center;gap:.5rem;
  background:var(--accent);
  color:#fff;text-decoration:none;
  font-weight:600;font-size:.9rem;
  padding:.85rem 1.9rem;
  border-radius:8px;
  transition:all .2s ease;
  box-shadow:0 4px 12px rgba(var(--accent-rgb),.35);
}
.evso-btn:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(var(--accent-rgb),.45)}
/* Contact cards */
.evso-contact-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:.75rem;margin-bottom:2.5rem;
  animation:co-up .8s .4s ease both;
}
.evso-contact-card{
  background:#fff;border:1px solid #e2e8f0;
  border-radius:10px;padding:1rem;
  text-align:left;text-decoration:none;
  transition:border-color .2s,box-shadow .2s;
}
.evso-contact-card:hover{border-color:rgba(var(--accent-rgb),.4);box-shadow:0 4px 12px rgba(0,0,0,.08)}
.evso-contact-card-icon{
  width:32px;height:32px;border-radius:8px;
  background:rgba(var(--accent-rgb),.08);
  display:flex;align-items:center;justify-content:center;
  margin-bottom:.6rem;
}
.evso-contact-card-icon svg{width:15px;height:15px;stroke:var(--accent);fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
.evso-contact-card-label{font-size:.68rem;color:#94a3b8;text-transform:uppercase;letter-spacing:.08em;margin-bottom:.25rem;display:block}
.evso-contact-card-value{font-size:.85rem;color:#0f172a;font-weight:500;word-break:break-all}
/* Social */
.evso-social{
  display:flex;gap:.5rem;justify-content:center;
  animation:co-up .8s .45s ease both;
}
.evso-social a{
  display:flex;align-items:center;justify-content:center;
  width:36px;height:36px;border-radius:8px;
  border:1px solid #e2e8f0;color:#64748b;
  text-decoration:none;transition:all .2s;
  background:#fff;
}
.evso-social a:hover{border-color:var(--accent);color:var(--accent);transform:translateY(-2px);box-shadow:0 4px 10px rgba(var(--accent-rgb),.15)}
.evso-social svg{width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
/* Footer */
footer{
  background:#fff;border-top:1px solid #e2e8f0;
  padding:1.25rem 2rem;
  display:flex;align-items:center;justify-content:space-between;
  flex-wrap:wrap;gap:.5rem;
  font-size:.78rem;color:#94a3b8;
}
@media(max-width:640px){
  header{flex-direction:column;gap:.75rem;text-align:center}
  footer{justify-content:center;text-align:center}
  .evso-contact-grid{grid-template-columns:1fr 1fr}
}
</style>
<?php if ( $custom_css ) : ?>
<style><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore ?></style>
<?php endif; ?>
</head>
<body>
<div class="evso-topbar"></div>
<header>
  <div class="evso-brand">
    <?php if ( $logo_url ) : ?>
    <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $company ); ?>" loading="eager">
    <?php else : ?>
    <?php echo esc_html( $company ); ?>
    <?php endif; ?>
  </div>
  <span class="evso-status"><?php $this->e( 'site_subtitle' ); ?></span>
</header>

<main>
  <div class="evso-wrap">
    <p class="evso-subtitle"><?php $this->e( 'site_subtitle' ); ?></p>
    <h1 class="evso-headline"><?php $this->e( 'main_heading' ); ?></h1>
    <p class="evso-desc"><?php echo wp_kses_post( (string) $this->get( 'sub_heading' ) ); ?></p>

    <div class="evso-progress" role="progressbar" aria-valuenow="72" aria-valuemin="0" aria-valuemax="100">
      <div class="evso-progress-bar"></div>
    </div>
    <p class="evso-progress-label">72% Complete</p>

    <?php if ( $has_cd ) : ?>
    <div class="evso-countdown" id="evso-countdown" data-target="<?php echo $launch_date; ?>" role="timer">
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-d">00</span><span class="evso-cd-label">Days</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-h">00</span><span class="evso-cd-label">Hours</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-m">00</span><span class="evso-cd-label">Minutes</span></div>
      <div class="evso-cd-unit"><span class="evso-cd-num" id="evso-cd-s">00</span><span class="evso-cd-label">Seconds</span></div>
    </div>
    <?php endif; ?>

    <?php if ( $cta_text && $cta_url ) : ?>
    <div class="evso-cta">
      <a href="<?php echo esc_url( $cta_url ); ?>" class="evso-btn" rel="noopener"><?php echo esc_html( $cta_text ); ?></a>
    </div>
    <?php endif; ?>

    <?php if ( $contacts ) : ?>
    <div class="evso-contact-grid">
      <?php foreach ( $contacts as $c ) :
        [$icon_path, $type_label] = match( $c['type'] ) {
          'phone'    => [ '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.63a16 16 0 0 0 6 6l.83-.83a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16"/>', 'Phone' ],
          'whatsapp' => [ '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>', 'WhatsApp' ],
          'email'    => [ '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>', 'Email' ],
          default    => [ '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>', 'Address' ],
        };
        $tag = $c['href'] ? 'a' : 'div';
        $href_attr = $c['href'] ? ' href="' . esc_url( $c['href'] ) . '" rel="noopener noreferrer"' : '';
      ?>
      <<?php echo $tag; ?> class="evso-contact-card"<?php echo $href_attr; // phpcs:ignore ?>>
        <div class="evso-contact-card-icon">
          <svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon_path; // phpcs:ignore ?></svg>
        </div>
        <span class="evso-contact-card-label"><?php echo esc_html( $type_label ); ?></span>
        <span class="evso-contact-card-value"><?php echo esc_html( $c['value'] ); ?></span>
      </<?php echo $tag; ?>>
      <?php endforeach; ?>
    </div>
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

<footer>
  <span><?php echo wp_kses_post( (string) $this->get( 'footer_text' ) ); ?></span>
  <?php if ( $company ) : ?><span><?php echo esc_html( $company ); ?></span><?php endif; ?>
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
