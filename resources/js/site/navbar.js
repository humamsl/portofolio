// Menu mengambang di mobile muncul setelah scroll melewati 150px.
const SHOWN = ['top-0', 'opacity-100']
const HIDDEN = ['-top-10', 'opacity-0']

export function initNavbar() {
  const menu = document.querySelector('[data-navbar-menu]')
  if (!menu) return

  const update = () => {
    const active = window.scrollY > 150
    SHOWN.forEach((c) => menu.classList.toggle(c, active))
    HIDDEN.forEach((c) => menu.classList.toggle(c, !active))
  }

  update()
  window.addEventListener('scroll', update, { passive: true })
}
