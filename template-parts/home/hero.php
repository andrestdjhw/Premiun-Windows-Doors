<?php
// Hero con video de fondo (toma de dron de la sede en Corona) + franja de confianza.
// CTA principal: productos; secundario: profesionales.
// Video optimizado desde PremiumWindowsHero.mp4 (720p, 74 s), sin audio para que el navegador permita el autoplay:
// 720p a 2 Mbps en desktop y 540p a 1 Mbps en móvil. Pausa/reproducción: initHeroVideo() en src/scripts/video-feature.js.
// Alto: hero + franja de confianza llenan juntos el viewport menos el header sticky (116px / 140px desde xl);
// la franja mantiene su alto y el hero (flex-1) ocupa el resto, con mínimo para pantallas bajas.
$video = array(
  'desktop' => pwd_upload_url('2026/10/premium-hero-720.mp4'),
  'mobile' => pwd_upload_url('2026/10/premium-hero-540.mp4'),
  'poster' => pwd_upload_url('2026/10/premium-hero-poster.jpg'),
);

$trust = array(
  array('icon' => 'factory', 'title' => 'Manufacturing in Corona, CA', 'label' => 'Since 2001'),
  array('icon' => 'shield-check', 'title' => 'A+ BBB Accredited', 'label' => 'Trusted business'),
  array('icon' => 'file-badge', 'title' => 'AAMA & NFRC Certifications', 'label' => 'Depending on series'),
  array('icon' => 'award', 'title' => 'Transferable Lifetime Warranty', 'label' => 'Built to last'),
);
?>
<div class="flex min-h-[calc(100svh-116px)] flex-col xl:min-h-[calc(100svh-140px)]">
<section
  data-hero-video
  class="relative isolate flex min-h-[480px] flex-1 items-center overflow-hidden bg-slate-900 lg:min-h-[460px]"
>
  <div aria-hidden="true" class="absolute inset-0 -z-10">
    <video
      data-hero-video-el
      autoplay
      muted
      loop
      playsinline
      preload="metadata"
      poster="<?php echo esc_url($video['poster']); ?>"
      class="size-full object-cover"
    >
      <source src="<?php echo esc_url($video['mobile']); ?>" type="video/mp4" media="(max-width: 767px)">
      <source src="<?php echo esc_url($video['desktop']); ?>" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-slate-950/65 lg:bg-transparent lg:bg-linear-to-r lg:from-slate-950/85 lg:via-slate-950/55 lg:via-50% lg:to-slate-950/10"></div>
    <div class="absolute inset-0 bg-linear-to-t from-slate-950/40 via-transparent to-transparent"></div>
  </div>

  <div class="site-container py-16 lg:py-20 short:lg:py-10">
    <div class="max-w-2xl">
      <p <?php echo pwd_reveal(); ?> class="font-mono text-xs uppercase tracking-[0.35em] text-brand-100">Engineered for a brighter tomorrow</p>
      <h1 <?php echo pwd_reveal(1); ?> data-i18n="home.hero.title" class="mt-7 text-[40px] leading-[1.05] tracking-tight text-white sm:text-5xl xl:text-[64px] short:mt-5 short:xl:text-[52px]">
        <span class="font-light">High-Performance</span>
        <span class="block font-bold text-brand-300">Windows &amp; Doors.</span>
        <span class="block font-medium">Manufactured in California.</span>
      </h1>
      <p <?php echo pwd_reveal(2); ?> class="mt-7 max-w-xl text-lg leading-relaxed text-white/85 short:mt-5">
        Custom solutions for residential, commercial and multifamily projects, backed by over two decades of manufacturing expertise.
      </p>
      <div <?php echo pwd_reveal(3); ?> class="mt-9 flex flex-col gap-4 sm:flex-row short:mt-7">
        <?php echo pwd_button('Explore Products', home_url('/products/'), 'light'); ?>
        <?php echo pwd_button('For Professionals', home_url('/professionals/'), 'outline-light'); ?>
      </div>
    </div>
  </div>

  <button
    type="button"
    data-hero-video-toggle
    aria-pressed="false"
    aria-label="Pause background video"
    class="absolute top-5 right-5 flex size-11 items-center justify-center rounded-full border border-white/40 text-white backdrop-blur-sm transition-colors hover:border-white hover:bg-white hover:text-brand-950 xl:right-10 2xl:right-12"
  >
    <svg data-icon-pause viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-4"><rect x="6" y="5" width="4" height="14" rx="1" /><rect x="14" y="5" width="4" height="14" rx="1" /></svg>
    <svg data-icon-play hidden viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-4"><path d="M7 4.5v15a1 1 0 0 0 1.5.86l12.5-7.5a1 1 0 0 0 0-1.72L8.5 3.64A1 1 0 0 0 7 4.5Z" /></svg>
  </button>
</section>

<section aria-label="Why Premium" class="bg-linear-to-r from-brand-950 via-brand-900 to-brand-700 text-white">
  <?php // Espacio para el selector EN/ES flotante (abajo a la derecha), que tapaba la última tarjeta: abajo en 2 columnas, a la derecha en 4. ?>
  <ul class="site-container grid grid-cols-1 divide-y divide-white/15 sm:grid-cols-2 sm:divide-y-0 sm:pb-12 lg:grid-cols-4 lg:divide-x lg:pb-0">
    <?php foreach ($trust as $i => $item) : ?>
      <li <?php echo pwd_reveal($i); ?> class="flex items-center gap-5 py-7 sm:py-8 lg:justify-center lg:py-6 short:lg:py-4 lg:px-6 lg:first:justify-start lg:first:pl-0 lg:last:justify-end lg:last:pr-28">
        <span class="flex size-14 shrink-0 items-center justify-center rounded-full bg-white/10 ring-1 ring-white/20">
          <?php echo pwd_icon($item['icon'], 'size-7 text-white'); ?>
        </span>
        <div>
          <p class="max-w-[12rem] text-[17px] leading-snug font-medium text-white"><?php echo esc_html($item['title']); ?></p>
          <p class="mt-2 font-mono text-[11px] uppercase tracking-[0.2em] text-brand-100/70"><?php echo esc_html($item['label']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>
</div>
