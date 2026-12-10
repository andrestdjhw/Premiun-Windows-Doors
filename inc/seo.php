<?php
// SEO técnico, analítica y encabezados de seguridad (auditoría del 2026-12-10).

// Dominio de producción. En cualquier otro (staging, Local) el sitio no se indexa: noindex en cada página y
// robots.txt bloqueando todo. Al migrar a premiumwindows.com se indexa solo, sin tocar ajustes.
// Se puede cambiar con define('PWD_PRODUCTION_HOST', 'dominio.com') en wp-config.php.
function pwd_is_production() {
  $production = defined('PWD_PRODUCTION_HOST') ? PWD_PRODUCTION_HOST : 'premiumwindows.com';
  $host = strtolower((string) wp_parse_url(home_url(), PHP_URL_HOST));
  return $host === $production || $host === 'www.' . $production;
}

add_filter('wp_robots', function ($robots) {
  if (pwd_is_production()) return $robots;
  return array('noindex' => true, 'nofollow' => true);
}, 99);

add_filter('robots_txt', function ($output) {
  if (pwd_is_production()) return $output;
  return "# Staging: no indexar. En producción (premiumwindows.com) este archivo vuelve a ser el normal.\nUser-agent: *\nDisallow: /\n";
}, 99);

// ¿Hay artículos publicados? Sin artículos, el blog sale del footer y del sitemap y no se indexa.
function pwd_has_blog_posts() {
  static $has = null;
  if ($has === null) $has = (int) wp_count_posts('post')->publish > 0;
  return $has;
}

add_filter('wp_robots', function ($robots) {
  if (is_home() && !pwd_has_blog_posts()) $robots['noindex'] = true;
  return $robots;
});

// Sitemap: fuera las páginas que redirigen (/capabilities/, /resources/ → About) y el blog vacío.
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
  if ($post_type !== 'page') return $args;
  $exclude = array();
  foreach (array('capabilities', 'resources') as $path) {
    $page = get_page_by_path($path);
    if ($page) $exclude[] = $page->ID;
  }
  if (!pwd_has_blog_posts() && get_option('page_for_posts')) $exclude[] = (int) get_option('page_for_posts');
  $args['post__not_in'] = array_merge($args['post__not_in'] ?? array(), $exclude);
  return $args;
}, 10, 2);

// Sitemap: sin usuarios (/author/ redirige al blog).
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
  return $name === 'users' ? false : $provider;
}, 10, 2);

// Imagen al compartir (og:image). Cada plantilla puede pasar la suya con pwd_seo(..., $image);
// las entradas del blog usan su imagen destacada y el resto, la foto de la sede en Corona (1200×630).
function pwd_og_image($image = null) {
  static $current = null;
  if ($image !== null) $current = $image;
  return $current;
}

add_action('wp_head', function () {
  $image = pwd_og_image();
  if ($image && !preg_match('#^https?://#', $image)) $image = pwd_upload_url($image);
  if (!$image && is_singular('post') && has_post_thumbnail()) $image = get_the_post_thumbnail_url(null, 'large');
  if (!$image) $image = get_theme_file_uri('/assets/images/og/premium-windows-doors-corona.jpg');

  printf('<meta property="og:type" content="%s">' . "\n", is_singular('post') ? 'article' : 'website');
  printf('<meta property="og:site_name" content="%s">' . "\n", esc_attr(pwd_contact_info()['company']));
  printf('<meta property="og:image" content="%s">' . "\n", esc_url($image));
  if (strpos($image, 'premium-windows-doors-corona.jpg') !== false) {
    echo '<meta property="og:image:width" content="1200">' . "\n" . '<meta property="og:image:height" content="630">' . "\n";
  }
  echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}, 2);

