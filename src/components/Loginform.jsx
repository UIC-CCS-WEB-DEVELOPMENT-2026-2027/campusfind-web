import { useState } from 'react'
import './Loginform.css'

function LoginForm({ onSignIn, onSignUp }) {
  const [isSignUp, setIsSignUp] = useState(false)
  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')
  const [submitting, setSubmitting] = useState(false)
  const rejected = window.location.search.includes('error=not_uic')

  const submit = async (event) => {
    event.preventDefault()
    setError('')
    setSubmitting(true)

    try {
      if (isSignUp) {
        await onSignUp(name, email, password)
      } else {
        await onSignIn(email, password)
      }
    } catch (submitError) {
      setError(submitError instanceof Error ? submitError.message : 'Unable to continue.')
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <section className="login-card" aria-labelledby="login-title">
      <span className="eyebrow">CAMPUS LOST &amp; FOUND</span>
      <h1 id="login-title">{isSignUp ? 'Create your account' : 'Welcome back'}</h1>
      <p className="login-intro">
        {isSignUp
          ? 'Create a local account or use your UIC Google account.'
          : 'Sign in to manage your campus reports.'}
      </p>
      {(rejected || error) && (
        <div className="login-message" role="alert">
          {rejected ? 'Only @uic.edu.ph accounts are allowed.' : error}
        </div>
      )}
      <form className="login-fields" onSubmit={submit}>
        {isSignUp && (
          <label>
            Full name
            <input
              name="name"
              value={name}
              onChange={(event) => setName(event.target.value)}
              autoComplete="name"
              required
            />
          </label>
        )}
        <label>
          UIC email
          <input
            type="email"
            name="email"
            value={email}
            onChange={(event) => setEmail(event.target.value)}
            autoComplete="email"
            required
          />
        </label>
        <label>
          Password
          <input
            type="password"
            name="password"
            value={password}
            onChange={(event) => setPassword(event.target.value)}
            autoComplete={isSignUp ? 'new-password' : 'current-password'}
            minLength={isSignUp ? 8 : undefined}
            required
          />
        </label>
        <button className="login-submit" type="submit" disabled={submitting}>
          {submitting ? 'Please wait...' : (isSignUp ? 'Create account' : 'Sign in')}
        </button>
      </form>
      <a
        className="login-submit google-login"
        href="http://localhost:8000/auth/google"
        style={{ display: 'flex', alignItems: 'center', justifyContent: 'center', textDecoration: 'none' }}>
        {isSignUp ? 'Create account with Google' : 'Sign in with Google'}
      </a>
      <p className="auth-switch">
        {isSignUp ? 'Already have an account?' : 'New to CampusFind?'}
        <button type="button" onClick={() => {
          setIsSignUp(!isSignUp)
          setError('')
        }}>
          {isSignUp ? 'Sign in' : 'Create account'}
        </button>
      </p>
    </section>
  )
}

export default LoginForm
