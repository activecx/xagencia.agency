<?php
/**
 * The home page. Texts and pictures come from Appearance > Customize > Xagencia home page;
 * the gallery from Work, the logo rows from Clients.
 *
 * @package Xagencia
 */

defined( 'ABSPATH' ) || exit;

get_header();

$xagencia_services = xagencia_services();
$xagencia_icons    = xagencia_icons();

/** The picture markup of one service panel. */
$xagencia_visual = function ( $i, $s ) {
	$img = function ( $n, $attrs ) use ( $i, $s ) {
		xa_img( "svc{$i}_img" . ( $n + 1 ), $s['images'][ $n ], $attrs );
	};
	switch ( $s['visual'] ) {
		case 'photo':
			echo '<div class="svc__visual svc__visual--photo">';
			$img( 0, array() );
			if ( isset( $s['images'][1] ) ) {
				$img( 1, array( 'class' => 'svc__swap' ) );
			}
			echo '</div>';
			break;
		case 'float':
			$depths = array( '0.05', '0.03', '0.09', '0.07' );
			echo '<div class="svc__visual svc__visual--float" data-parallax-box>';
			foreach ( $s['images'] as $n => $unused ) {
				$img( $n, array( 'class' => 'fl fl--' . ( $n + 1 ), 'data-depth' => $depths[ $n % 4 ] ) );
			}
			echo '</div>';
			break;
		case 'fan':
			echo '<div class="svc__visual svc__visual--fan">';
			foreach ( $s['images'] as $n => $unused ) {
				$img( $n, array( 'class' => 'fan fan--' . ( $n + 1 ) ) );
			}
			echo '</div>';
			break;
		case 'phone':
			echo '<div class="svc__visual svc__visual--float" data-parallax-box>';
			$img( 0, array( 'class' => 'fl fl--phone', 'data-depth' => '0.06' ) );
			echo '</div>';
			break;
		case 'hands':
			echo '<div class="svc__visual svc__visual--float" data-parallax-box>';
			$img( 0, array( 'class' => 'fl fl--hands', 'data-depth' => '0.04' ) );
			echo '</div>';
			break;
		case 'robots':
			echo '<div class="svc__visual svc__visual--robots">';
			foreach ( $s['images'] as $n => $unused ) {
				$img( $n, array( 'class' => 'bot bot--' . ( $n + 1 ) ) );
			}
			echo '</div>';
			break;
	}
};
?>

