<?php
declare( strict_types=1 );
/** @var \EvolvingSoon\Frontend\Renderer $this */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$accent      = $this->get_accent_color();
$logo_url    = $this->attachment_url( 'logo_id' );
$favicon_url = $this->attachment_url( 'favicon_id' );
$og_image    = $this->attachment_url( 'og_image_id' );
$socials     = $this->get_social_links();
$contacts    = $this->get_contact_items();
$cta_url     = (string) $this->get( 'cta_url', '' );
$cta_text    = (string) $this->get( 'cta_text', '' );
$custom_css  = $this->get( 'custom_css', '' );
$custom_js   = $this->get( 'custom_js', '' );
$has_cd      = $this->has_countdown();
$launch_date = esc_attr( (string) $this->get( 'launch_date', '' ) );
$locale      = is_callable( 'get_locale' ) ? get_locale() : 'en';
$lang        = esc_attr( str_replace( '_', '-', $locale ) );
$site_name   = (string) $this->get( 'company_name', '' );
if ( '' === $site_name ) {
	$site_name = get_bloginfo( 'name' );
}
$heading     = (string) $this->get( 'main_heading', 'Under Construction' );
$add_dot     = '' !== $heading && ! preg_match( '/[[:punct:]]$/u', $heading );
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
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
<style>
html{margin:0}
#workshop{--paper:#fffbf3;--ink:#201f20;--accent:<?php echo $accent; ?>;--soft:color-mix(in srgb,var(--accent) 35%,#fff);--hover:color-mix(in srgb,var(--accent) 16%,#fff);--white:#fffefa;--gray:#e7e4df;color:var(--ink);background:var(--paper);font:16px Arial,Helvetica,sans-serif;min-height:100vh;min-height:100svh;display:grid;grid-template-rows:auto 1fr auto;margin:0}
#workshop *{box-sizing:border-box}
#workshop header,#workshop nav,#workshop button,#workshop strong{display:flex;align-items:center}
#workshop header{justify-content:space-between;padding:clamp(20px,4vh,46px) 5vw}
#workshop strong{font-size:24px;letter-spacing:-1.4px;gap:9px}
#workshop strong img{max-height:44px;max-width:200px;object-fit:contain}
#workshop nav{gap:10px}
#workshop button{height:42px;min-width:42px;justify-content:center;border:1px solid #201f2033;background:transparent;border-radius:40px;cursor:pointer;color:inherit;font:600 14px Arial;transition:background .25s}
#workshop button:hover{background:var(--hover)}
#workshop button:focus-visible{outline:3px solid var(--accent);outline-offset:3px}
#workshop #sound{gap:10px;padding:0 16px}
#workshop main{text-align:center;align-self:center;padding:1vh 0 4vh}
#workshop h1{font:bold clamp(44px,min(7.35vw,11vh),124px)/1.01 Arial;letter-spacing:-.065em;margin:clamp(20px,3.6vh,46px) auto 0;padding:0 4vw}
#workshop .lead{font-size:clamp(17px,1.48vw,23px);line-height:1.5;letter-spacing:-.025em;color:#625e59;margin:20px auto 0;padding:0 24px;max-width:760px}
#stage{width:min(86vw,90vh,920px);height:auto;display:block;margin:auto;overflow:visible}
#stage .ink{fill:var(--ink)}#stage .orange{fill:var(--accent)}#stage .skin{fill:var(--soft)}#stage .white{fill:var(--white)}#stage .paper{fill:var(--paper)}#stage .line{fill:none}
#stage .motion, #sound i{animation:var(--move,bob) var(--speed,3s) ease-in-out var(--delay,0s) infinite alternate;transform-origin:var(--origin,center);transform-box:fill-box}
@keyframes bob{to{transform:translateY(-9px)}}
@keyframes nod{to{transform:rotate(4deg)}}
@keyframes tap{to{transform:rotate(-6deg)}}
@keyframes blink{0%,93%,100%{transform:scaleY(1)}96%{transform:scaleY(.08)}}
@keyframes twinkle{to{transform:scale(.6) rotate(25deg)}}
@keyframes steam{0%{opacity:0;transform:translateY(4px)}40%{opacity:.85}100%{opacity:0;transform:translate(5px,-18px)}}
@keyframes type{0%,12%{transform:scaleX(.02)}70%,100%{transform:scaleX(1)}}
@keyframes soundwave{to{transform:scaleY(.3)}}
#sound span{display:flex;gap:2px;align-items:center}
#sound i{width:2px;height:13px;background:currentColor;border-radius:3px;--move:soundwave;--speed:.31s}
#sound i:nth-child(odd){height:6px;--speed:.23s}#sound i:nth-child(3){height:18px;--speed:.45s}
#sound[aria-pressed=false] i,#workshop.still .motion,#workshop.still i{animation-play-state:paused}
#workshop .vapor{--move:steam;--speed:2.4s;animation-direction:normal}
#workshop .typing{--move:type;--origin:left;--speed:2.5s;animation-timing-function:steps(14)}
#workshop.still #bars,#workshop:not(.still) #play{display:none}
#stage .editor{--move:editorCycle;--speed:10s;animation-direction:normal}
#stage .preview{--move:previewCycle;--speed:10s;animation-direction:normal;opacity:0}
@keyframes editorCycle{0%,55%,98%,100%{opacity:1}61%,92%{opacity:0}}
@keyframes previewCycle{0%,60%,98%,100%{opacity:0;transform:translateY(5px)}65%,92%{opacity:1;transform:translateY(0)}}
/* Extras: countdown, call to action, contact, social, footer */
#workshop .cd{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin:28px auto 0;padding:0 16px}
#workshop .cd div{display:flex;flex-direction:column;align-items:center;min-width:78px;padding:12px 14px;border:1px solid #201f2033;border-radius:16px;background:var(--white)}
#workshop .cd b{font-size:30px;line-height:1;letter-spacing:-.04em}
#workshop .cd small{font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:#625e59;margin-top:6px}
#workshop .cta{display:inline-block;margin-top:28px;padding:14px 30px;border-radius:40px;background:var(--accent);color:#fff;font-weight:700;text-decoration:none;transition:transform .2s}
#workshop .cta:hover{transform:translateY(-2px)}
#workshop .cta:focus-visible,#workshop .item:focus-visible,#workshop .soc:focus-visible{outline:3px solid var(--accent);outline-offset:3px}
#workshop .contact{display:flex;flex-wrap:wrap;gap:10px 26px;justify-content:center;margin:28px auto 0;padding:0 16px;font-style:normal}
#workshop .item{display:flex;align-items:center;gap:8px;font-size:15px;color:#625e59;text-decoration:none}
#workshop a.item:hover{color:var(--ink)}
#workshop .item svg,#workshop .soc svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.75;stroke-linecap:round;stroke-linejoin:round}
#workshop .social{justify-content:center;margin-top:20px}
#workshop .soc{display:flex;align-items:center;justify-content:center;width:42px;height:42px;border:1px solid #201f2033;border-radius:50%;color:var(--ink);transition:background .25s}
#workshop .soc:hover{background:var(--hover)}
#workshop footer.foot{text-align:center;font-size:13px;color:#8a857f;padding:0 16px 24px}
@media(max-width:700px){
#workshop strong{font-size:20px;gap:6px}#workshop strong svg{width:29px}
#workshop nav{gap:6px}#workshop button{height:38px;min-width:38px}#workshop #sound{padding:0 12px;font-size:12px;gap:6px}
#workshop h1{font-size:clamp(38px,13.7vw,76px);max-width:10em;line-height:.97}
#workshop .lead{text-wrap:balance;max-width:365px;margin-top:18px}
#stage{width:100%}
#workshop main{padding:5vh 0 6vh}
#workshop .cd div{min-width:64px;padding:10px}
#workshop .cd b{font-size:24px}
}
</style>
<?php if ( $custom_css ) : ?>
<style><?php echo wp_strip_all_tags( $custom_css ); // phpcs:ignore WordPress.Security.EscapeOutput ?></style>
<?php endif; ?>
</head>
<body id="workshop">
<header>
<strong>
<?php if ( $logo_url ) : ?>
<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" loading="eager">
<?php else : ?>
<svg width="36" height="36" viewBox="0 0 36 36" aria-hidden="true" fill="var(--accent)"><path d="M1 10 18 1l17 9-17 9zM1 15l17 9 17-9v7l-17 9L1 22z"/><path d="m1 26 17 9 17-9-17 6z"/></svg><?php echo esc_html( $site_name ); ?>
<?php endif; ?>
</strong>
<nav aria-label="<?php esc_attr_e( 'Scene controls', 'evolving-soon' ); ?>">
<button id="sound" aria-pressed="false" type="button" data-on="<?php esc_attr_e( 'Sound on', 'evolving-soon' ); ?>" data-off="<?php esc_attr_e( 'Sound off', 'evolving-soon' ); ?>"><span aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><b><?php esc_html_e( 'Sound off', 'evolving-soon' ); ?></b></button>
<button id="pause" type="button" aria-label="<?php esc_attr_e( 'Pause animation', 'evolving-soon' ); ?>" data-play="<?php esc_attr_e( 'Play animation', 'evolving-soon' ); ?>" data-pause="<?php esc_attr_e( 'Pause animation', 'evolving-soon' ); ?>"><svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path id="bars" d="M3 2h3.5v12H3zM9.5 2H13v12H9.5z"/><path id="play" d="M3 1v14l12-7z"/></svg></button>
</nav>
</header>
<main>
<svg id="stage" viewBox="0 0 720 370" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="A developer in orange headphones types at a laptop beside a steaming coffee. Code appears in a floating editor.">
<g stroke="currentColor" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round" fill="none">
<!-- editor -->
<g class="motion" style="--speed:3.4s">
<rect x="397" y="47" width="185" height="135" rx="13" class="ink"/>
<rect x="391" y="41" width="185" height="135" rx="13" class="white"/>
<path d="M392 69h183"/>
<g stroke="none"><circle cx="407" cy="55" r="4" class="orange"/><circle cx="420" cy="55" r="4" class="ink"/><circle cx="433" cy="55" r="4" class="ink"/></g>
<g stroke-width="5" class="motion editor">
<path d="m421 84-9 7 9 7m22-14 9 7-9 7m-7-17-9 20" stroke="var(--accent)"/>
<path d="M466 91h42m10 0h21M427 111h21m12 0h39M427 130h34M412 150h19"/>
<path d="M510 111h35M472 130h46" stroke="var(--accent)" class="motion typing"/>
<path d="M443 150h42" class="motion typing" style="--delay:-1s"/>
</g>
<g class="motion preview" stroke-width="3">
<path d="M407 84h15m98 0h8m7 0h8m7 0h8"/>
<path d="M408 105h56m-56 10h38" stroke-width="6"/>
<path d="M406 128h62m-62 6h42" stroke-width="2"/>
<rect x="405" y="144" width="35" height="11" rx="5" class="orange" stroke="none"/>
<rect x="486" y="98" width="73" height="58" rx="5" class="paper" stroke-width="2"/>
<circle cx="537" cy="114" r="9" class="orange" stroke="none"/>
<path d="m489 148 22-30 15 19 10-9 20 22v3h-67z" class="ink" stroke="none"/>
</g></g>
<!-- ornament -->
<path d="M124 116q19 0 19-24 0 24 19 24-19 0-19 24 0-24-19-24Z" class="motion orange" style="--move:twinkle;--speed:1.2s"/>
<path d="M596 190q15 0 15-19 0 19 15 19-15 0-15 19 0-19-15-19Z" class="motion ink" style="--move:twinkle;--speed:1.7s"/>
<path d="M346 46l9-19m4 31 21-10M331 37l-1-12" stroke="var(--accent)" stroke-width="5"/>
<g class="motion" style="--speed:1.7s"><path d="M139 189v-28l28-7v27"/><g class="ink"><ellipse cx="133" cy="190" rx="6" ry="4"/><ellipse cx="161" cy="182" rx="6" ry="4"/></g></g>
<!-- chair -->
<path class="ink" d="M179 349 151 241q-5-21 15-21h61l34 129Z"/>
<path stroke="#605b57" d="M164 239l22 94"/>
<!-- developer -->
<g class="motion" style="--move:nod;--origin:48% 94%;--speed:1.9s">
<path class="skin" d="M237 219l7-68-8-63 66-23q26 8 27 52l14 22q2 5-10 7-1 40-22 40l-25-4-6 45Z"/>
<path class="ink" d="M284 181l-10-7q5 19 9 24z"/>
<path class="ink" d="M246 167q-25 1-31-20-17-1-19-21-26-12-11-35-13-30 15-36-2-25 25-22 18-28 43-8 26-16 39 6 32-4 31 21 18 14-2 27-5 15-29 8-11 19-35 13l-3 38z"/>
<path stroke="#77716a" stroke-width="2.6" d="M201 76q-4-12 11-12m5-8q-1-11 11-10"/>
<path d="M299 111q7-7 15-3m-7 49q7 6 15 0"/>
<ellipse cx="313" cy="127" rx="3" ry="6" class="ink motion" style="--move:blink;--speed:2.3s"/>
<path d="M288 141l3-4m4 6 3-4" stroke="#f48459" stroke-width="3"/>
<path class="white" d="M222 123q-6-92 55-91 28 0 40 23-22-20-44-12-42 8-37 79z"/>
<rect x="211" y="107" width="57" height="67" rx="26" class="ink" transform="rotate(-10 239 141)"/>
<rect x="206" y="104" width="52" height="66" rx="25" class="orange" transform="rotate(-10 232 137)"/>
<ellipse cx="231" cy="137" rx="15" ry="20" transform="rotate(-10 231 137)"/>
</g>
<path class="orange" d="M197 349q-16-74 16-115-45-30 12-56 10-6 27 0l40 20q11 5 6 23 14 10 24 38l26 64-44 26z"/>
<path d="M212 234q13-13 41-12m45-1-41-22m32 30 10 36m-65-72-15 8"/>
<path class="ink" d="m245 282 70 29 10 38h-84z"/>
<path class="orange" d="m292 253 42 49 43 4-3 29-64-3-31-33"/>
<g class="motion" style="--move:tap;--speed:.19s;--origin:left bottom">
<path class="skin" d="M367 309q19-13 34-8l22 10 13 14q2 9-7 7l-14-9-34 9-17-7Z"/>
<path d="m403 315 12 8"/>
</g>
<g class="motion" style="--move:nod;--speed:.23s;--origin:10% 70%">
<path class="skin" d="M337 320q23-13 35-10l22 6 14 13q3 7-6 7l-14-7 7 9-57 1z"/>
<path d="m378 324 10 5m-23-2 13 10"/>
<path class="orange" d="M212 264q-7 14 7 44l16 25q8 15 27 14l86-5-4-30-62-6-29-51"/>
<path d="M283 306l-15 2m55 4 3 30m6-22 1 13"/>
</g>
<!-- laptop -->
<path class="ink" d="M310 337h218v12H315q-7 0-5-12z"/>
<path fill="#353336" d="M387 337l36-117q2-8 11-8h139q10 0 7 10l-35 116q-3 11-13 11H384Z"/>
<path d="M400 334l33-110h136" stroke="#67646a" stroke-width="2"/>
<path d="m471 270-13 10 9 10m34-20 9 10-14 10m-4-26-16 32" stroke="var(--white)" stroke-width="5"/>
<!-- coffee -->
<path d="M628 301q29-6 22 14-4 12-23 12" stroke-width="8"/>
<path class="orange" d="M577 290h57l-4 47q-1 12-12 12h-24q-10 0-12-12z"/>
<path d="M586 298h39m-30 18v2m15-2v2m-13 7q6 6 12 0"/>
<g stroke="#81786d"><path class="motion vapor" d="M592 280c-16-15 15-17 0-34"/><path class="motion vapor" style="--delay:-1.2s" d="M612 278c-15-15 15-17 0-34"/></g>
<!-- plant -->
<g class="motion" style="--move:nod;--origin:bottom;--speed:2.8s">
<path d="M112 304q-1-60-18-78m16 70 23-45m-23 44-30-26"/>
<path class="ink" d="M104 252q-37-10-25-47 32 13 25 47zm8 25q-2-35 32-47 5 35-32 47zm-11 10q-38 4-45-33 36 0 45 33z"/>
<path d="m96 240-8-17m33 41 13-17m-44 33-18-16" stroke="var(--paper)" stroke-width="2"/>
</g>
<path class="white" d="M81 300h58l-7 43q-1 6-7 6H95q-6 0-7-6z"/>
<rect x="77" y="292" width="66" height="13" rx="4" class="white"/>
<path d="M95 314l3 24m8-24 1 24m9-24-1 24m11-24-3 24"/>
<path d="M32 350h656" stroke-width="4.5"/>
</g></svg>

