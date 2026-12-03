import { Component, Suspense, lazy } from 'react'
import { createRoot } from 'react-dom/client'
import AOS from 'aos'
import BlurText from '../components/BlurText/BlurText'
import ProfileCard from '../components/ProfileCard/ProfileCard'
import FooterDock from '../components/FooterDock'
import ProjectShowcase from '../components/ProjectShowcase'

// Komponen berat (WebGL/physics/Firebase) dimuat terpisah.
const lazyIslands = {
  Aurora: lazy(() => import('../components/Aurora/Aurora')),
  Lanyard: lazy(() => import('../components/Lanyard/Lanyard')),
  PreLoader: lazy(() => import('../components/PreLoader')),
  ChatRoom: lazy(() => import('../components/ChatRoom')),
}

function ContactProfileCard({ contactTarget, ...props }) {
  return (
    <ProfileCard
      {...props}
      onContactClick={() => document.getElementById(contactTarget)?.scrollIntoView({ behavior: 'smooth' })}
    />
  )
}

const islands = { ...lazyIslands, BlurText, ProfileCard: ContactProfileCard, FooterDock, ProjectShowcase }
const needsWebGL = new Set(['Aurora', 'Lanyard'])
const whenVisible = new Set(['Lanyard', 'ChatRoom'])

// Kegagalan satu komponen (mis. WebGL tidak tersedia) tidak boleh merusak halaman.
class IslandBoundary extends Component {
  state = { failed: false }

  static getDerivedStateFromError() {
    return { failed: true }
  }

  componentDidCatch(error) {
    console.error('Island gagal dimuat:', error)
  }

  render() {
    return this.state.failed ? null : this.props.children
  }
}

function mount(el) {
  const Island = islands[el.dataset.island]
  if (!Island) return

  const props = JSON.parse(el.dataset.props || '{}')

  createRoot(el).render(
    <IslandBoundary>
      <Suspense fallback={el.dataset.island === "Lanyard" ? <div style={{ width: "200vh", height: "70vh" }} /> : null}>
        <Island {...props} />
      </Suspense>
    </IslandBoundary>,
  )
}

export function mountIslands() {
  const hasWebGL = typeof WebGLRenderingContext !== 'undefined'

  document.querySelectorAll('[data-island]').forEach((el) => {
    const name = el.dataset.island
    if (needsWebGL.has(name) && !hasWebGL) return

    if (!whenVisible.has(name) || typeof IntersectionObserver === 'undefined') {
      mount(el)
      return
    }

    // `display: contents` tidak punya kotak, jadi amati induknya.
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (!entry.isIntersecting) return
        observer.disconnect()
        mount(el)
      },
      { rootMargin: '800px 0px' },
    )
    observer.observe(el.parentElement)
  })

  window.addEventListener('load', () => AOS.refresh())
}
