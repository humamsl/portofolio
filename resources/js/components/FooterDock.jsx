import Dock from './Dock/Dock'
import { VscHome, VscArchive, VscAccount } from 'react-icons/vsc'

const icons = { home: VscHome, about: VscAccount, project: VscArchive }

// Item dock diambil dari Footer.jsx lama. `homeUrl` dipakai saat section tidak ada di halaman ini.
export default function FooterDock({ homeUrl, items }) {
  const go = (id) => {
    const target = document.getElementById(id)
    if (target) target.scrollIntoView({ behavior: 'smooth' })
    else window.location.assign(`${homeUrl}#${id}`)
  }

  const dockItems = items.map(({ id, label }) => {
    const Icon = icons[id]
    return { icon: <Icon size={18} />, label, onClick: () => go(id) }
  })

  return <Dock items={dockItems} panelHeight={30} baseItemSize={60} magnification={100} />
}