<h1><?php echo esc_html( $heading ); ?><?php if ( $add_dot ) : ?><span style="color:var(--accent)">.</span><?php endif; ?></h1>
<p class="lead"><?php echo wp_kses_post( (string) $this->get( 'sub_heading' ) ); ?></p>

<?php if ( $has_cd ) : ?>
<div class="cd" id="evso-countdown" role="timer" aria-label="Countdown">
  <div><b id="evso-cd-d">00</b><small>Days</small></div>
  <div><b id="evso-cd-h">00</b><small>Hours</small></div>
  <div><b id="evso-cd-m">00</b><small>Minutes</small></div>
  <div><b id="evso-cd-s">00</b><small>Seconds</small></div>
</div>
<?php endif; ?>

<?php if ( $cta_text && $cta_url ) : ?>
<a href="<?php echo esc_url( $cta_url ); ?>" class="cta" rel="noopener"><?php echo esc_html( $cta_text ); ?></a>
<?php endif; ?>

<?php if ( $contacts ) : ?>
<address class="contact">
<?php foreach ( $contacts as $c ) :
	$label = esc_html( $c['value'] );
	$icon  = match ( $c['type'] ) {
		'phone'    => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.37 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.63a16 16 0 0 0 6 6l.83-.83a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 16"/>',
		'whatsapp' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
		'email'    => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
		default    => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
	};
	?>
	<?php if ( $c['href'] ) : ?>
	<a href="<?php echo esc_url( $c['href'] ); ?>" class="item" rel="noopener noreferrer"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon; // phpcs:ignore ?></svg><?php echo $label; ?></a>
	<?php else : ?>
	<span class="item"><svg viewBox="0 0 24 24" aria-hidden="true"><?php echo $icon; // phpcs:ignore ?></svg><?php echo $label; ?></span>
	<?php endif; ?>
