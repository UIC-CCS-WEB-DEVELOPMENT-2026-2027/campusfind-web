
import { useEffect, useState } from 'react'
import Navbar from './components/Navbar'
import LoginForm from './components/Loginform'
import Dashboard from './components/Dashboard'
import UserDashboard from './components/UserDashboard'
import Footer from './components/Footer'

import {
  authenticateAccount,
  deleteReport as deleteReportFromApi,
  getConversations,
  getCurrentUser,
  getMyReports,
  getReports,
  registerAccount,
  replyToConversation,
  saveReport as saveReportToApi,
  sendContactRequest as sendContactRequestToApi,
  signOutAccount,
  updateConversationOutcome,
  updateReportListing,
} from './lib/campusFindApi'

import './App.css'

function scrollToPosition(targetY) {
  const startY = window.scrollY
  const distance = targetY - startY

  if (
    Math.abs(distance) < 2 ||
    window.matchMedia('(prefers-reduced-motion: reduce)').matches
  ) {
    window.scrollTo({ top: targetY, behavior: 'instant' })
    return
  }

  const duration = Math.min(800, Math.max(400, Math.abs(distance) * 0.35))
  const startTime = performance.now()
  let frameId

  const cancelScroll = () => {
    cancelAnimationFrame(frameId)
    window.removeEventListener('wheel', cancelScroll)
    window.removeEventListener('touchstart', cancelScroll)
    window.removeEventListener('pointerdown', cancelScroll)
    window.removeEventListener('keydown', cancelScroll)
  }

  const animate = (time) => {
    const progress = Math.min((time - startTime) / duration, 1)
    const easedProgress = 1 - (1 - progress) ** 3

    window.scrollTo({
      top: startY + distance * easedProgress,
      behavior: 'instant',
    })

    if (progress < 1) {
      frameId = requestAnimationFrame(animate)
    } else {
      cancelScroll()
    }
  }

  window.addEventListener('wheel', cancelScroll, {
    once: true,
    passive: true,
  })
  window.addEventListener('touchstart', cancelScroll, {
    once: true,
    passive: true,
  })
  window.addEventListener('pointerdown', cancelScroll, {
    once: true,
    passive: true,
  })
  window.addEventListener('keydown', cancelScroll, { once: true })

  frameId = requestAnimationFrame(animate)
}

async function loadCampusData(user) {
  const [publicReports, ownReports, conversations] = await Promise.all([
    getReports(),
    user ? getMyReports() : Promise.resolve([]),
    user ? getConversations() : Promise.resolve([]),
  ])

  const reportsById = new Map(
    publicReports.map((report) => [report.id, report])
  )

  ownReports.forEach((report) => {
    reportsById.set(report.id, report)
  })

  return {
    items: [...reportsById.values()],
    contactRequests: conversations,
  }
}

function errorMessage(error) {
  return error instanceof Error
    ? error.message
    : 'An unexpected server error occurred.'
}

