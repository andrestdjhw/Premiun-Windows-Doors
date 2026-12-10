<?php
// Plantilla compartida de las páginas legales.
// $args: title, updated, intro, sections (array de id, title, content), related (label, href).
// Versión en español (opcional): intro_es, sections_es (mismos id) y related_es. Se imprimen las dos versiones y el
// CSS muestra la del idioma elegido (data-lang-block, src/index.css), así el texto legal no pasa por el diccionario.
$legal = wp_parse_args($args, array('title' => get_the_title(), 'updated' => '', 'intro' => '', 'sections' => array(), 'related' => null, 'intro_es' => '', 'sections_es' => array(), 'related_es' => null));
$versions = array('en' => array('intro' => $legal['intro'], 'sections' => $legal['sections'], 'related' => $legal['related'], 'toc' => 'On this page', 'see_also' => 'See also our'));
if ($legal['sections_es']) {
  $versions['es'] = array('intro' => $legal['intro_es'], 'sections' => $legal['sections_es'], 'related' => $legal['related_es'], 'toc' => 'En esta página', 'see_also' => 'Consulte también nuestros');
}
$bilingual = count($versions) > 1;
?>

<main id="content" class="bg-white">
  <header class="border-b border-slate-200 bg-surface">
    <div class="mx-auto max-w-[1536px] px-5 py-14 xl:px-10 xl:py-20 2xl:px-12">
      <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-600">Legal</p>
      <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-900 xl:text-5xl"><?php echo esc_html($legal['title']); ?></h1>
      <?php if ($legal['updated']) : ?>
        <p class="mt-4 text-sm text-slate-500">Last updated: <?php echo esc_html($legal['updated']); ?></p>
      <?php endif; ?>
      <?php foreach ($versions as $lang => $version) : if (!$version['intro']) continue; ?>
        <p data-i18n-skip <?php if ($bilingual) printf('data-lang-block="%s" lang="%s"', $lang, $lang); ?> class="mt-6 max-w-3xl text-lg leading-relaxed text-slate-600"><?php echo esc_html($version['intro']); ?></p>
      <?php endforeach; ?>
      <?php // En español aparece este aviso (src/i18n/es.js → keys): traducción de cortesía, o solo inglés si no hay versión ES. ?>
      <p data-i18n="<?php echo $bilingual ? 'legal.translation' : 'legal.english-only'; ?>" class="mt-6 max-w-3xl rounded-sm border-l-4 border-brand-600 bg-brand-50 p-4 text-[15px] text-slate-700 empty:hidden"></p>
    </div>
  </header>

  <?php foreach ($versions as $lang => $version) : ?>
  <div data-i18n-skip <?php if ($bilingual) printf('data-lang-block="%s" lang="%s"', $lang, $lang); ?> class="mx-auto grid max-w-[1536px] gap-10 px-5 py-12 lg:grid-cols-12 lg:gap-12 xl:px-10 xl:py-16 2xl:px-12">
    <aside class="lg:col-span-4 xl:col-span-3">
      <details class="group rounded-sm border border-slate-200 lg:sticky lg:top-40 lg:border-0" open>
        <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-xs font-semibold uppercase tracking-[0.16em] text-slate-900 lg:pointer-events-none lg:px-0 lg:pt-0 [&::-webkit-details-marker]:hidden">
          <?php echo esc_html($version['toc']); ?>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" class="size-4 transition-transform group-open:rotate-180 lg:hidden"><path d="m6 9 6 6 6-6" /></svg>
        </summary>
        <ol class="space-y-1 border-t border-slate-200 px-4 py-3 text-sm lg:border-l lg:border-t-0 lg:px-0 lg:py-0">
          <?php foreach ($version['sections'] as $i => $section) : ?>
            <li>
              <a href="#<?php echo esc_attr($section['id'] . ($lang === 'en' ? '' : '-' . $lang)); ?>" class="block py-1 text-slate-600 transition-colors hover:text-brand-700 lg:-ml-px lg:border-l lg:border-transparent lg:pl-4 lg:hover:border-brand-600">
                <?php echo esc_html(($i + 1) . '. ' . $section['title']); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
      </details>
    </aside>

    <article class="prose prose-slate max-w-3xl lg:col-span-8 prose-headings:tracking-tight prose-a:text-brand-700 prose-h2:mt-12 prose-h2:text-2xl [&>section:first-child>h2]:mt-0">
      <?php foreach ($version['sections'] as $i => $section) : ?>
        <?php // Los id se repiten entre idiomas, pero solo un bloque está visible; el de español lleva sufijo -es. ?>
        <section id="<?php echo esc_attr($section['id'] . ($lang === 'en' ? '' : '-' . $lang)); ?>" class="scroll-mt-40">
          <h2><?php echo esc_html(($i + 1) . '. ' . $section['title']); ?></h2>
          <?php echo $section['content']; // Contenido estático definido en la plantilla de la página. ?>
        </section>
      <?php endforeach; ?>

      <?php if ($version['related']) : ?>
        <p class="mt-12 border-t border-slate-200 pt-6 text-sm">
          <?php echo esc_html($version['see_also']); ?> <a href="<?php echo esc_url($version['related']['href']); ?>"><?php echo esc_html($version['related']['label']); ?></a>.
        </p>
      <?php endif; ?>
    </article>
  </div>
  <?php endforeach; ?>
</main>
