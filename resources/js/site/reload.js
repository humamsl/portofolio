// Perilaku asli: saat halaman di-reload, hash dibuang dan halaman kembali ke atas.
export function resetScrollOnReload() {
  const isReload = performance.getEntriesByType('navigation')[0]?.type === 'reload'
  if (!isReload) return

  history.scrollRestoration = 'manual'
  history.replaceState(null, '', location.pathname + location.search)
  window.scrollTo({ top: 0, behavior: 'instant' })
}
