// Saat dibuka lewat tautan seperti /#project, browser bisa gagal menggulir karena preloader
// mengunci halaman dan tinggi section berubah setelah React terpasang. Ulangi setelah "load",
// kecuali pengunjung sudah mulai menggulir sendiri.
export function scrollToHashOnLoad() {
  if (!location.hash) return

  const inputs = ['wheel', 'touchmove', 'keydown', 'pointerdown']
  const controller = new AbortController()
  let interacted = false
  const markInteracted = () => { interacted = true }
  inputs.forEach((name) => window.addEventListener(name, markInteracted, { passive: true, signal: controller.signal }))

  window.addEventListener('load', () => {
    controller.abort()
    if (interacted) return
    document.getElementById(location.hash.slice(1))?.scrollIntoView({ behavior: 'instant' })
  }, { once: true })
}
