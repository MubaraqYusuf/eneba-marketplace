import { useEffect, useState } from 'react'
import './App.css'

const API_BASE = import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000/api'

function App() {
  const [health, setHealth] = useState<string>('checking')

  useEffect(() => {
    fetch(`${API_BASE}/health`)
      .then((r) => r.json())
      .then((d) => setHealth(d.status === 'ok' ? 'API is up' : 'API degraded'))
      .catch(() => setHealth('API not reachable yet'))
  }, [])

  return (
    <div className="page">
      <header className="topbar">
        <div className="logo">eneba<span> clone</span></div>
        <input className="search" placeholder="Search games, DLC, gift cards" disabled />
        <div className="api-status">{health}</div>
      </header>
      <main>
        <section className="hero">
          <h1>Top deals, instant delivery</h1>
          <p>Milestone 1 build. Scaffold, database and seed data are done. Store, homepage blocks, search, product pages, auth and checkout land in the next milestones.</p>
        </section>
        <section className="cards">
          <div className="card"><div className="cover c1">ER</div><h3>Elden Ring</h3><p className="price">from EUR 41.20</p></div>
          <div className="card"><div className="cover c2">BG</div><h3>Baldur's Gate 3</h3><p className="price">from EUR 44.10</p></div>
          <div className="card"><div className="cover c3">TW</div><h3>The Witcher 3: Wild Hunt</h3><p className="price">from EUR 27.50</p></div>
          <div className="card"><div className="cover c4">MC</div><h3>Minecraft</h3><p className="price">from EUR 19.99</p></div>
        </section>
        <p className="note">Demo cards only for now. Real cards come from the backend API in Milestone 2 and 3, nothing will stay hardcoded.</p>
      </main>
    </div>
  )
}
export default App