<?php endforeach; ?>
</address>
<?php endif; ?>

<?php if ( $socials ) : ?>
<nav class="social" aria-label="<?php esc_attr_e( 'Social media', 'evolving-soon' ); ?>">
<?php foreach ( $socials as $data ) : ?>
	<a href="<?php echo esc_url( $data['url'] ); ?>" class="soc" aria-label="<?php echo esc_attr( $data['label'] ); ?>" rel="noopener noreferrer" target="_blank"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?php echo esc_attr( $data['path'] ); ?>"/></svg></a>
<?php endforeach; ?>
</nav>
<?php endif; ?>
</main>

<footer class="foot"><?php echo wp_kses_post( (string) $this->get( 'footer_text' ) ); ?></footer>

<?php if ( $has_cd ) : ?>
<script>
(function(){
  var target=new Date('<?php echo esc_js( $launch_date ); ?>').getTime();
  function tick(){
    var diff=target-Date.now();
    if(diff<=0){clearInterval(t);return}
    var z=function(n){return String(n).padStart(2,'0')};
    document.getElementById('evso-cd-d').textContent=z(Math.floor(diff/864e5));
    document.getElementById('evso-cd-h').textContent=z(Math.floor(diff%864e5/36e5));
    document.getElementById('evso-cd-m').textContent=z(Math.floor(diff%36e5/6e4));
    document.getElementById('evso-cd-s').textContent=z(Math.floor(diff%6e4/1e3));
  }
  var t=setInterval(tick,1000);tick();
})();
</script>
<?php endif; ?>
<script>
(()=>{
 const root=document.getElementById('workshop'),pause=root.querySelector('#pause'),sound=root.querySelector('#sound');
 const preference=matchMedia('(prefers-reduced-motion: reduce)');
 function freeze(value){
  root.classList.toggle('still',value);
  pause.setAttribute('aria-label',value?pause.dataset.play:pause.dataset.pause);
 }
 freeze(preference.matches);
 preference.addEventListener?.('change',e=>freeze(e.matches));
 pause.onclick=()=>freeze(!root.classList.contains('still'));
 // Locally synthesized keyboard clicks. No audio until explicitly enabled.
 const Context=window.AudioContext||window.webkitAudioContext;
 if(!Context){sound.remove();return}
 let ctx,timer;
 function key(){
  if(!document.hidden&&!root.classList.contains('still')){
   const t=ctx.currentTime,osc=ctx.createOscillator(),gain=ctx.createGain();
   osc.type='triangle';osc.frequency.value=330+Math.random()*320;
   osc.frequency.exponentialRampToValueAtTime(115,t+.026);
   gain.gain.setValueAtTime(.075,t);
   gain.gain.exponentialRampToValueAtTime(.0001,t+.045);
   osc.connect(gain).connect(ctx.destination);osc.start();osc.stop(t+.05);
  }
  timer=setTimeout(key,75+Math.random()*120+(Math.random()<.14?440:0));
 }
 sound.onclick=()=>{
  const on=sound.getAttribute('aria-pressed')==='false';
  if(on){ctx??=new Context();ctx.resume();freeze(false);key()}else clearTimeout(timer);
  sound.setAttribute('aria-pressed',String(on));sound.querySelector('b').textContent=on?sound.dataset.on:sound.dataset.off;
 };
})();
</script>
<?php if ( $custom_js ) : ?>
<script><?php echo $custom_js; // phpcs:ignore WordPress.Security.EscapeOutput ?></script>
<?php endif; ?>
</body>
</html>
