// Video de presentación del Home ([data-video-feature], template-parts/home/video.php).
// - No descarga nada hasta que la sección entra en pantalla (preload="none" + src asignado al verse).
// - Al entrar en pantalla: vista previa en silencio y en loop con la versión ligera (720p) en todos los tamaños.
// - "Watch with sound": reinicia desde el principio con audio y controles nativos; en desktop cambia a 1080p,
//   así los 1080p solo se descargan si alguien decide ver el video.
// - Al salir de pantalla se pausa; al terminar muestra la pantalla final.
const MOBILE_QUERY = "(max-width: 767px)"

export function initVideoFeature() {
  document.querySelectorAll("[data-video-feature]").forEach(setup)
}

function setup(root) {
  const video = root.querySelector("[data-video]")
  const play = root.querySelector("[data-video-play]")
  const end = root.querySelector("[data-video-end]")
  const replay = root.querySelector("[data-video-replay]")
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches
  let withSound = false

  // full: versión para ver con sonido (1080p en desktop); si no, la vista previa ligera.
  const load = (full = false) => {
    const src = full && !window.matchMedia(MOBILE_QUERY).matches ? root.dataset.srcDesktop : root.dataset.srcMobile
    if (video.getAttribute("src") === src) return
    video.src = src
    video.preload = "auto"
  }

  const startPreview = () => {
    if (withSound || reducedMotion) return
    load()
    video.muted = true
    video.loop = true
    video.play().catch(() => {})
  }

  const playWithSound = () => {
    load(true)
    withSound = true
    end.hidden = true
    play.classList.add("pointer-events-none", "opacity-0")
    play.tabIndex = -1
    video.loop = false
    video.muted = false
    video.controls = true
    video.currentTime = 0
    video.play().catch(() => {
      // Si el navegador igual bloquea el audio, deja los controles para que el usuario lo active.
      video.muted = true
      video.play().catch(() => {})
    })
  }

  play.addEventListener("click", playWithSound)
  replay.addEventListener("click", playWithSound)

  video.addEventListener("ended", () => {
    if (!withSound) return
    video.controls = false
    end.hidden = false
    replay.focus({ preventScroll: true })
  })

  if (!("IntersectionObserver" in window)) return

  // Carga y reproduce al verse (no antes, para no descargar video que nadie ve); pausa al salir.
  new IntersectionObserver(
    ([entry]) => {
      if (entry.isIntersecting) {
        if (!withSound) startPreview()
      } else if (!video.paused) {
        video.pause()
      }
    },
    { threshold: 0.5 }
  ).observe(root)
}

// Video de fondo del hero ([data-hero-video]): botón de pausa, pausa fuera de pantalla y respeta
// "reducir movimiento" (se queda en el poster).
export function initHeroVideo() {
  const root = document.querySelector("[data-hero-video]")
  if (!root) return
  const video = root.querySelector("[data-hero-video-el]")
  const toggle = root.querySelector("[data-hero-video-toggle]")
  let userPaused = window.matchMedia("(prefers-reduced-motion: reduce)").matches

  const render = () => {
    toggle.setAttribute("aria-pressed", String(userPaused))
    toggle.setAttribute("aria-label", userPaused ? "Play background video" : "Pause background video")
    toggle.querySelector("[data-icon-pause]").hidden = userPaused
    toggle.querySelector("[data-icon-play]").hidden = !userPaused
  }
  const sync = visible => (visible && !userPaused ? video.play().catch(() => {}) : video.pause())

  toggle.addEventListener("click", () => {
    userPaused = !userPaused
    render()
    sync(true)
  })
  render()
  if (userPaused) video.pause()

  if ("IntersectionObserver" in window) {
    new IntersectionObserver(([entry]) => sync(entry.isIntersecting)).observe(root)
  }
}
