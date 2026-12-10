<?php
function second_menu() {
  $locations = get_nav_menu_locations();

  if ( empty( $locations['second-menu'] ) ) {
    return '';
  }

  $menu_items = wp_get_nav_menu_items( $locations['second-menu'] );
  if ( empty( $menu_items ) ) {
    return '';
  }


  ob_start();
  ?>
  <section id="section-second-menu">
    <div class="mts-container grid-second-menu">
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

          <a href="<?php echo esc_url( $url ); ?>" class="second-menu menu-box<?php echo esc_attr( $active_class ); ?>">
            <?php if ( $icon_url ) : ?>
              <img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $item->title ); ?>" class="menu-icon">
            <?php endif; ?>
            <?php if ( $icon_url_hover ) : ?>
              <img src="<?php echo esc_url( $icon_url_hover ); ?>" alt="<?php echo esc_attr( $item->title ); ?>" class="menu-icon-hover">
            <?php endif; ?>
            <p><?php echo esc_html( $item->title ); ?></p>
          </a>

        <?php else : ?>

          <span class="second-menu menu-box">
            <?php if ( $icon_url ) : ?>
              <img src="<?php echo esc_url( $icon_url ); ?>" alt="<?php echo esc_attr( $item->title ); ?>" class="menu-icon">
            <?php endif; ?>
            <?php if ( $icon_url_hover ) : ?>
              <img src="<?php echo esc_url( $icon_url_hover ); ?>" alt="<?php echo esc_attr( $item->title ); ?>" class="menu-icon-hover">
            <?php endif; ?>
            <p><?php echo esc_html( $item->title ); ?></p>
          </span>

        <?php endif; ?>

      <?php endforeach; ?>
    </div>
  </section>
  <?php
  
return ob_get_clean();
}
add_shortcode('second-menu', 'second_menu');