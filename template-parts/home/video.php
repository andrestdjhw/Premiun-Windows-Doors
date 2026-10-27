<?php
// Sección: video de presentación (justo después del hero). Lógica en src/scripts/video-feature.js.
// Los navegadores bloquean el autoplay con sonido, así que al entrar en pantalla corre una vista previa
// en silencio (los subtítulos van incrustados) y el botón "Watch with sound" lo reinicia con audio.
// Archivos optimizados desde VIDEOWEBPremiumWindows.mp4 (1080p 15 Mbps, 140 MB): H.264 con fast start,
// 1080p a 3.5 Mbps para desktop y 720p a 1.8 Mbps para móvil.
$video = array(
  'desktop' => pwd_upload_url('2026/10/premium-video-1080.mp4'),
  'mobile' => pwd_upload_url('2026/10/premium-video-720.mp4'),
  'poster' => pwd_upload_url('2026/10/premium-video-poster.jpg'),
  'duration' => '1:14',
);
?>
<section class="relative isolate overflow-hidden bg-surface py-20 lg:py-28">
  <?php echo pwd_brand_mark('bottom-left', 'light'); ?>
  <div class="site-container">
    <div class="grid gap-6 lg:grid-cols-12 lg:items-end lg:gap-16">
      <div <?php echo pwd_reveal(); ?> class="lg:col-span-7">
        <p class="eyebrow text-brand-600">Meet Premium</p>
        <h2 class="mt-4 text-3xl font-semibold tracking-tight text-slate-900 lg:text-4xl">Welcome to Premium Windows &amp; Doors.</h2>
      </div>
      <p <?php echo pwd_reveal(1); ?> class="text-lg leading-relaxed text-slate-600 lg:col-span-5">
        A short look at who we are, how we build, and what we manufacture in Corona, California.
      </p>
    </div>

    <div
      data-video-feature
      data-src-desktop="<?php echo esc_url($video['desktop']); ?>"
      data-src-mobile="<?php echo esc_url($video['mobile']); ?>"
      <?php echo pwd_reveal(1, 150); ?>
      class="group/video relative mt-12 overflow-hidden rounded-sm bg-slate-900 shadow-2xl shadow-brand-950/25 lg:mt-14"
    >
      <video
        data-video
        poster="<?php echo esc_url($video['poster']); ?>"
        preload="none"
        playsinline
        muted
        class="aspect-video w-full bg-slate-900 object-cover"
      ></video>

      <!-- Vista previa: velo + botón para ver con sonido (subido con pb-[%] para no tapar los subtítulos incrustados). -->
      <button
        type="button"
        data-video-play
        class="absolute inset-0 flex flex-col items-center justify-center gap-3 pb-[16%] bg-linear-to-t sm:gap-5 sm:pb-[10%] from-brand-950/70 via-brand-950/25 to-brand-950/10 text-white transition-opacity duration-500"
      >
        <span class="relative flex size-16 items-center justify-center sm:size-20 lg:size-24">
          <span aria-hidden="true" class="absolute inset-0 animate-ping rounded-full bg-white/30 motion-reduce:hidden"></span>
          <span class="relative flex size-full items-center justify-center rounded-full bg-white text-brand-800 shadow-xl transition-transform duration-300 group-hover/video:scale-110">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="ml-1 size-8 lg:size-10"><path d="M7 4.5v15a1 1 0 0 0 1.5.86l12.5-7.5a1 1 0 0 0 0-1.72L8.5 3.64A1 1 0 0 0 7 4.5Z" /></svg>
          </span>
        </span>
        <span class="flex flex-col items-center gap-1 text-center">
          <span class="text-base font-semibold tracking-tight sm:text-lg lg:text-xl">Watch with sound</span>
          <span class="hidden font-mono text-xs tracking-[0.2em] text-white/75 uppercase sm:block"><?php echo esc_html($video['duration']); ?> · Company overview</span>
        </span>
      </button>

      <!-- Pantalla final. -->
      <div data-video-end hidden class="absolute inset-0 flex flex-col items-center justify-center gap-6 bg-brand-950/85 px-6 text-center text-white">
        <p class="text-2xl font-semibold tracking-tight lg:text-3xl">Ready to start your project?</p>
        <div class="flex flex-col gap-3 sm:flex-row">
          <button type="button" data-video-replay class="inline-flex items-center justify-center gap-2 rounded-sm border border-white/40 px-6 py-3.5 text-[15px] font-medium transition-colors hover:border-white hover:bg-white hover:text-brand-950">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="size-4"><path d="M3 12a9 9 0 1 0 3-6.7L3 8" /><path d="M3 3v5h5" /></svg>
            Watch again
          </button>
          <?php echo pwd_button('Explore Products', home_url('/products/'), 'light'); ?>
        </div>
      </div>
    </div>
  </div>
</section>
