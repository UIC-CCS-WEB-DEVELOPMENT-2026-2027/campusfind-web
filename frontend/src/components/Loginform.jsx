import { useEffect, useState } from 'react'
import './Loginform.css'

const API_BASE_URL = (
  import.meta.env.VITE_API_URL || 'http://localhost:8000'
).replace(/\/$/, '')

function LoginForm({ onSignIn, onSignUp }) {
  const [isSignUp, setIsSignUp] = useState(false)
  const [name, setName] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')
  const [submitting, setSubmitting] = useState(false)

  const rejected =
    new URLSearchParams(window.location.search).get('error') === 'not_uic'

  // Remove the error parameter after detecting it.
  useEffect(() => {
    if (rejected) {
      window.history.replaceState({}, '', window.location.pathname)
    }
  }, [rejected])

  const submit = async (event) => {
    event.preventDefault()
    setError('')
    setSubmitting(true)

    try {
      if (isSignUp) {
        await onSignUp(name.trim(), email.trim(), password)
      } else {
        await onSignIn(email.trim(), password)
      }
    } catch (submitError) {
      setError(
        submitError instanceof Error
          ? submitError.message
          : 'Unable to continue. Please try again.'
      )
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <section className="login-card" aria-labelledby="login-title">
      <span className="eyebrow">CAMPUS LOST &amp; FOUND</span>

      <h1 id="login-title">
        {isSignUp ? 'Create your account' : 'Welcome back'}
      </h1>

      <p className="login-intro">
        {isSignUp
          ? 'Create a local account or use your UIC Google account.'
          : 'Sign in to manage your campus reports.'}
      </p>

      <div className="auth-notice" role="note">
        Your account is stored securely on the CampusFind server.
        Use a unique password and do not share it.
      </div>

      {(rejected || error) && (
        <div className="login-message" role="alert">
          {rejected
            ? 'Only eligible @uic.edu.ph accounts are allowed.'
            : error}
        </div>
      )}

      <form className="login-fields" onSubmit={submit}>
        {isSignUp && (
          <label>
            Full name
            <input
              type="text"
              value={name}
              onChange={(event) => setName(event.target.value)}
              placeholder="Enter your full name"
              autoComplete="name"
              required
            />
          </label>
        )}

        <label>
          UIC email
          <input
            type="email"
            value={email}
            onChange={(event) => setEmail(event.target.value)}
            placeholder="Enter your UIC email"
            autoComplete="email"
            required
          />
        </label>

        <label>
          Password
          <input
            type="password"
            value={password}
            onChange={(event) => setPassword(event.target.value)}
            placeholder="Enter your password"
            autoComplete={isSignUp ? 'new-password' : 'current-password'}
            required
            minLength={8}
          />
        </label>

        <button
          type="submit"
          className="login-submit"
          disabled={submitting}
        >
          {submitting
            ? 'Please wait...'
            : isSignUp
              ? 'Create account'
              : 'Sign in'}
        </button>
      </form>

      <a
        className="login-submit google-login"
        href={`${API_BASE_URL}/auth/google`}
      >
        {isSignUp ? 'Create account with Google' : 'Sign in with Google'}
      </a>

      <p className="auth-switch">
        {isSignUp
          ? 'Already have an account?'
          : 'New to CampusFind?'}

        <button
          type="button"
          onClick={() => {
            setIsSignUp((current) => !current)
            setError('')
          }}
        >
          {isSignUp ? 'Sign in' : 'Create account'}
        </button>
      </p>
    </section>
  )
}

export default LoginForm
