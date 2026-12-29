import 'animate.css'
import 'aos/dist/aos.css'
import 'remixicon/fonts/remixicon.css'
import './components/ShinyText/ShinyText.css'
import './components/ChromaGrid/ChromaGrid.css'
import AOS from 'aos'
import { initNavbar } from './site/navbar'
import { initContactForm } from './site/contact-form'
import { resetScrollOnReload } from './site/reload'
import { scrollToHashOnLoad } from './site/hash'
import { mountIslands } from './site/islands'

resetScrollOnReload()
scrollToHashOnLoad()
initNavbar()
initContactForm()
mountIslands()
AOS.init()
