const $ = (selector, root = document) => root.querySelector(selector)
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)]
const csrf = () => $('meta[name="csrf-token"]')?.content ?? ''

// Membuat elemen tanpa innerHTML agar nama berkas tidak pernah ditafsirkan sebagai HTML.
function el(tag, props = {}, ...children) {
  const node = document.createElement(tag)
  for (const [key, value] of Object.entries(props)) {
    if (key === 'class') node.className = value
    else if (key.startsWith('data-') || key.startsWith('aria-')) node.setAttribute(key, value)
    else node[key] = value
  }
  node.append(...children)
  return node
}

/* ---------- Sidebar, alert, modal ---------- */
const sidebar = $('[data-sidebar]')
$$('[data-sidebar-open]').forEach((b) => b.addEventListener('click', () => sidebar.classList.add('is-open')))
$$('[data-sidebar-close]').forEach((b) => b.addEventListener('click', () => sidebar.classList.remove('is-open')))
$$('[data-dismiss]').forEach((b) => b.addEventListener('click', () => b.parentElement.remove()))
$$('dialog').forEach((dialog) => {
  $$('[data-modal-close]', dialog).forEach((b) => b.addEventListener('click', () => dialog.close()))
  dialog.addEventListener('click', (e) => e.target === dialog && dialog.close())
})

const confirmModal = $('[data-confirm-modal]')
$$('[data-delete]').forEach((button) =>
  button.addEventListener('click', () => {
    $('form', confirmModal).action = button.dataset.delete
    $('[data-confirm-name]', confirmModal).textContent = button.dataset.name
    confirmModal.showModal()
  }),
)

/* ---------- Toggle pada tabel ---------- */
$$('[data-toggle]').forEach((input) =>
  input.addEventListener('change', async () => {
    input.disabled = true
    try {
      const response = await fetch(input.dataset.toggle, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
        body: JSON.stringify({ field: input.dataset.field }),
      })
      if (!response.ok) throw new Error(response.status)
      input.checked = (await response.json()).value
    } catch {
      input.checked = !input.checked
      alert('Gagal menyimpan perubahan. Muat ulang halaman lalu coba lagi.')
    } finally {
      input.disabled = false
    }
  }),
)

