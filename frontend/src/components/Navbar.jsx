
import { useEffect, useRef, useState } from 'react'
import './Navbar.css'

export default function Navbar({ session, onSignOut }) {
  const [menuOpen, setMenuOpen] = useState(false)
  const headerRef = useRef(null)

  const confirmSignOut = () => {
    if (
      window.confirm(
        'Are you sure you want to sign out? Your reports and conversations will remain saved in this browser.'
      )
    ) {
      setMenuOpen(false)
      onSignOut()
    }
  }

  const closeMenu = () => setMenuOpen(false)

  useEffect(() => {
    if (!menuOpen) return

    const handleClickOutside = (event) => {
      if (
        headerRef.current &&
        !headerRef.current.contains(event.target)
      ) {
        setMenuOpen(false)
      }
    }

    const handleEscape = (event) => {
      if (event.key === 'Escape') {
        setMenuOpen(false)
      }
    }

    document.addEventListener('pointerdown', handleClickOutside)
    document.addEventListener('keydown', handleEscape)

    return () => {
      document.removeEventListener('pointerdown', handleClickOutside)
      document.removeEventListener('keydown', handleEscape)
    }
  }, [menuOpen])

  return (
    <header className="site-header" ref={headerRef}>
      <a
        className="brand"
        href="#home"
        aria-label="CampusFind home"
        onClick={closeMenu}
      >
        <span className="brand-mark" aria-hidden="true">⌕</span>
        <span>
          Campus<span>Find</span>
        </span>
      </a>

      <nav className="primary-nav" aria-label="Main navigation">
        <a href="#home" onClick={closeMenu}>Home</a>
        <a href="#items" onClick={closeMenu}>Browse items</a>
        <a href="#dashboard" onClick={closeMenu}>My dashboard</a>
        <a href="#how-it-works" onClick={closeMenu}>How it works</a>
      </nav>

      <div className="account-actions desktop-account">
        {session ? (
          <>
            <a className="account-name" href="#dashboard">
              {session.name}
            </a>
            <button
              className="sign-in-link sign-out-button"
              onClick={confirmSignOut}
              type="button"
            >
              Sign out
            </button>
          </>
        ) : (
          <a className="sign-in-link" href="#login">
            Sign in
          </a>
        )}
      </div>

      <button
        className={`hamburger-button ${menuOpen ? 'is-open' : ''}`}
        type="button"
        aria-label={menuOpen ? 'Close navigation menu' : 'Open navigation menu'}
        aria-expanded={menuOpen}
        aria-controls="mobile-navigation"
        onClick={() => setMenuOpen((previous) => !previous)}
      >
        <span />
        <span />
        <span />
      </button>

      <div
        id="mobile-navigation"
        className={`mobile-menu ${menuOpen ? 'is-open' : ''}`}
        aria-hidden={!menuOpen}
        inert={!menuOpen}
      >
        <nav className="mobile-nav-links" aria-label="Mobile navigation">
          <a href="#home" onClick={closeMenu}>Home</a>
          <a href="#items" onClick={closeMenu}>Browse items</a>
          <a href="#dashboard" onClick={closeMenu}>My dashboard</a>
          <a href="#how-it-works" onClick={closeMenu}>How it works</a>
        </nav>

        <div className="mobile-account">
          {session ? (
            <>
              <a
                className="account-name"
                href="#dashboard"
                onClick={closeMenu}
              >
                {session.name}
              </a>
              <button
                className="sign-in-link sign-out-button"
                onClick={confirmSignOut}
                type="button"
              >
                Sign out
              </button>
            </>
          ) : (
            <a
              className="sign-in-link"
              href="#login"
              onClick={closeMenu}
            >
              Sign in
            </a>
          )}
        </div>
      </div>
    </header>
  )
}