// Schema de la empresa en todas las páginas: Organization + LocalBusiness (dirección, teléfono, horario y redes).
// Las redes son las mismas del topbar (src/components/TopBar/topbarData.js).
// PENDIENTE: el fax no se incluye hasta que el cliente confirme que sigue vigente.
add_action('wp_head', function () {
  $c = pwd_contact_info();
  $schema = array(
    '@context' => 'https://schema.org',
    '@type' => array('Organization', 'HomeAndConstructionBusiness'),
    '@id' => home_url('/#organization'),
    'name' => $c['company'],
    'url' => home_url('/'),
    'logo' => get_theme_file_uri('/assets/images/brand/logo-horizontal-color.png'),
    'image' => get_theme_file_uri('/assets/images/og/premium-windows-doors-corona.jpg'),
    'description' => 'California manufacturer of custom vinyl and aluminum windows and doors for residential, commercial and multifamily projects since 2001.',
    'foundingDate' => '2001',
    'telephone' => '+1-800-608-0252',
    'email' => $c['email'],
    'address' => array(
      '@type' => 'PostalAddress',
      'streetAddress' => '15 Longitude Way',
      'addressLocality' => 'Corona',
      'addressRegion' => 'CA',
      'postalCode' => '92881',
      'addressCountry' => 'US',
    ),
    'hasMap' => $c['mapUrl'],
    'openingHoursSpecification' => array(array(
      '@type' => 'OpeningHoursSpecification',
      'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
      'opens' => '08:00',
      'closes' => '17:00',
    )),
    'areaServed' => array('@type' => 'State', 'name' => 'California'),
    'sameAs' => array(
      'https://www.facebook.com/premiumwindows/',
      'https://www.instagram.com/premiumwindows_/',
      'https://www.linkedin.com/company/premium-windows-doors/',
      'https://www.bbb.org/us/ca/corona/profile/door-manufacturers/premium-windows-1126-850101245',
    ),
  );
  printf('<script type="application/ld+json">%s</script>' . "\n", wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}, 5);

// Google Analytics 4 o Google Tag Manager, solo si se define el ID en wp-config.php:
//   define('PWD_GA4_ID', 'G-XXXXXXXXXX');   o   define('PWD_GTM_ID', 'GTM-XXXXXXX');
// No se carga a usuarios con sesión de editor (no ensucian los datos) ni si el navegador envía
// Global Privacy Control, como promete la Política de privacidad.
function pwd_analytics_enabled() {
  return !current_user_can('edit_posts') && (defined('PWD_GA4_ID') && PWD_GA4_ID || defined('PWD_GTM_ID') && PWD_GTM_ID);
}

add_action('wp_head', function () {
  if (!pwd_analytics_enabled()) return;
  if (defined('PWD_GTM_ID') && PWD_GTM_ID) {
    printf(
      "<script>if(!navigator.globalPrivacyControl){(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',%s)}</script>\n",
      wp_json_encode(PWD_GTM_ID)
    );
    return;
  }
  printf(
    "<script>if(!navigator.globalPrivacyControl){var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+%1\$s;document.head.appendChild(s);window.dataLayer=window.dataLayer||[];window.gtag=function(){dataLayer.push(arguments)};gtag('js',new Date());gtag('config',%1\$s)}</script>\n",
    wp_json_encode(PWD_GA4_ID)
  );
}, 1);

// Encabezados de seguridad básicos en las páginas de WordPress.
add_action('send_headers', function () {
  if (headers_sent()) return;
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: SAMEORIGIN');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
  if (is_ssl()) header('Strict-Transport-Security: max-age=31536000');
});

// /readme.html delata la versión de WordPress. Se borra (es solo documentación) y se vuelve a borrar
// después de cada actualización del núcleo, que lo restaura.
function pwd_remove_core_readme() {
  $file = ABSPATH . 'readme.html';
  if (file_exists($file) && is_writable($file)) @unlink($file);
}
add_action('upgrader_process_complete', 'pwd_remove_core_readme');
add_action('admin_init', function () {
  if (get_option('pwd_readme_removed') === get_bloginfo('version')) return;
  pwd_remove_core_readme();
  update_option('pwd_readme_removed', get_bloginfo('version'));
});
