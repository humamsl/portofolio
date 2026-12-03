// Kirim formulir tanpa memuat ulang halaman. Tanpa JavaScript, formulir tetap bekerja normal.
export function initContactForm() {
  const form = document.querySelector('[data-contact-form]')
  if (!form) return

  const status = form.querySelector('[data-form-status]')
  const button = form.querySelector('button[type="submit"]')

  const show = (text, ok) => {
    status.textContent = text
    status.className = `text-sm text-center ${ok ? 'text-green-400' : 'text-red-400'}`
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault()
    button.disabled = true

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json' },
        body: new FormData(form),
      })
      const data = await response.json().catch(() => ({}))

      if (response.ok) {
        form.reset()
        show(data.message, true)
      } else if (response.status === 422) {
        show(Object.values(data.errors ?? {}).flat().join(' ') || data.message, false)
      } else if (response.status === 429) {
        show('Too many messages. Please try again in a few minutes.', false)
      } else if (response.status === 419) {
        show('Your session has expired. Please reload the page and try again.', false)
      } else {
        show('Something went wrong. Please try again.', false)
      }
    } catch {
      show('Unable to send your message. Please check your connection.', false)
    } finally {
      button.disabled = false
    }
  })
}