<main id="main" tabindex="-1">

  <section class="hero" id="top" data-hero>
    <canvas class="hero__canvas" aria-hidden="true" data-hero-canvas></canvas>
    <div class="wrap hero__grid">
      <div class="hero__copy">
        <h1 class="hero__title">
          <span class="hero__line"><span class="grad"><?php xa_e( 'hero_line1' ); ?></span></span>
          <span class="hero__line"><?php xa_e( 'hero_line2' ); ?></span>
          <span class="hero__line"><?php xa_e( 'hero_line3' ); ?></span>
        </h1>
        <p class="hero__do" aria-hidden="true">
          <span class="xw">X</span>
          <span class="hero__word" data-hero-word></span>
        </p>
        <p class="hero__note" data-hero-note><?php xa_e( 'hero_note' ); ?></p>
        <div class="actions">
          <a class="btn btn--primary" href="#contact"><?php xa_e( 'hero_cta1' ); ?></a>
          <a class="btn btn--ghost" href="#work"><?php xa_e( 'hero_cta2' ); ?></a>
        </div>
      </div>
      <div class="hero__spot" aria-hidden="true" data-hero-spot></div>
    </div>
    <div class="wrap">
      <ul class="wordbar" aria-label="<?php esc_attr_e( 'What we do', 'xagencia' ); ?>" data-wordbar></ul>
    </div>
  </section>

  <div class="ticker" aria-hidden="true">
    <div class="ticker__track" data-ticker>
      <?php foreach ( xa_lines( 'ticker' ) as $xagencia_word ) : ?><span><?php echo esc_html( $xagencia_word ); ?></span><i></i><?php endforeach; ?>
    </div>
  </div>

  <section class="band" id="about" aria-labelledby="about-h">
    <div class="wrap">
      <div class="about">
        <div class="about__copy">
          <h2 class="h2" id="about-h"><?php xa_h( 'about_title' ); ?></h2>
          <div class="prose">
            <p class="lead"><?php xa_e( 'about_lead' ); ?></p>
            <?php foreach ( xa_paras( 'about_body' ) as $xagencia_p ) : ?>
            <p><?php echo nl2br( esc_html( $xagencia_p ) ); ?></p>
            <?php endforeach; ?>
          </div>
          <dl class="facts">
            <?php for ( $xagencia_i = 1; $xagencia_i <= 3; $xagencia_i++ ) : ?>
              <?php if ( xa( "fact{$xagencia_i}_label" ) || xa( "fact{$xagencia_i}_value" ) ) : ?>
            <div class="reveal"><dt><?php xa_e( "fact{$xagencia_i}_label" ); ?></dt><dd><?php xa_e( "fact{$xagencia_i}_value" ); ?></dd></div>
              <?php endif; ?>
            <?php endfor; ?>
          </dl>
        </div>
        <figure class="about__art reveal" data-parallax-box>
          <?php xa_img( 'about_image', array( 'art/stage.webp', 'A dark stage lit by a crimson hourglass of light', 1100, 1375 ), array( 'data-depth' => '0.02' ) ); ?>
          <img class="about__mark" src="<?php echo esc_url( xa_asset( 'brand/xagencia-stacked.svg' ) ); ?>" alt="" width="717" height="1179" loading="lazy" data-depth="0.05">
        </figure>
      </div>

      <div class="tiles tiles--3">
        <?php foreach ( array( 'mission', 'vision', 'purpose' ) as $xagencia_n => $xagencia_k ) : ?>
        <article class="tile">
          <?php echo $xagencia_icons['tiles'][ $xagencia_n ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?>
          <h3 class="tile__title"><?php xa_e( "{$xagencia_k}_title" ); ?></h3>
          <p class="tile__text"><?php xa_e( "{$xagencia_k}_text" ); ?></p>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="band" id="services" aria-labelledby="services-h">
    <div class="wrap">
      <h2 class="h2" id="services-h"><?php xa_h( 'services_title' ); ?></h2>
      <p class="band__note"><?php xa_e( 'services_note' ); ?></p>

      <div class="svc" data-svc>
        <div class="svc__tabs" role="tablist" aria-label="<?php esc_attr_e( 'Services', 'xagencia' ); ?>">
          <?php
          $xagencia_t = 0;
          foreach ( $xagencia_services as $xagencia_i => $xagencia_s ) :
              $xagencia_on = 0 === $xagencia_t;
              ?>
          <button class="svc__tab<?php echo $xagencia_on ? ' is-on' : ''; ?>" role="tab" type="button" id="svc-t<?php echo (int) $xagencia_t; ?>" aria-controls="svc-p<?php echo (int) $xagencia_t; ?>" aria-selected="<?php echo $xagencia_on ? 'true' : 'false'; ?>"<?php echo $xagencia_on ? '' : ' tabindex="-1"'; ?>><span class="svc__num"><?php xa_e( "svc{$xagencia_i}_num" ); ?></span><span class="svc__name"><?php xa_e( "svc{$xagencia_i}_name" ); ?></span></button>
              <?php
              ++$xagencia_t;
          endforeach;
          ?>
        </div>

        <div class="svc__stage">
          <?php
          $xagencia_t = 0;
          foreach ( $xagencia_services as $xagencia_i => $xagencia_s ) :
              $xagencia_on = 0 === $xagencia_t;
              ?>
          <article class="svc__panel<?php echo $xagencia_on ? ' is-on' : ''; ?>" role="tabpanel" id="svc-p<?php echo (int) $xagencia_t; ?>" aria-labelledby="svc-t<?php echo (int) $xagencia_t; ?>"<?php echo $xagencia_on ? '' : ' hidden'; ?>>
              <?php $xagencia_visual( $xagencia_i, $xagencia_s ); ?>
            <div class="svc__body">
              <p class="svc__over"><?php xa_e( "svc{$xagencia_i}_over" ); ?></p>
              <h3 class="h3"><?php xa_e( "svc{$xagencia_i}_name" ); ?></h3>
              <ul class="caps">
                <?php foreach ( xa_lines( "svc{$xagencia_i}_caps" ) as $xagencia_cap ) : ?>
                <li><?php echo esc_html( $xagencia_cap ); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </article>
              <?php
              ++$xagencia_t;
          endforeach;
          ?>
        </div>
      </div>
    </div>
  </section>

  <section class="band" id="approach" aria-labelledby="approach-h">
    <div class="wrap">
      <h2 class="h2" id="approach-h"><?php xa_h( 'approach_title' ); ?></h2>
      <p class="band__note"><?php xa_e( 'approach_note' ); ?></p>
      <ol class="steps" data-steps>
        <?php for ( $xagencia_i = 1; $xagencia_i <= 5; $xagencia_i++ ) : ?>
        <li class="step"><span class="step__n"><?php echo (int) $xagencia_i; ?></span><h3 class="step__title"><?php xa_e( "step{$xagencia_i}_title" ); ?></h3><p><?php xa_e( "step{$xagencia_i}_text" ); ?></p></li>
        <?php endfor; ?>
      </ol>
    </div>
  </section>

  <section class="band" id="industries" aria-labelledby="industries-h">
    <div class="wrap">
      <h2 class="h2" id="industries-h"><?php xa_h( 'industries_title' ); ?></h2>
      <p class="band__note"><?php xa_e( 'industries_note' ); ?></p>
      <ul class="inds">
        <?php foreach ( xagencia_industries() as $xagencia_i => $xagencia_unused ) : ?>
          <?php if ( '' === trim( xa( "ind{$xagencia_i}_title" ) ) ) { continue; } ?>
        <li class="ind-card">
          <?php echo $xagencia_icons['industries'][ $xagencia_i ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed SVG. ?>
          <h3 class="ind-card__title"><?php xa_e( "ind{$xagencia_i}_title" ); ?></h3>
          <ul class="ind-card__list">
            <?php foreach ( xa_lines( "ind{$xagencia_i}_items" ) as $xagencia_item ) : ?><li><?php echo esc_html( $xagencia_item ); ?></li><?php endforeach; ?>
          </ul>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="band" id="work" aria-labelledby="work-h">
    <div class="wrap">
      <h2 class="sr-only" id="work-h"><?php esc_html_e( 'Our work', 'xagencia' ); ?></h2>
      <div class="chapters" role="tablist" aria-label="<?php esc_attr_e( 'Our work, by kind', 'xagencia' ); ?>" data-chapters>
        <?php
        $xagencia_first = true;
        foreach ( xagencia_kinds() as $xagencia_slug => $xagencia_label ) :
            ?>
        <button class="chapter<?php echo $xagencia_first ? ' is-on' : ''; ?>" role="tab" type="button" aria-selected="<?php echo $xagencia_first ? 'true' : 'false'; ?>" data-kind="<?php echo esc_attr( $xagencia_slug ); ?>"><span class="xw">X</span> <?php xa_e( 'work_' . $xagencia_slug ); ?><sup data-count="<?php echo esc_attr( $xagencia_slug ); ?>"></sup></button>
            <?php
            $xagencia_first = false;
        endforeach;
        ?>
      </div>
      <div class="gallery" data-gallery aria-live="polite"></div>
      <div class="actions actions--center">
        <button class="btn btn--ghost" type="button" data-more><?php xa_e( 'work_more' ); ?></button>
      </div>
    </div>
  </section>

  <section class="band" id="why" aria-labelledby="why-h">
    <div class="wrap">
      <h2 class="h2" id="why-h"><?php xa_h( 'why_title' ); ?></h2>
      <ul class="why">
        <?php foreach ( xa_lines( 'why_items' ) as $xagencia_n => $xagencia_line ) : ?>
        <li class="why__item why__item--<?php echo esc_attr( chr( 97 + ( $xagencia_n % 5 ) ) ); ?>"><?php echo esc_html( $xagencia_line ); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <section class="band band--flush" id="clients" aria-labelledby="clients-h">
    <div class="wrap">
      <h2 class="h2" id="clients-h"><?php xa_h( 'clients_title' ); ?></h2>
      <p class="band__note"><?php xa_e( 'clients_note' ); ?></p>
    </div>
    <div class="logos" data-logos></div>
  </section>

  <section class="band" id="where" aria-labelledby="where-h">
    <div class="wrap where">
      <div>
        <h2 class="h2" id="where-h"><?php xa_h( 'where_title' ); ?></h2>
        <ul class="places">
          <?php for ( $xagencia_i = 1; $xagencia_i <= 2; $xagencia_i++ ) : ?>
            <?php if ( '' === trim( xa( "office{$xagencia_i}_name" ) ) ) { continue; } ?>
          <li class="plate">
            <p class="plate__over"><?php xa_e( "office{$xagencia_i}_over" ); ?></p>
            <h3 class="h3"><?php xa_e( "office{$xagencia_i}_name" ); ?></h3>
            <p class="plate__text"><?php echo nl2br( esc_html( xa( "office{$xagencia_i}_text" ) ) ); ?></p>
          </li>
          <?php endfor; ?>
        </ul>
      </div>
      <div class="where__art reveal" aria-hidden="true">
        <span class="where__floor"></span>
        <img src="<?php echo esc_url( xa_asset( 'art/pin.webp' ) ); ?>" alt="" width="437" height="760" loading="lazy">
      </div>
    </div>
  </section>

  <div class="bigline" aria-hidden="true"><p data-bigline><?php echo esc_html( xa( 'bigline' ) ); ?> <i></i> <?php echo esc_html( xa( 'bigline' ) ); ?> <i></i> <?php echo esc_html( xa( 'bigline' ) ); ?></p></div>

  <section class="closing" id="contact" aria-labelledby="contact-h">
    <div class="wrap closing__inner">
      <div class="closing__lead">
        <h2 class="display" id="contact-h"><?php xa_h( 'contact_title' ); ?></h2>
        <p class="closing__text"><?php xa_e( 'contact_text' ); ?></p>
        <ul class="reach">
          <?php if ( xa( 'phone' ) ) : ?>
          <li><span><?php esc_html_e( 'Phone', 'xagencia' ); ?></span><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', xa( 'phone' ) ) ); ?>"><?php xa_e( 'phone' ); ?></a></li>
          <?php endif; ?>
          <?php if ( xa( 'email' ) ) : ?>
          <li><span><?php esc_html_e( 'Email', 'xagencia' ); ?></span><a href="mailto:<?php echo esc_attr( antispambot( xa( 'email' ) ) ); ?>"><?php echo esc_html( antispambot( xa( 'email' ) ) ); ?></a></li>
          <?php endif; ?>
          <?php if ( xa( 'instagram' ) ) : ?>
          <li><span><?php esc_html_e( 'Instagram', 'xagencia' ); ?></span><a href="<?php echo esc_url( xa( 'instagram_url' ) ); ?>" target="_blank" rel="noopener"><?php xa_e( 'instagram' ); ?></a></li>
          <?php endif; ?>
          <?php if ( xa( 'website' ) ) : ?>
          <li><span><?php esc_html_e( 'Website', 'xagencia' ); ?></span><a href="<?php echo esc_url( 'https://' . preg_replace( '#^https?://#', '', xa( 'website' ) ) ); ?>" target="_blank" rel="noopener"><?php xa_e( 'website' ); ?></a></li>
          <?php endif; ?>
          <?php if ( xa( 'address' ) ) : ?>
          <li><span><?php esc_html_e( 'Address', 'xagencia' ); ?></span><p><?php echo nl2br( esc_html( xa( 'address' ) ) ); ?></p></li>
          <?php endif; ?>
        </ul>
      </div>

      <form class="brief" novalidate data-form>
        <h3 class="h3"><?php xa_e( 'form_title' ); ?></h3>
        <div class="form__grid">
          <div class="field">
            <label for="f-name"><?php esc_html_e( 'Your name', 'xagencia' ); ?></label>
            <input id="f-name" name="name" type="text" autocomplete="name" required>
            <p class="field__error" hidden><?php esc_html_e( 'Enter your name.', 'xagencia' ); ?></p>
          </div>
          <div class="field">
            <label for="f-company"><?php esc_html_e( 'Company or brand', 'xagencia' ); ?></label>
            <input id="f-company" name="company" type="text" autocomplete="organization">
          </div>
          <div class="field">
            <label for="f-email"><?php esc_html_e( 'Email', 'xagencia' ); ?></label>
            <input id="f-email" name="email" type="email" autocomplete="email" required>
            <p class="field__error" hidden><?php esc_html_e( 'Enter an email address like name@company.com.', 'xagencia' ); ?></p>
          </div>
          <div class="field">
            <label for="f-phone"><?php esc_html_e( 'Phone', 'xagencia' ); ?> <span class="field__optional"><?php esc_html_e( '(optional)', 'xagencia' ); ?></span></label>
            <input id="f-phone" name="phone" type="tel" autocomplete="tel">
          </div>
        </div>
        <div class="hp" aria-hidden="true">
          <label for="f-website-url">Leave this empty</label>
          <input id="f-website-url" name="website_url" type="text" tabindex="-1" autocomplete="off">
        </div>
        <?php $xagencia_needs = xa_lines( 'form_needs' ); ?>
        <?php if ( $xagencia_needs ) : ?>
        <fieldset class="chipset field">
          <legend><?php esc_html_e( 'What do you need?', 'xagencia' ); ?></legend>
          <div class="chipset__row" data-chips>
            <?php foreach ( $xagencia_needs as $xagencia_need ) : ?>
            <button class="chip" type="button" aria-pressed="false"><?php echo esc_html( $xagencia_need ); ?></button>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <?php endif; ?>
        <div class="field">
          <label for="f-msg"><?php esc_html_e( 'About your project', 'xagencia' ); ?> <span class="field__optional"><?php esc_html_e( '(optional)', 'xagencia' ); ?></span></label>
          <textarea id="f-msg" name="message" rows="4"></textarea>
        </div>
        <div class="form__actions">
          <button class="btn btn--primary" type="submit"><?php xa_e( 'form_button' ); ?></button>
          <p class="form__privacy"><?php xa_e( 'form_privacy' ); ?></p>
        </div>
        <p class="form__status" role="status" data-form-status></p>
      </form>
    </div>
  </section>
</main>

<div class="lightbox" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Work viewer', 'xagencia' ); ?>" hidden data-lightbox>
  <button class="lightbox__close" type="button" data-lb-close><?php esc_html_e( 'Close', 'xagencia' ); ?></button>
  <button class="lightbox__nav lightbox__nav--prev" type="button" aria-label="<?php esc_attr_e( 'Previous', 'xagencia' ); ?>" data-lb-prev><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
  <figure class="lightbox__figure">
    <img alt="" data-lb-img>
    <figcaption><span data-lb-caption></span><span data-lb-count></span></figcaption>
  </figure>
  <button class="lightbox__nav lightbox__nav--next" type="button" aria-label="<?php esc_attr_e( 'Next', 'xagencia' ); ?>" data-lb-next><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
</div>

<?php
get_footer();