/* ---------- Field warna & ikon ---------- */
$$('[data-color-for]').forEach((picker) => {
  const text = document.getElementById(picker.dataset.colorFor)
  picker.addEventListener('input', () => (text.value = picker.value.toUpperCase()))
  text.addEventListener('input', () => /^#[0-9a-f]{6}$/i.test(text.value) && (picker.value = text.value))
})
$$('[data-icon-input]').forEach((input) =>
  input.addEventListener('input', () => {
    $(`[data-icon-preview="${input.id}"]`).className = /^ri-[a-z0-9-]+$/.test(input.value) ? input.value : ''
  }),
)

/* ---------- Pratinjau berkas ---------- */
const formatSize = (bytes) => (bytes > 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.ceil(bytes / 1024)} KB`)

function filePreview(file, altName) {
  const visual = file.type.startsWith('image/')
    ? el('img', { src: URL.createObjectURL(file), alt: '' })
    : el('span', { class: 'file' }, el('i', { class: 'ri-file-pdf-2-line' }))
  const info = el(
    'div',
    { class: 'min-w-0 flex-1' },
    el('p', { class: 'truncate text-xs font-medium', textContent: file.name }),
    el('p', { class: 'text-xs text-slate-500 mb-1', textContent: formatSize(file.size) }),
    el('input', { type: 'text', class: 'input', name: altName, placeholder: 'Alt text', maxLength: 255, 'aria-label': `Alt text ${file.name}` }),
  )
  return el('div', { class: 'upload-item' }, visual, info)
}

/* ---------- Halaman media ---------- */
const uploadForm = $('[data-upload-form]')
if (uploadForm) {
  const input = $('[data-upload-input]', uploadForm)
  const zone = $('[data-dropzone]', uploadForm)
  const preview = $('[data-upload-preview]', uploadForm)
  const actions = $('[data-upload-actions]', uploadForm)

  const render = () => {
    const files = [...input.files]
    preview.replaceChildren(...files.map((f, i) => filePreview(f, `alts[${i}]`)))
    preview.hidden = actions.hidden = files.length === 0
  }

  input.addEventListener('change', render)
  $('[data-upload-reset]', uploadForm).addEventListener('click', () => {
    input.value = ''
    render()
  })
  for (const type of ['dragover', 'dragleave', 'drop']) {
    zone.addEventListener(type, (e) => {
      e.preventDefault()
      zone.classList.toggle('is-over', type === 'dragover')
      if (type === 'drop') {
        input.files = e.dataTransfer.files
        render()
      }
    })
  }
}

const replaceInput = $('[data-replace-input]')
replaceInput?.addEventListener('change', () => {
  const preview = $('[data-replace-preview]')
  const file = replaceInput.files[0]
  preview.hidden = !file?.type.startsWith('image/')
  if (!preview.hidden) preview.src = URL.createObjectURL(file)
})

/* ---------- Pemilih media ---------- */
const mediaModal = $('[data-media-modal]')
const picker = { onPick: null, multiple: false, type: 'image', page: 1, selected: new Map(), request: 0 }

if (mediaModal) {
  const grid = $('[data-media-grid]', mediaModal)
  const search = $('[data-media-search]', mediaModal)
  const more = $('[data-media-more]', mediaModal)
  const apply = $('[data-media-apply]', mediaModal)
  const upload = $('[data-media-upload]', mediaModal)
  const preview = $('[data-media-preview]', mediaModal)
  const errorBox = $('[data-media-error]', mediaModal)

  const showError = (text) => {
    errorBox.textContent = text
    errorBox.hidden = !text
  }

  const choose = (item, card) => {
    if (!picker.multiple) {
      picker.onPick([item])
      mediaModal.close()
      return
    }
    const added = !picker.selected.has(item.id)
    if (added) picker.selected.set(item.id, item)
    else picker.selected.delete(item.id)
    card.classList.toggle('is-selected', added)
    apply.hidden = picker.selected.size === 0
  }

  const card = (item) => {
    const thumb = el('span', { class: 'media-thumb' }, item.is_image ? el('img', { src: item.thumb, alt: item.alt ?? '', loading: 'lazy' }) : el('i', { class: 'ri-file-pdf-2-line' }))
    const button = el('button', { type: 'button', class: 'media-card' }, thumb, el('span', { class: 'media-caption', textContent: item.name }), el('span', { class: 'text-xs text-slate-500', textContent: item.size }))
    button.classList.toggle('is-selected', picker.selected.has(item.id))
    button.addEventListener('click', () => choose(item, button))
    return button
  }

  const load = async (reset) => {
    if (reset) picker.page = 1
    const request = ++picker.request
    const params = new URLSearchParams({ page: picker.page, q: search.value })
    if (picker.type === 'image') params.set('type', 'image')

    try {
      const response = await fetch(`${mediaModal.dataset.index}?${params}`, { headers: { Accept: 'application/json' } })
      if (!response.ok) throw new Error(response.status)
      const data = await response.json()
      if (request !== picker.request) return
      const cards = data.items.map(card)
      if (reset) grid.replaceChildren(...cards)
      else grid.append(...cards)
      if (reset && !cards.length) grid.replaceChildren(el('p', { class: 'col-span-full py-8 text-center text-slate-500', textContent: 'Tidak ada media.' }))
      more.hidden = !data.next
      picker.page = data.next ?? picker.page
    } catch {
      showError('Daftar media gagal dimuat.')
    }
  }

  let timer
  search.addEventListener('input', () => {
    clearTimeout(timer)
    timer = setTimeout(() => load(true), 300)
  })
  more.addEventListener('click', () => load(false))
  apply.addEventListener('click', () => {
    picker.onPick([...picker.selected.values()])
    mediaModal.close()
  })

  const resetUpload = () => {
    upload.value = ''
    preview.replaceChildren()
    preview.hidden = true
  }

  upload.addEventListener('change', () => {
    const files = [...upload.files]
    showError('')
    if (!files.length) return resetUpload()

    const send = el('button', { type: 'button', class: 'btn btn-primary btn-sm', textContent: `Unggah ${files.length} berkas` })
    const cancel = el('button', { type: 'button', class: 'btn btn-ghost btn-sm', textContent: 'Batal' })
    preview.replaceChildren(...files.map((f, i) => filePreview(f, `alts[${i}]`)), el('div', { class: 'col-span-full flex gap-2' }, send, cancel))
    preview.hidden = false
    cancel.addEventListener('click', resetUpload)

    send.addEventListener('click', async () => {
      send.disabled = true
      const body = new FormData()
      files.forEach((f, i) => {
        body.append(`files[${i}]`, f)
        body.append(`alts[${i}]`, $(`[name="alts[${i}]"]`, preview).value)
      })
      try {
        const response = await fetch(mediaModal.dataset.store, { method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': csrf() }, body })
        const data = await response.json().catch(() => ({}))
        if (!response.ok) throw new Error(Object.values(data.errors ?? {}).flat().join(' ') || 'Unggahan gagal.')
        resetUpload()
        search.value = ''
        const usable = data.items.filter((i) => picker.type !== 'image' || i.is_image)
        if (!picker.multiple && usable.length === 1) {
          picker.onPick(usable)
          mediaModal.close()
        } else {
          if (picker.multiple) usable.forEach((i) => picker.selected.set(i.id, i))
          apply.hidden = picker.selected.size === 0
          await load(true)
        }
      } catch (error) {
        showError(error.message)
        send.disabled = false
      }
    })
  })

  picker.open = ({ multiple = false, type = 'image', onPick }) => {
    Object.assign(picker, { multiple, type, onPick })
    picker.selected.clear()
    apply.hidden = true
    search.value = ''
    showError('')
    resetUpload()
    grid.replaceChildren()
    mediaModal.showModal()
    load(true)
  }
}

$$('[data-media-field]').forEach((field) => {
  const value = $('[data-media-value]', field)
  const thumb = $('[data-media-thumb]', field)
  const name = $('[data-media-name]', field)
  const clear = $('[data-media-clear]', field)

  $('[data-media-pick]', field).addEventListener('click', () =>
    picker.open({
      type: field.dataset.type,
      onPick: ([item]) => {
        value.value = item.id
        name.textContent = item.name
        thumb.replaceChildren(item.is_image ? el('img', { src: item.thumb, alt: '' }) : el('i', { class: 'ri-file-pdf-2-line' }))
        clear.hidden = false
      },
    }),
  )
  clear.addEventListener('click', () => {
    value.value = ''
    name.textContent = 'Belum ada berkas dipilih'
    thumb.replaceChildren(el('i', { class: 'ri-image-add-line' }))
    clear.hidden = true
  })
})

/* ---------- Galeri project ---------- */
$$('[data-gallery]').forEach((gallery) => {
  const list = $('[data-gallery-list]', gallery)
  const base = gallery.dataset.name

  const reindex = () =>
    $$('[data-gallery-item]', list).forEach((item, i) => {
      $('input[type="hidden"]', item).name = `${base}[${i}][media_id]`
      $('input[type="text"]', item).name = `${base}[${i}][caption]`
    })

  const iconButton = (attr, label, icon, extra = '') => el('button', { type: 'button', class: `icon-btn ${extra}`, [attr]: '', 'aria-label': label }, el('i', { class: icon }))

  const add = (media) => {
    if ($$('[data-gallery-item]', list).some((i) => i.dataset.id === String(media.id))) return
    list.append(
      el(
        'div',
        { class: 'gallery-item', 'data-gallery-item': '', 'data-id': media.id },
        el('img', { src: media.thumb, alt: '' }),
        el('input', { type: 'hidden', value: media.id }),
        el('input', { type: 'text', class: 'input', placeholder: 'Keterangan', maxLength: 255, 'aria-label': 'Keterangan gambar' }),
        el(
          'div',
          { class: 'flex gap-1' },
          iconButton('data-gallery-up', 'Geser ke depan', 'ri-arrow-left-line'),
          iconButton('data-gallery-down', 'Geser ke belakang', 'ri-arrow-right-line'),
          iconButton('data-gallery-remove', 'Lepaskan gambar', 'ri-close-line', 'ml-auto text-red-600'),
        ),
      ),
    )
  }

  $('[data-gallery-add]', gallery).addEventListener('click', () =>
    picker.open({
      multiple: true,
      onPick: (items) => {
        items.forEach(add)
        reindex()
      },
    }),
  )

  list.addEventListener('click', (event) => {
    const button = event.target.closest('button')
    const item = button?.closest('[data-gallery-item]')
    if (!item) return
    if ('galleryUp' in button.dataset) item.previousElementSibling?.before(item)
    else if ('galleryDown' in button.dataset) item.nextElementSibling?.after(item)
    else if ('galleryRemove' in button.dataset) item.remove()
    reindex()
  })
})
