<?php
function spp_menu() {
  $locations = get_nav_menu_locations();

  if ( empty( $locations['spp-menu'] ) ) {
    return '';
  }

  $menu_items = wp_get_nav_menu_items( $locations['spp-menu'] );
  if ( empty( $menu_items ) ) {
    return '';
  }


  ob_start();
  ?>
  <section id="section-spp-menu">
    <div class="mts-container grid-menu">
      <?php foreach($menu_items as $index => $item) : 
        $icon_id        = (int) get_post_meta( $item->ID, 'icon_menu', true );
        $icon_id_hover  = (int) get_post_meta( $item->ID, 'icon_menu_hover', true );

        $icon_url       = $icon_id ? wp_get_attachment_url( $icon_id ) : '';
        $icon_url_hover = $icon_id_hover ? wp_get_attachment_url( $icon_id_hover ) : '';

        $url          = trim( (string) $item->url );
        $has_link     = ! empty( $url ) && $url !== '#';
        $active_class = ( 0 === $index ) ? ' active' : '';
        ?>

        <?php if ($has_link) : ?>

          <a href="<?php echo esc_url( $url ); ?>" class="spp-menu menu-box<?php echo esc_attr( $active_class ); ?>">
            <?php if ( $icon_url ) : ?>
              <img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $item->title ); ?>" class="menu-icon">
            <?php endif; ?>
            <?php if ( $icon_url_hover ) : ?>
              <img src="<?php echo esc_url( $icon_url_hover ); ?>" alt="<?php echo esc_attr( $item->title ); ?>" class="menu-icon-hover">
            <?php endif; ?>
            <p><?php echo esc_html( $item->title ); ?></p>
          </a>

        <?php else : ?>

          <span class="spp-menu menu-box no-link<?php echo esc_attr( $active_class ); ?>">
            <span class="menu-flip-inner">
              <span class="menu-flip-face menu-flip-front">
                <?php if ( $icon_url_hover ) : ?>
                  <img
                    src="<?php echo esc_url( $icon_url_hover ); ?>"
                    alt="<?php echo esc_attr( $item->title ); ?>"
                    class="menu-icon"
                  >
                <?php endif; ?>
                <p><?php echo esc_html( $item->title ); ?></p>
              </span>

              <span class="menu-flip-face menu-flip-back">
                <h3><?php echo esc_html( $item->title ); ?></h3>
                <p>Silahkan Menuju ke Sekolahan.</p>
              </span>
            </span>
          </span>

        <?php endif; ?>

      <?php endforeach; ?>
    </div>
  </section>
  <?php
  
return ob_get_clean();
}
add_shortcode('spp-menu', 'spp_menu');