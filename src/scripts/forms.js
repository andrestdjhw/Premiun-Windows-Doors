// Envío de formularios con EmailJS (API REST, sin librería).
// Cada <form data-emailjs-form> trae sus credenciales en data-* desde pwd_emailjs_attrs().
// Antispam: honeypot (campo "website") + Google reCAPTCHA v2 en <div data-captcha> (pwd_captcha()).
// EmailJS valida el token (g-recaptcha-response) con la Secret Key configurada en la plantilla.
const EMAILJS_ENDPOINT = "https://api.emailjs.com/api/v1.0/email/send"
const RECAPTCHA_FIELD = "g-recaptcha-response"
const captchaWidgets = new WeakMap() // form → id del widget de reCAPTCHA

// Carga reCAPTCHA una sola vez y dibuja un widget por formulario.
function initCaptchas(forms) {
  const targets = forms.filter(form => form.dataset.recaptchaKey && form.querySelector("[data-captcha]"))
  if (!targets.length) return

  window.pwdRecaptchaReady = () => {
    targets.forEach(form => {
      const el = form.querySelector("[data-captcha]")
      const id = window.grecaptcha.render(el, {
        sitekey: form.dataset.recaptchaKey,
        theme: el.dataset.theme || "light",
        hl: document.documentElement.lang?.startsWith("es") ? "es" : "en",
      })
      captchaWidgets.set(form, id)
    })
  }

  const script = document.createElement("script")
  script.src = "https://www.google.com/recaptcha/api.js?onload=pwdRecaptchaReady&render=explicit"
  script.async = true
  script.defer = true
  document.head.appendChild(script)
}

// Junta los campos del formulario; los grupos de checkboxes se unen con comas.
function collectParams(form) {
  const params = {}
  new FormData(form).forEach((value, key) => {
    if (key === "website" || key === RECAPTCHA_FIELD) return // honeypot / token del captcha
    params[key] = params[key] ? `${params[key]}, ${value}` : value
  })
  // Resumen legible para la plantilla general de EmailJS ({{summary}}): una línea "Etiqueta: valor" por campo.
  params.summary = Object.entries(params)
    .filter(([key, value]) => key !== "consent" && value !== "")
    .map(([key, value]) => `${form.querySelector(`[name="${key}"]`)?.dataset.label || key}: ${value}`)
    .join("\n")
  params.form_name = form.dataset.emailjsForm
  params.page_url = window.location.href
  return params
}

function setStatus(form, type, message) {
  const status = form.querySelector("[data-form-status]")
  if (!status) return
  status.hidden = false
  status.dataset.type = type
  status.textContent = message
}

async function handleSubmit(e) {
  e.preventDefault()
  const form = e.currentTarget
  const button = form.querySelector('[type="submit"]')
  const { publicKey, serviceId, templateId, fallbackEmail } = form.dataset
  const errorMessage = `Something went wrong. Please try again or email us at ${fallbackEmail}.`

  // Los bots suelen llenar el campo oculto.
  if (form.elements.website?.value) return

  if (!publicKey || !serviceId || !templateId) {
    console.warn("EmailJS no está configurado: define las constantes PWD_EMAILJS_* en wp-config.php.")
    setStatus(form, "error", errorMessage)
    return
  }

  // Con captcha configurado, no se envía hasta que la persona lo complete.
  const params = collectParams(form)
  if (form.dataset.recaptchaKey) {
    const widget = captchaWidgets.get(form)
    const token = widget !== undefined && window.grecaptcha ? window.grecaptcha.getResponse(widget) : ""
    if (!token) {
      setStatus(form, "error", "Please confirm you are not a robot.")
      return
    }
    params[RECAPTCHA_FIELD] = token
  }

  button.disabled = true
  setStatus(form, "info", "Sending…")

  try {
    const response = await fetch(EMAILJS_ENDPOINT, {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        service_id: serviceId,
        template_id: templateId,
        user_id: publicKey,
        template_params: params,
      }),
    })
    if (!response.ok) throw new Error(await response.text())

    form.reset()
    setStatus(form, "success", form.dataset.successMessage || "Thank you. Your project was submitted and our team will follow up shortly.")
  } catch (error) {
    console.error("EmailJS:", error)
    setStatus(form, "error", errorMessage)
  } finally {
    button.disabled = false
    // Cada token sirve una sola vez.
    if (captchaWidgets.has(form)) window.grecaptcha.reset(captchaWidgets.get(form))
  }
}

export function initEmailForms() {
  const forms = [...document.querySelectorAll("form[data-emailjs-form]")]
  forms.forEach(form => form.addEventListener("submit", handleSubmit))
  initCaptchas(forms)
}

// Formularios de filtros (<form data-autosubmit>): se envían al cambiar un select.
export function initAutoSubmit() {
  document.querySelectorAll("form[data-autosubmit]").forEach(form => {
    form.querySelectorAll("[data-autosubmit-hide]").forEach(el => (el.hidden = true))
    form.querySelectorAll("select").forEach(select => select.addEventListener("change", () => form.requestSubmit()))
  })
}
