import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
// Metropolis, self hosted from the Fontsource package (SIL Open Font
// Licence). No external font CDN at run time. See DESIGN.md.
import '@fontsource/metropolis/400.css'
import '@fontsource/metropolis/600.css'
import '@fontsource/metropolis/800.css'
import './index.css'
import App from './App.tsx'

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <App />
  </StrictMode>,
)
