<?php
// Pantalla de acceso de WordPress (wp-login.php) con la marca de Premium Windows & Doors:
// logo, colores de marca e isotipo de fondo. El logo enlaza al sitio en vez de a wordpress.org.

// En login_head con prioridad 20: después de la hoja login.css de WordPress (se imprime en login_head, prioridad 9),
// si no, la de WordPress pisa estos estilos.
add_action('login_head', function () {
  $logo = esc_url(get_theme_file_uri('/assets/images/brand/logo-horizontal-color-560.png'));
  $mark = esc_url(get_theme_file_uri('/assets/images/brand/isotipo-mono.png'));
  ?>
  <style>
    body.login {
      background: #ebeef0;
      font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      position: relative;
      overflow-x: hidden;
    }
    body.login::before {
      content: "";
      position: fixed;
      right: -8rem;
      bottom: -10rem;
      width: 38rem;
      height: 38rem;
      background: url("<?php echo $mark; ?>") no-repeat center / contain;
      opacity: 0.06;
      pointer-events: none;
    }
    body.login::after {
      content: "";
      position: fixed;
      inset: 0 0 auto 0;
      height: 6px;
      background: linear-gradient(90deg, #072842 0%, #0c4977 55%, #1668a8 100%);
    }
    .login h1 a {
      background-image: url("<?php echo $logo; ?>");
      background-size: contain;
      background-position: center;
      width: 280px;
      height: 67px;
      margin-bottom: 28px;
    }
    .login form {
      border: 1px solid #dbe5ee;
      border-radius: 2px;
      box-shadow: 0 20px 40px -24px rgba(7, 40, 66, 0.35);
    }
    .login label { color: #0f172a; }
    .login input[type="text"]:focus,
    .login input[type="password"]:focus,
    .login input[type="email"]:focus,
    .login input[type="checkbox"]:focus {
      border-color: #1668a8;
      box-shadow: 0 0 0 1px #1668a8;
    }
    .wp-core-ui .button-primary {
      background: #0c4977;
      border-color: #0c4977;
      border-radius: 2px;
    }
    .wp-core-ui .button-primary:hover,
    .wp-core-ui .button-primary:focus {
      background: #0a3a5e;
      border-color: #0a3a5e;
    }
    .wp-core-ui .button-primary:focus { box-shadow: 0 0 0 1px #fff, 0 0 0 3px #1668a8; }
    .login .button.wp-hide-pw .dashicons,
    .login input[type="checkbox"]:checked::before { color: #0c4977; }
    .login #nav a,
    .login #backtoblog a,
    .login .privacy-policy-link { color: #115889; }
    .login #nav a:hover,
    .login #backtoblog a:hover,
    .login .privacy-policy-link:hover { color: #072842; }
    .login .message,
    .login .notice,
    .login .success { border-left-color: #1668a8; }
  </style>
  <?php
}, 20);

// El logo lleva al sitio y su texto alternativo es el nombre de la empresa.
add_filter('login_headerurl', function () {
  return home_url('/');
});
add_filter('login_headertext', function () {
  return pwd_contact_info()['company'];
});

// Barra superior (admin y sitio con sesión iniciada): el logo de WordPress se cambia por el isotipo de Premium,
// enlaza al sitio y se quitan los enlaces a wordpress.org de su menú.
add_action('admin_bar_menu', function ($bar) {
  foreach (array('about', 'contribute', 'wporg', 'documentation', 'learn', 'support-forums', 'feedback', 'wp-logo-external') as $node) {
    $bar->remove_node($node);
  }
  $bar->add_node(array(
    'id' => 'wp-logo',
    'title' => '<span class="ab-icon" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html(pwd_contact_info()['company']) . '</span>',
    'href' => home_url('/'),
    'meta' => array('title' => pwd_contact_info()['company']),
  ));
}, 20);

function pwd_admin_bar_logo_css() {
  if (!is_admin_bar_showing()) return;
  printf(
    '<style>#wpadminbar #wp-admin-bar-wp-logo>.ab-item .ab-icon:before{content:"";display:block;width:20px;height:20px;background:url("%s") no-repeat center/contain;filter:brightness(0) invert(1);opacity:.85;top:0}#wpadminbar #wp-admin-bar-wp-logo:hover>.ab-item .ab-icon:before{opacity:1}</style>',
    esc_url(get_theme_file_uri('/assets/images/brand/isotipo-mono.png'))
  );
}
add_action('admin_head', 'pwd_admin_bar_logo_css');
add_action('wp_head', 'pwd_admin_bar_logo_css');
