<footer class="site-footer">
  <div class="footer-inner">
    <div class="footer-brand">
      <a href="<?php echo esc_url( home_url( '/ratelier/' ) ); ?>" class="footer-logo">
       <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="">
        <span class="footer-wordmark">RATELIER</span>
      </a>
    </div>

    <div class="footer-hours">
      <p>Mon - Thu: 9:00 - 18:00</p>
      <p>Fri - Sat: 10:00 - 21:00</p>
    </div>

    <nav class="footer-nav" aria-label="<?php esc_attr_e( 'Footer navigation', 'textdomaintomodify' ); ?>">
     <?php
      wp_nav_menu( array(
      'menu'      => 'Footer Menu 1',
      'menu_id'   => 'menu-footer',
      'container' => false,
      ) );
      ?>
    </nav>

    <div class="footer-contact">
      <p><a href="mailto:max@mustermann.at">max@mustermann.at</a><br>
      <a href="mailto:maxina@musterfrau.at">maxina@musterfrau.at</a></p>
      <p><a href="tel:+43316123456">+43 316 123 456</a></p>
    </div>
  </div>

  <div class="footer-bottom">
    <p>An academic design project for &ldquo;Web Design &amp; Development&rdquo; at FH JOANNEUM. Ratelier is a fictional studio, no actual bookings or payments are processed.</p>
    <p style="margin-top: 0.75rem; display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap;">
      <a href="<?php echo esc_url( home_url( '/legal-notice/' ) ); ?>" style="text-decoration: underline; text-underline-offset: 4px;">Legal Notice</a>
      <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>" style="text-decoration: underline; text-underline-offset: 4px;">Privacy Policy</a>
    </p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>