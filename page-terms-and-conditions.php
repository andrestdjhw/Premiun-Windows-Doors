<?php
// Página Terms & Conditions (slug: terms-and-conditions). La crea pwd_ensure_legal_pages().
pwd_seo(
  'Terms & Conditions | Premium Windows & Doors',
  'Terms for using the Premium Windows & Doors website, including form submissions, product information, intellectual property and liability limits.',
  '/terms-and-conditions/'
);

get_header();

$c = pwd_contact_info();
$company = esc_html($c['company']);
$address = esc_html($c['address']);
$email = esc_html($c['email']);
$phone = esc_html($c['phone']);
$privacy_url = esc_url(home_url('/privacy-policy/'));

$sections = array(
  array(
    'id' => 'acceptance',
    'title' => 'Acceptance of These Terms',
    'content' => <<<HTML
<p>These Terms &amp; Conditions ("Terms") govern your use of the {$company} website (the "Website"). By accessing or using the Website, you agree to these Terms and to our <a href="{$privacy_url}">Privacy Policy</a>. If you do not agree, please do not use the Website.</p>
<p>In these Terms, "we," "us" and "our" refer to {$company}, and "you" refers to any person or business using the Website.</p>
HTML
  ),
  array(
    'id' => 'use-of-website',
    'title' => 'Use of the Website',
    'content' => <<<HTML
<p>You may use the Website for lawful purposes only, including learning about our products, requesting quotes, accessing resources and contacting our team. You agree not to:</p>
<ul>
  <li>Use the Website in any way that violates applicable laws or regulations;</li>
  <li>Submit false, misleading or fraudulent information, or impersonate any person or business;</li>
  <li>Send spam, unsolicited advertising or automated submissions through our forms;</li>
  <li>Attempt to gain unauthorized access to the Website, its servers or any connected systems;</li>
  <li>Introduce viruses, malware or any other harmful code;</li>
  <li>Scrape, copy or harvest content or data from the Website by automated means without our written permission.</li>
</ul>
HTML
  ),
  array(
    'id' => 'forms-submissions',
    'title' => 'Forms and Submissions',
    'content' => <<<HTML
<p>When you submit a form on the Website, such as a quote request, contact form, service request or dealer application, you agree that the information you provide is accurate and complete and that you are authorized to share it.</p>
<p>Our forms are delivered through <strong>EmailJS</strong>, a third-party email service. By submitting a form, you acknowledge that your information will be transmitted through EmailJS to our team, as described in our <a href="{$privacy_url}">Privacy Policy</a>.</p>
<p>By providing your email address and phone number, you agree that we may contact you by email or phone about your request. Submitting a form does not create a customer, dealer or business relationship, and we may decline any request at our discretion.</p>
HTML
  ),
  array(
    'id' => 'quotes-products-pricing',
    'title' => 'Quotes, Products and Pricing',
    'content' => <<<HTML
<p>Product descriptions, images, specifications, performance ratings, colors and finishes shown on the Website are provided for general information. Actual products may vary, and we may change product lines, specifications and availability at any time without notice.</p>
<p>Any quote, estimate or pricing information provided through the Website or in response to a form submission is <strong>not a binding offer</strong>. Quotes are subject to final measurements, project review, product availability and written confirmation. All sales are governed exclusively by the written sales agreement, order confirmation and applicable warranty documents provided at the time of purchase.</p>
HTML
  ),
  array(
    'id' => 'warranty',
    'title' => 'Warranty Information',
    'content' => <<<HTML
<p>Product warranties are provided only through the written warranty documents that apply to each product. Warranty information on the Website is a summary for convenience and does not modify, extend or replace the terms of the applicable written warranty.</p>
HTML
  ),
  array(
    'id' => 'intellectual-property',
    'title' => 'Intellectual Property',
    'content' => <<<HTML
<p>All content on the Website, including text, images, logos, product names, drawings, catalogs, brochures, technical documents and design, is owned by {$company} or its licensors and is protected by copyright, trademark and other laws.</p>
<p>You may view and download materials for your personal use or for evaluating and specifying our products in your projects. You may not otherwise copy, modify, distribute, sell or publicly display any content without our prior written permission.</p>
HTML
  ),
  array(
    'id' => 'third-party-links',
    'title' => 'Third-Party Links and Services',
    'content' => <<<HTML
<p>The Website may contain links to third-party websites and services, such as Google Maps, social media platforms, the Better Business Bureau and partner portals. These links are provided for convenience. We do not control and are not responsible for their content, policies or practices, and your use of them is at your own risk and subject to their terms.</p>
HTML
  ),
  array(
    'id' => 'disclaimer',
    'title' => 'Disclaimer of Warranties',
    'content' => <<<HTML
<p>The Website and all content are provided <strong>"as is" and "as available"</strong>, without warranties of any kind, express or implied, including warranties of merchantability, fitness for a particular purpose and non-infringement. We do not warrant that the Website will be uninterrupted, error-free or free of harmful components, or that the information on it is complete or current.</p>
<p>Information on the Website is not professional, engineering or code-compliance advice. Always consult qualified professionals and local building codes for your specific project.</p>
HTML
  ),
  array(
    'id' => 'limitation-of-liability',
    'title' => 'Limitation of Liability',
    'content' => <<<HTML
<p>To the fullest extent permitted by law, {$company} and its owners, employees and partners will not be liable for any indirect, incidental, special, consequential or punitive damages, or any loss of profits, data or business, arising out of or related to your use of, or inability to use, the Website, even if we have been advised of the possibility of such damages.</p>
<p>Nothing in these Terms limits any liability that cannot be limited under applicable law.</p>
HTML
  ),
  array(
    'id' => 'indemnification',
    'title' => 'Indemnification',
    'content' => <<<HTML
<p>You agree to indemnify and hold harmless {$company} from any claims, losses, damages and expenses, including reasonable attorneys' fees, arising from your misuse of the Website, your violation of these Terms or your violation of any rights of a third party.</p>
HTML
  ),
  array(
    'id' => 'governing-law',
    'title' => 'Governing Law',
    'content' => <<<HTML
<p>These Terms are governed by the laws of the State of California, without regard to its conflict of law rules. Any dispute arising out of or related to these Terms or the Website will be brought exclusively in the state or federal courts located in Riverside County, California, and you consent to the jurisdiction of those courts.</p>
HTML
  ),
  array(
    'id' => 'changes',
    'title' => 'Changes to These Terms',
    'content' => <<<HTML
<p>We may update these Terms from time to time. When we do, we will revise the "Last updated" date at the top of this page. Your continued use of the Website after changes are posted means you accept the updated Terms.</p>
<p>If any provision of these Terms is found to be unenforceable, the remaining provisions will remain in full force and effect.</p>
HTML
  ),
  array(
    'id' => 'contact-us',
    'title' => 'Contact Us',
    'content' => <<<HTML
<p>If you have any questions about these Terms, please contact us:</p>
<p>
  <strong>{$company}</strong><br>
  {$address}<br>
  Email: <a href="mailto:{$email}">{$email}</a><br>
  Phone: <a href="{$c['phoneHref']}">{$phone}</a>
</p>
HTML
  ),
);

