import { useMemo, useState } from 'react'
import ChromaGrid from './ChromaGrid/ChromaGrid'
import ProjectModal from './ProjectModal/ProjectModal'

const pill = 'font-semibold px-6 py-2 rounded-full border transition-colors cursor-pointer'

export default function ProjectShowcase({ items, categories = [] }) {
  const [filter, setFilter] = useState('all')
  const [selected, setSelected] = useState(null)

  const visible = useMemo(
    () => (filter === 'all' ? items : items.filter((p) => p.category === filter)),
    [items, filter],
  )

  return (
    <>
      {categories.length > 1 && (
        <div className="flex flex-wrap justify-center gap-3 mb-8" role="group" aria-label="Filter projects by category">
          {[{ slug: 'all', name: 'All' }, ...categories].map((c) => (
            <button
              key={c.slug}
              type="button"
              aria-pressed={filter === c.slug}
              onClick={() => setFilter(c.slug)}
              className={`${pill} ${
                filter === c.slug
                  ? 'bg-violet-600 border-transparent text-white'
                  : 'bg-[#1a1a1a] border-gray-700 hover:bg-[#222] text-zinc-400'
              }`}
            >
              {c.name}
            </button>
          ))}
        </div>
      )}

      <ChromaGrid items={visible} onItemClick={setSelected} radius={500} damping={0.45} fadeOut={0.6} ease="power3.out" />

      <ProjectModal isOpen={!!selected} onClose={() => setSelected(null)} project={selected} />
    </>
  )
}