function App() {
  const [currentPage, setCurrentPage] = useState(
    window.location.hash
  )

  const [items, setItems] = useState([])
  const [contactRequests, setContactRequests] = useState([])
  const [session, setSession] = useState(null)
  const [requestedReportType, setRequestedReportType] = useState(null)
  const [appError, setAppError] = useState('')
  const [isLoading, setIsLoading] = useState(true)

  // Restore the authenticated Laravel session.
  // This also handles returning from Google OAuth.
  useEffect(() => {
    let active = true

    const initialize = async () => {
      try {
        const user = await getCurrentUser()
        const data = await loadCampusData(user)

        if (!active) return

        setSession(user)
        setItems(data.items)
        setContactRequests(data.contactRequests)
        setAppError('')
      } catch (error) {
        if (active) {
          setAppError(
            `Could not load data from the backend: ${errorMessage(error)}`
          )
        }
      } finally {
        if (active) {
          setIsLoading(false)
        }
      }
    }

    initialize()

    return () => {
      active = false
    }
  }, [])

  // Keep the displayed page synchronized with URL hash changes.
  useEffect(() => {
    const syncPage = () => {
      setCurrentPage(window.location.hash)
    }

    window.addEventListener('hashchange', syncPage)

    return () => {
      window.removeEventListener('hashchange', syncPage)
    }
  }, [])

  const handleInternalNavigation = (event) => {
    if (
      event.defaultPrevented ||
      event.button !== 0 ||
      event.metaKey ||
      event.ctrlKey ||
      event.shiftKey ||
      event.altKey ||
      !(event.target instanceof Element)
    ) {
      return
    }

    const link = event.target.closest('a[href^="#"]')
    const hash = link?.getAttribute('href')

    if (!hash) return

    event.preventDefault()

    window.history.pushState(null, '', hash)
    setCurrentPage(hash)

    window.requestAnimationFrame(() => {
      window.requestAnimationFrame(() => {
        if (hash === '#dashboard' || hash === '#login') {
          scrollToPosition(0)
          return
        }

        const destination = document.getElementById(hash.slice(1))

        if (!destination) return

        const targetY =
          window.scrollY +
          destination.getBoundingClientRect().top

        scrollToPosition(
          Math.min(
            targetY,
            document.documentElement.scrollHeight - window.innerHeight
          )
        )
      })
    })
  }

  const refreshCampusData = async (user = session) => {
    try {
      const data = await loadCampusData(user)

      setItems(data.items)
      setContactRequests(data.contactRequests)
      setAppError('')

      return true
    } catch (error) {
      setAppError(
        `Could not refresh data from the backend: ${errorMessage(error)}`
      )

      return false
    }
  }

  const sendContactRequest = async (request) => {
    try {
      const savedRequest = await sendContactRequestToApi(request)

      setContactRequests((previous) => [
        savedRequest,
        ...previous.filter(
          (thread) => thread.id !== savedRequest.id
        ),
      ])

      setAppError('')
      return true
    } catch (error) {
      setAppError(
        `Could not save your contact request: ${errorMessage(error)}`
      )

      return false
    }
  }

  const replyToContactRequest = async (threadId, message) => {
    try {
      const updatedThread = await replyToConversation(
        threadId,
        message
      )

      setContactRequests((previous) =>
        previous.map((thread) =>
          thread.id === updatedThread.id
            ? updatedThread
            : thread
        )
      )

      setAppError('')
      return true
    } catch (error) {
      setAppError(
        `Could not send your message: ${errorMessage(error)}`
      )

      return false
    }
  }

  const updateContactOutcome = async (threadId, outcome) => {
    try {
      const updatedThread = await updateConversationOutcome(
        threadId,
        outcome
      )

      setContactRequests((previous) =>
        previous.map((thread) =>
          thread.id === updatedThread.id
            ? updatedThread
            : thread
        )
      )

      const linkedIds = new Set(
        [
          updatedThread.reportId,
          updatedThread.relatedReportId,
        ].filter(Boolean)
      )

      setItems((previous) =>
        previous.map((item) =>
          linkedIds.has(item.id)
            ? {
                ...item,
                isListed: outcome !== 'Delisted',
                status: outcome,
              }
            : item
        )
      )

      setAppError('')
      return true
    } catch (error) {
      setAppError(
        `Could not update the report outcome: ${errorMessage(error)}`
      )

      return false
    }
  }

  const startSession = (nextSession) => {
    setSession(nextSession)
    setAppError('')

    window.location.hash = '#dashboard'

    void refreshCampusData(nextSession)
  }

  const signIn = async (email, password) => {
    const user = await authenticateAccount(email, password)
    startSession(user)
  }

  const signUp = async (name, email, password) => {
    const user = await registerAccount(name, email, password)
    startSession(user)
  }

  const signOut = async () => {
    try {
      await signOutAccount()

      setSession(null)
      setAppError('')

      window.location.hash = '#home'

      await refreshCampusData(null)
    } catch (error) {
      setAppError(
        `Could not sign out: ${errorMessage(error)}`
      )
    }
  }

  const saveReport = async (report) => {
    if (!session) {
      setAppError(
        'Sign in before creating or editing a report.'
      )

      return false
    }

    try {
      const savedReport = await saveReportToApi(report)

      setItems((previous) => {
        const exists = previous.some(
          (item) => item.id === savedReport.id
        )

        return exists
          ? previous.map((item) =>
              item.id === savedReport.id
                ? savedReport
                : item
            )
          : [savedReport, ...previous]
      })

      setAppError('')
      return true
    } catch (error) {
      setAppError(
        `Could not save your report: ${errorMessage(error)}`
      )

      return false
    }
  }

  const deleteReport = async (reportId) => {
    try {
      await deleteReportFromApi(reportId)

      setItems((previous) =>
        previous.filter((item) => item.id !== reportId)
      )

      await refreshCampusData(session)

      return true
    } catch (error) {
      setAppError(
        `Could not delete the report: ${errorMessage(error)}`
      )

      return false
    }
  }

  const toggleReportListing = async (reportId, isListed) => {
    try {
      const updatedReport = await updateReportListing(
        reportId,
        isListed
      )

      setItems((previous) =>
        previous.map((item) =>
          item.id === updatedReport.id
            ? updatedReport
            : item
        )
      )

      setAppError('')
      return true
    } catch (error) {
      setAppError(
        `Could not update report visibility: ${errorMessage(error)}`
      )

      return false
    }
  }

  const requestReport = (type) => {
    setRequestedReportType(type)
    window.location.hash = '#login'
  }

  const loginForm = (
    <div className="login-page">
      <LoginForm
        onSignIn={signIn}
        onSignUp={signUp}
      />
    </div>
  )

  return (
    <div
      className="app-shell"
      onClick={handleInternalNavigation}
    >
      <Navbar
        session={session}
        onSignOut={signOut}
      />

      {appError && (
        <div
          className="app-storage-error"
          role="alert"
        >
          {appError}
        </div>
      )}

      <main className="app-main">
        {isLoading ? (
          <p
            className="backend-loading"
            role="status"
          >
            Loading reports from the server...
          </p>
        ) : currentPage === '#login' ? (
          <div
            className="route-transition"
            key="login"
          >
            {loginForm}
          </div>
        ) : currentPage === '#dashboard' ? (
          session ? (
            <div
              className="route-transition"
              key="dashboard"
            >
              <UserDashboard
                contactRequests={contactRequests}
                items={items}
                onDeleteReport={deleteReport}
                onReplyToContactRequest={replyToContactRequest}
                onReportRequestHandled={() =>
                  setRequestedReportType(null)
                }
                onSaveReport={saveReport}
                onToggleReportListing={toggleReportListing}
                onUpdateContactOutcome={updateContactOutcome}
                requestedReportType={requestedReportType}
                session={session}
              />
            </div>
          ) : (
            <div
              className="route-transition"
              key="dashboard-login"
            >
              {loginForm}
            </div>
          )
        ) : (
          <div
            className="route-transition"
            key="home"
          >
            <Dashboard
              contactRequests={contactRequests}
              currentUserId={session?.id}
              items={items}
              onSendContactRequest={sendContactRequest}
              onReportItem={requestReport}
              onSaveReport={saveReport}
              session={session}
            />
          </div>
        )}
      </main>

      <Footer />
    </div>
  )
}

export default App