// Traducción de cortesía al español (mismos id de sección). Si cambia el texto en inglés, actualizar también aquí.
$sections_es = array(
  array(
    'id' => 'acceptance',
    'title' => 'Aceptación de estos Términos',
    'content' => <<<HTML
<p>Estos Términos y condiciones ("Términos") rigen el uso del sitio web de {$company} (el "Sitio web"). Al acceder al Sitio web o usarlo, usted acepta estos Términos y nuestra <a href="{$privacy_url}">Política de privacidad</a>. Si no está de acuerdo, le pedimos no usar el Sitio web.</p>
<p>En estos Términos, "nosotros" y "nuestro" se refieren a {$company}, y "usted" se refiere a cualquier persona o empresa que use el Sitio web.</p>
HTML
  ),
  array(
    'id' => 'use-of-website',
    'title' => 'Uso del Sitio web',
    'content' => <<<HTML
<p>Puede usar el Sitio web solo con fines lícitos, como conocer nuestros productos, solicitar cotizaciones, consultar recursos y comunicarse con nuestro equipo. Usted se compromete a no:</p>
<ul>
  <li>Usar el Sitio web de cualquier forma que infrinja las leyes o los reglamentos aplicables;</li>
  <li>Enviar información falsa, engañosa o fraudulenta, ni hacerse pasar por otra persona o empresa;</li>
  <li>Enviar spam, publicidad no solicitada o envíos automatizados a través de nuestros formularios;</li>
  <li>Intentar acceder sin autorización al Sitio web, a sus servidores o a cualquier sistema conectado;</li>
  <li>Introducir virus, malware o cualquier otro código dañino;</li>
  <li>Extraer, copiar o recolectar contenido o datos del Sitio web por medios automatizados sin nuestro permiso por escrito.</li>
</ul>
HTML
  ),
  array(
    'id' => 'forms-submissions',
    'title' => 'Formularios y envíos',
    'content' => <<<HTML
<p>Cuando envía un formulario en el Sitio web, como una solicitud de cotización, un formulario de contacto, una solicitud de servicio o una solicitud para ser dealer, usted declara que la información que proporciona es exacta y completa y que está autorizado para compartirla.</p>
<p>Nuestros formularios se envían a través de <strong>EmailJS</strong>, un servicio externo de correo electrónico. Al enviar un formulario, usted reconoce que su información se transmitirá a nuestro equipo a través de EmailJS, como se describe en nuestra <a href="{$privacy_url}">Política de privacidad</a>.</p>
<p>Al proporcionar su correo electrónico y su número de teléfono, usted acepta que podamos comunicarnos con usted por correo o por teléfono sobre su solicitud. Enviar un formulario no crea una relación de cliente, de dealer ni comercial, y podemos rechazar cualquier solicitud a nuestro criterio.</p>
HTML
  ),
  array(
    'id' => 'quotes-products-pricing',
    'title' => 'Cotizaciones, productos y precios',
    'content' => <<<HTML
<p>Las descripciones, imágenes, especificaciones, valores de desempeño, colores y acabados de los productos que se muestran en el Sitio web son información general. Los productos reales pueden variar, y podemos cambiar las líneas de productos, las especificaciones y la disponibilidad en cualquier momento y sin previo aviso.</p>
<p>Cualquier cotización, estimación o información de precios que se proporcione a través del Sitio web o como respuesta a un formulario <strong>no es una oferta vinculante</strong>. Las cotizaciones están sujetas a las medidas finales, la revisión del proyecto, la disponibilidad de los productos y la confirmación por escrito. Todas las ventas se rigen exclusivamente por el contrato de venta por escrito, la confirmación del pedido y los documentos de garantía aplicables que se entreguen al momento de la compra.</p>
HTML
  ),
  array(
    'id' => 'warranty',
    'title' => 'Información de garantía',
    'content' => <<<HTML
<p>Las garantías de los productos se otorgan únicamente mediante los documentos de garantía por escrito que correspondan a cada producto. La información de garantía del Sitio web es un resumen para su comodidad y no modifica, amplía ni sustituye los términos de la garantía escrita aplicable.</p>
HTML
  ),
  array(
    'id' => 'intellectual-property',
    'title' => 'Propiedad intelectual',
    'content' => <<<HTML
<p>Todo el contenido del Sitio web, incluidos textos, imágenes, logotipos, nombres de productos, planos, catálogos, folletos, documentos técnicos y diseño, es propiedad de {$company} o de sus licenciantes y está protegido por las leyes de derechos de autor, de marcas y otras.</p>
<p>Puede ver y descargar materiales para su uso personal o para evaluar y especificar nuestros productos en sus proyectos. Fuera de eso, no puede copiar, modificar, distribuir, vender ni mostrar públicamente ningún contenido sin nuestro permiso previo por escrito.</p>
HTML
  ),
  array(
    'id' => 'third-party-links',
    'title' => 'Enlaces y servicios de terceros',
    'content' => <<<HTML
<p>El Sitio web puede incluir enlaces a sitios y servicios de terceros, como Google Maps, redes sociales, el Better Business Bureau y portales de socios. Estos enlaces se ofrecen para su comodidad. No controlamos su contenido, sus políticas ni sus prácticas y no somos responsables de ellos; su uso es bajo su propio riesgo y está sujeto a sus términos.</p>
HTML
  ),
  array(
    'id' => 'disclaimer',
    'title' => 'Exclusión de garantías',
    'content' => <<<HTML
<p>El Sitio web y todo su contenido se ofrecen <strong>"tal cual" y "según disponibilidad"</strong>, sin garantías de ningún tipo, expresas o implícitas, incluidas las garantías de comerciabilidad, de idoneidad para un fin determinado y de no infracción. No garantizamos que el Sitio web funcione sin interrupciones ni errores o esté libre de componentes dañinos, ni que su información esté completa o actualizada.</p>
<p>La información del Sitio web no constituye asesoría profesional, de ingeniería ni de cumplimiento de códigos. Consulte siempre a profesionales calificados y los códigos de construcción locales para su proyecto.</p>
HTML
  ),
  array(
    'id' => 'limitation-of-liability',
    'title' => 'Limitación de responsabilidad',
    'content' => <<<HTML
<p>En la máxima medida permitida por la ley, {$company} y sus propietarios, empleados y socios no serán responsables de ningún daño indirecto, incidental, especial, consecuente o punitivo, ni de ninguna pérdida de ganancias, datos o negocio, que resulte de su uso del Sitio web o de la imposibilidad de usarlo, o que esté relacionado con ello, aunque se nos haya advertido de la posibilidad de tales daños.</p>
<p>Nada en estos Términos limita una responsabilidad que no pueda limitarse conforme a la ley aplicable.</p>
HTML
  ),
  array(
    'id' => 'indemnification',
    'title' => 'Indemnización',
    'content' => <<<HTML
<p>Usted se compromete a indemnizar y a mantener libre de responsabilidad a {$company} frente a cualquier reclamación, pérdida, daño y gasto, incluidos los honorarios razonables de abogados, que resulten del mal uso que usted haga del Sitio web, de su incumplimiento de estos Términos o de la violación de derechos de terceros.</p>
HTML
  ),
  array(
    'id' => 'governing-law',
    'title' => 'Ley aplicable',
    'content' => <<<HTML
<p>Estos Términos se rigen por las leyes del Estado de California, sin tener en cuenta sus normas sobre conflictos de leyes. Cualquier controversia que surja de estos Términos o del Sitio web, o que esté relacionada con ellos, se presentará exclusivamente ante los tribunales estatales o federales ubicados en el Condado de Riverside, California, y usted acepta la jurisdicción de dichos tribunales.</p>
HTML
  ),
  array(
    'id' => 'changes',
    'title' => 'Cambios a estos Términos',
    'content' => <<<HTML
<p>Podemos actualizar estos Términos de vez en cuando. Cuando lo hagamos, cambiaremos la fecha de "Última actualización" en la parte superior de esta página. Si sigue usando el Sitio web después de que se publiquen los cambios, significa que acepta los Términos actualizados.</p>
<p>Si alguna disposición de estos Términos resulta inaplicable, las demás disposiciones seguirán plenamente vigentes.</p>
HTML
  ),
  array(
    'id' => 'contact-us',
    'title' => 'Contáctenos',
    'content' => <<<HTML
<p>Si tiene preguntas sobre estos Términos, comuníquese con nosotros:</p>
<p>
  <strong>{$company}</strong><br>
  {$address}<br>
  Correo electrónico: <a href="mailto:{$email}">{$email}</a><br>
  Teléfono: <a href="{$c['phoneHref']}">{$phone}</a>
</p>
HTML
  ),
);

get_template_part('template-parts/legal-page', null, array(
  'title' => 'Terms & Conditions',
  'updated' => 'September 24, 2026',
  'intro' => 'Please read these Terms & Conditions carefully. They explain the rules for using our website, submitting forms and relying on the information we publish.',
  'sections' => $sections,
  'related' => array('label' => 'Privacy Policy', 'href' => home_url('/privacy-policy/')),
  'intro_es' => 'Lea con atención estos Términos y condiciones. Explican las reglas para usar nuestro sitio web, enviar formularios y apoyarse en la información que publicamos.',
  'sections_es' => $sections_es,
  'related_es' => array('label' => 'Política de privacidad', 'href' => home_url('/privacy-policy/')),
));

get_footer();
