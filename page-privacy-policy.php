<?php
// Página Privacy Policy (slug: privacy-policy). La crea pwd_ensure_legal_pages().
pwd_seo(
  'Privacy Policy | Premium Windows & Doors',
  'How Premium Windows & Doors collects, uses and protects the personal information you share through our website and forms, and your privacy rights.',
  '/privacy-policy/'
);

get_header();

$c = pwd_contact_info();
$company = esc_html($c['company']);
$address = esc_html($c['address']);
$email = esc_html($c['email']);
$phone = esc_html($c['phone']);
$terms_url = esc_url(home_url('/terms-and-conditions/'));

$sections = array(
  array(
    'id' => 'information-we-collect',
    'title' => 'Information We Collect',
    'content' => <<<HTML
<p>We collect personal information that you choose to give us, and a limited amount of technical information that is collected automatically when you visit our website.</p>
<h3>Information you provide</h3>
<p>When you request a quote, contact us, submit a service or warranty request, apply to become a dealer or otherwise fill out a form on our website, we may collect:</p>
<ul>
  <li>Your name, email address and phone number;</li>
  <li>Your company name, role and professional details (for architects, contractors, developers and dealers);</li>
  <li>Your project address, city or ZIP code;</li>
  <li>Project details such as product interests, quantities, timelines and any message you include.</li>
</ul>
<h3>Information collected automatically</h3>
<p>Like most websites, our servers and service providers may automatically record information such as your IP address, browser type, device type, pages visited, referring page and the date and time of your visit. This information is used to operate, secure and improve the website.</p>
<p>We do not knowingly collect sensitive personal information, such as Social Security numbers, financial account numbers or health information, through our website. Please do not include this information in form submissions.</p>
HTML
  ),
  array(
    'id' => 'how-we-use-information',
    'title' => 'How We Use Your Information',
    'content' => <<<HTML
<p>We use the information we collect to:</p>
<ul>
  <li>Respond to your inquiries and prepare quotes;</li>
  <li>Provide product information, technical documentation and project support;</li>
  <li>Process service, warranty and dealer requests;</li>
  <li>Communicate with you about your project or request by email or phone;</li>
  <li>Maintain the security of our website and prevent spam and abuse;</li>
  <li>Understand how our website is used so we can improve it;</li>
  <li>Comply with legal obligations and enforce our <a href="{$terms_url}">Terms &amp; Conditions</a>.</li>
</ul>
<p>We will only send you marketing communications if you have asked to receive them or where otherwise permitted by law, and you can opt out at any time.</p>
HTML
  ),
  array(
    'id' => 'website-forms-emailjs',
    'title' => 'Website Forms, EmailJS and reCAPTCHA',
    'content' => <<<HTML
<p>Our website forms are powered by <strong>EmailJS</strong>, a third-party email delivery service. When you submit a form, the information you enter is sent directly from your browser to EmailJS, which delivers it to our team by email. Our website does not store form submissions in its own database.</p>
<p>EmailJS acts as a service provider on our behalf and processes your information only to deliver your message to us. EmailJS may keep a temporary record of sent messages as part of its service. You can learn more in the <a href="https://www.emailjs.com/legal/privacy-policy/" target="_blank" rel="noopener noreferrer">EmailJS Privacy Policy</a>.</p>
<p>Once your message reaches us, it is stored in our business email systems and handled according to this Privacy Policy.</p>
<p>To protect our forms from spam, we use <strong>Google reCAPTCHA</strong>. reCAPTCHA collects hardware and software information, such as device and application data, and sends it to Google to verify that a form is being submitted by a person. Use of reCAPTCHA is subject to the Google <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Privacy Policy</a> and <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer">Terms of Service</a>.</p>
HTML
  ),
  array(
    'id' => 'how-we-share-information',
    'title' => 'How We Share Your Information',
    'content' => <<<HTML
<p><strong>We do not sell your personal information, and we do not share it for cross-context behavioral advertising.</strong> We only share personal information in the following situations:</p>
<ul>
  <li><strong>Service providers</strong> that help us operate our business and website, such as EmailJS (form delivery), Google reCAPTCHA (spam protection), web hosting and email providers. They may only use the information to provide services to us.</li>
  <li><strong>Authorized dealers and installation partners</strong>, when needed to respond to your request, prepare a quote or complete your project in your area.</li>
  <li><strong>Legal and safety reasons</strong>, when required by law, subpoena or court order, or to protect the rights, property or safety of our company, our customers or others.</li>
  <li><strong>Business transfers</strong>, as part of a merger, acquisition or sale of assets, in which case your information remains subject to this policy.</li>
</ul>
HTML
  ),
  array(
    'id' => 'cookies-third-party-links',
    'title' => 'Cookies and Third-Party Links',
    'content' => <<<HTML
<p>Our website may use cookies and similar technologies that are necessary for it to work properly and to understand how visitors use it. You can control or delete cookies through your browser settings; some features may not function correctly if cookies are disabled.</p>
<p>Our website links to third-party websites and services, including Google Maps, Facebook, Instagram, LinkedIn, the Better Business Bureau and Google Business Profile. These services have their own privacy policies, and we are not responsible for their practices. We encourage you to review their policies before providing them any information.</p>
HTML
  ),
  array(
    'id' => 'data-retention-security',
    'title' => 'Data Retention and Security',
    'content' => <<<HTML
<p>We keep personal information only for as long as reasonably necessary for the purposes described in this policy, such as responding to your request, supporting your project and warranty, and meeting legal, accounting or reporting requirements. When information is no longer needed, we delete it or de-identify it.</p>
<p>We use reasonable administrative, technical and physical safeguards to protect your information. Form submissions are transmitted over encrypted (HTTPS) connections. However, no method of transmission over the internet or electronic storage is completely secure, and we cannot guarantee absolute security.</p>
HTML
  ),
  array(
    'id' => 'california-privacy-rights',
    'title' => 'Your California Privacy Rights',
    'content' => <<<HTML
<p>If you are a California resident, the California Consumer Privacy Act, as amended by the California Privacy Rights Act (together, the "CCPA"), gives you the following rights regarding your personal information:</p>
<ul>
  <li><strong>Right to know</strong> the categories and specific pieces of personal information we have collected about you, the sources, the purposes and the categories of third parties with whom we share it;</li>
  <li><strong>Right to delete</strong> personal information we have collected from you, subject to certain exceptions;</li>
  <li><strong>Right to correct</strong> inaccurate personal information;</li>
  <li><strong>Right to opt out</strong> of the sale or sharing of personal information. As explained above, we do not sell or share your personal information;</li>
  <li><strong>Right to non-discrimination</strong> for exercising any of these rights.</li>
</ul>
<p>In the past 12 months, we have collected the following categories of personal information for the business purposes described in this policy: identifiers (such as name, email, phone and IP address), professional information, and internet or network activity information. We collect this information directly from you and from your use of our website.</p>
<p>To exercise your rights, email us at <a href="mailto:{$email}">{$email}</a> or call us toll-free at <a href="{$c['phoneHref']}">{$phone}</a>. We will need to verify your identity before responding, and you may use an authorized agent to submit a request on your behalf. We will respond within the timeframes required by law.</p>
<p>We also honor Global Privacy Control (GPC) browser signals as a valid request to opt out of the sale or sharing of personal information.</p>
HTML
  ),
  array(
    'id' => 'childrens-privacy',
    'title' => "Children's Privacy",
    'content' => <<<HTML
<p>Our website is intended for adults and businesses and is not directed to children under 16. We do not knowingly collect personal information from children. If you believe a child has provided us with personal information, please contact us and we will delete it.</p>
HTML
  ),
  array(
    'id' => 'changes',
    'title' => 'Changes to This Policy',
    'content' => <<<HTML
<p>We may update this Privacy Policy from time to time. When we do, we will revise the "Last updated" date at the top of this page. If we make material changes, we will provide additional notice on our website. We encourage you to review this policy periodically.</p>
HTML
  ),
  array(
    'id' => 'contact-us',
    'title' => 'Contact Us',
    'content' => <<<HTML
<p>If you have any questions about this Privacy Policy or how we handle your personal information, please contact us:</p>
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
    'id' => 'information-we-collect',
    'title' => 'Información que recopilamos',
    'content' => <<<HTML
<p>Recopilamos la información personal que usted decide compartir con nosotros y una cantidad limitada de información técnica que se obtiene automáticamente cuando visita nuestro sitio web.</p>
<h3>Información que usted nos proporciona</h3>
<p>Cuando solicita una cotización, se comunica con nosotros, envía una solicitud de servicio o de garantía, solicita ser dealer o completa cualquier otro formulario de nuestro sitio web, podemos recopilar:</p>
<ul>
  <li>Su nombre, correo electrónico y número de teléfono;</li>
  <li>El nombre de su empresa, su cargo y datos profesionales (en el caso de arquitectos, contratistas, desarrolladores y dealers);</li>
  <li>La dirección, ciudad o código postal de su proyecto;</li>
  <li>Detalles del proyecto, como los productos que le interesan, cantidades, plazos y cualquier mensaje que incluya.</li>
</ul>
<h3>Información que se recopila automáticamente</h3>
<p>Como la mayoría de los sitios web, nuestros servidores y proveedores de servicios pueden registrar automáticamente información como su dirección IP, el tipo de navegador y de dispositivo, las páginas visitadas, la página de procedencia y la fecha y hora de su visita. Esta información se usa para operar, proteger y mejorar el sitio web.</p>
<p>No recopilamos a sabiendas información personal sensible, como números de Seguro Social, números de cuentas financieras o información de salud, a través de nuestro sitio web. Le pedimos no incluir este tipo de información en los formularios.</p>
HTML
  ),
  array(
    'id' => 'how-we-use-information',
    'title' => 'Cómo usamos su información',
    'content' => <<<HTML
<p>Usamos la información que recopilamos para:</p>
<ul>
  <li>Responder a sus consultas y preparar cotizaciones;</li>
  <li>Ofrecer información de productos, documentación técnica y soporte para proyectos;</li>
  <li>Tramitar solicitudes de servicio, de garantía y de dealers;</li>
  <li>Comunicarnos con usted por correo electrónico o por teléfono sobre su proyecto o solicitud;</li>
  <li>Mantener la seguridad de nuestro sitio web y prevenir el spam y el abuso;</li>
  <li>Entender cómo se usa nuestro sitio web para poder mejorarlo;</li>
  <li>Cumplir con obligaciones legales y hacer valer nuestros <a href="{$terms_url}">Términos y condiciones</a>.</li>
</ul>
<p>Solo le enviaremos comunicaciones de marketing si usted lo ha solicitado o si la ley lo permite de otro modo, y puede darse de baja en cualquier momento.</p>
HTML
  ),
  array(
    'id' => 'website-forms-emailjs',
    'title' => 'Formularios del sitio web, EmailJS y reCAPTCHA',
    'content' => <<<HTML
<p>Los formularios de nuestro sitio web funcionan con <strong>EmailJS</strong>, un servicio externo de envío de correo electrónico. Cuando usted envía un formulario, la información que ingresa se envía directamente desde su navegador a EmailJS, que la entrega a nuestro equipo por correo electrónico. Nuestro sitio web no guarda los formularios enviados en su propia base de datos.</p>
<p>EmailJS actúa como proveedor de servicios en nuestro nombre y procesa su información únicamente para entregarnos su mensaje. EmailJS puede conservar un registro temporal de los mensajes enviados como parte de su servicio. Puede obtener más información en la <a href="https://www.emailjs.com/legal/privacy-policy/" target="_blank" rel="noopener noreferrer">Política de privacidad de EmailJS</a>.</p>
<p>Una vez que su mensaje nos llega, se guarda en nuestros sistemas de correo electrónico de la empresa y se trata conforme a esta Política de privacidad.</p>
<p>Para proteger nuestros formularios contra el spam, usamos <strong>Google reCAPTCHA</strong>. reCAPTCHA recopila información de hardware y software, como datos del dispositivo y de la aplicación, y la envía a Google para verificar que el formulario lo envía una persona. El uso de reCAPTCHA está sujeto a la <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Política de privacidad</a> y a las <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer">Condiciones de servicio</a> de Google.</p>
HTML
  ),
  array(
    'id' => 'how-we-share-information',
    'title' => 'Cómo compartimos su información',
    'content' => <<<HTML
<p><strong>No vendemos su información personal ni la compartimos para publicidad conductual entre contextos.</strong> Solo compartimos información personal en las siguientes situaciones:</p>
<ul>
  <li><strong>Proveedores de servicios</strong> que nos ayudan a operar nuestro negocio y nuestro sitio web, como EmailJS (envío de formularios), Google reCAPTCHA (protección contra spam) y los proveedores de alojamiento web y de correo electrónico. Solo pueden usar la información para prestarnos sus servicios.</li>
  <li><strong>Dealers autorizados y socios de instalación</strong>, cuando sea necesario para responder a su solicitud, preparar una cotización o completar su proyecto en su zona.</li>
  <li><strong>Razones legales y de seguridad</strong>, cuando lo exija la ley, una citación o una orden judicial, o para proteger los derechos, los bienes o la seguridad de nuestra empresa, nuestros clientes u otras personas.</li>
  <li><strong>Transferencias de negocio</strong>, como parte de una fusión, adquisición o venta de activos; en ese caso, su información sigue sujeta a esta política.</li>
</ul>
HTML
  ),
  array(
    'id' => 'cookies-third-party-links',
    'title' => 'Cookies y enlaces de terceros',
    'content' => <<<HTML
<p>Nuestro sitio web puede usar cookies y tecnologías similares que son necesarias para su buen funcionamiento y para entender cómo lo usan los visitantes. Puede controlar o eliminar las cookies desde la configuración de su navegador; algunas funciones podrían no funcionar correctamente si las desactiva.</p>
<p>Nuestro sitio web incluye enlaces a sitios y servicios de terceros, como Google Maps, Facebook, Instagram, LinkedIn, el Better Business Bureau y Google Business Profile. Estos servicios tienen sus propias políticas de privacidad y no somos responsables de sus prácticas. Le recomendamos revisarlas antes de proporcionarles cualquier información.</p>
HTML
  ),
  array(
    'id' => 'data-retention-security',
    'title' => 'Conservación y seguridad de los datos',
    'content' => <<<HTML
<p>Conservamos la información personal solo durante el tiempo razonablemente necesario para los fines descritos en esta política, como responder a su solicitud, dar soporte a su proyecto y a su garantía, y cumplir requisitos legales, contables o de información. Cuando la información ya no es necesaria, la eliminamos o la anonimizamos.</p>
<p>Usamos medidas de seguridad administrativas, técnicas y físicas razonables para proteger su información. Los formularios se transmiten mediante conexiones cifradas (HTTPS). Sin embargo, ningún método de transmisión por internet ni de almacenamiento electrónico es completamente seguro, por lo que no podemos garantizar una seguridad absoluta.</p>
HTML
  ),
  array(
    'id' => 'california-privacy-rights',
    'title' => 'Sus derechos de privacidad en California',
    'content' => <<<HTML
<p>Si usted reside en California, la Ley de Privacidad del Consumidor de California, modificada por la Ley de Derechos de Privacidad de California (en conjunto, la "CCPA"), le otorga los siguientes derechos sobre su información personal:</p>
<ul>
  <li><strong>Derecho a saber</strong> qué categorías y qué datos concretos de información personal hemos recopilado sobre usted, de qué fuentes, con qué fines y con qué categorías de terceros los compartimos;</li>
  <li><strong>Derecho a eliminar</strong> la información personal que hemos recopilado de usted, con ciertas excepciones;</li>
  <li><strong>Derecho a corregir</strong> información personal inexacta;</li>
  <li><strong>Derecho a excluirse</strong> de la venta o del intercambio de información personal. Como se explicó antes, no vendemos ni compartimos su información personal;</li>
  <li><strong>Derecho a no ser discriminado</strong> por ejercer cualquiera de estos derechos.</li>
</ul>
<p>En los últimos 12 meses hemos recopilado las siguientes categorías de información personal para los fines comerciales descritos en esta política: identificadores (como nombre, correo electrónico, teléfono y dirección IP), información profesional e información de actividad en internet o en la red. Recopilamos esta información directamente de usted y de su uso de nuestro sitio web.</p>
<p>Para ejercer sus derechos, escríbanos a <a href="mailto:{$email}">{$email}</a> o llámenos sin costo al <a href="{$c['phoneHref']}">{$phone}</a>. Necesitaremos verificar su identidad antes de responder, y puede designar a un agente autorizado para presentar una solicitud en su nombre. Responderemos dentro de los plazos que exige la ley.</p>
<p>También respetamos las señales de Global Privacy Control (GPC) del navegador como una solicitud válida para excluirse de la venta o del intercambio de información personal.</p>
HTML
  ),
  array(
    'id' => 'childrens-privacy',
    'title' => 'Privacidad de los menores',
    'content' => <<<HTML
<p>Nuestro sitio web está dirigido a adultos y empresas, no a menores de 16 años. No recopilamos a sabiendas información personal de menores. Si cree que un menor nos ha proporcionado información personal, comuníquese con nosotros y la eliminaremos.</p>
HTML
  ),
  array(
    'id' => 'changes',
    'title' => 'Cambios a esta política',
    'content' => <<<HTML
<p>Podemos actualizar esta Política de privacidad de vez en cuando. Cuando lo hagamos, cambiaremos la fecha de "Última actualización" en la parte superior de esta página. Si los cambios son importantes, lo avisaremos además en nuestro sitio web. Le recomendamos revisar esta política periódicamente.</p>
HTML
  ),
  array(
    'id' => 'contact-us',
    'title' => 'Contáctenos',
    'content' => <<<HTML
<p>Si tiene preguntas sobre esta Política de privacidad o sobre cómo tratamos su información personal, comuníquese con nosotros:</p>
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
  'title' => 'Privacy Policy',
  'updated' => 'September 24, 2026',
  'intro' => "This Privacy Policy explains how {$c['company']} collects, uses and protects the personal information you share with us when you visit our website or submit a form.",
  'sections' => $sections,
  'related' => array('label' => 'Terms & Conditions', 'href' => home_url('/terms-and-conditions/')),
  'intro_es' => "Esta Política de privacidad explica cómo {$c['company']} recopila, usa y protege la información personal que usted comparte con nosotros cuando visita nuestro sitio web o envía un formulario.",
  'sections_es' => $sections_es,
  'related_es' => array('label' => 'Términos y condiciones', 'href' => home_url('/terms-and-conditions/')),
));

get_footer();
