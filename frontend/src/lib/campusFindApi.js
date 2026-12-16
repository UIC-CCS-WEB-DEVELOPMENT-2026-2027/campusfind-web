const API_BASE_URL = (import.meta.env.VITE_API_URL || 'http://localhost:8000').replace(/\/$/, '')

export class ApiError extends Error {
  constructor(message, status) {
    super(message)
    this.name = 'ApiError'
    this.status = status
  }
}

function getCookie(name) {
  const cookie = document.cookie
    .split('; ')
    .find((entry) => entry.startsWith(`${name}=`))

  return cookie ? decodeURIComponent(cookie.slice(name.length + 1)) : ''
}

async function ensureCsrfCookie() {
  const response = await fetch(`${API_BASE_URL}/sanctum/csrf-cookie`, {
    credentials: 'include',
    headers: { Accept: 'application/json' },
  })

  if (!response.ok) {
    throw new ApiError('Could not establish a secure connection to the server.', response.status)
  }
}

async function request(path, { method = 'GET', body } = {}) {
  const upperMethod = method.toUpperCase()
  const isMutating = !['GET', 'HEAD', 'OPTIONS'].includes(upperMethod)

  if (isMutating) await ensureCsrfCookie()

  const headers = {
    Accept: 'application/json',
    'X-Requested-With': 'XMLHttpRequest',
  }
  let requestBody = body

  if (body && !(body instanceof FormData)) {
    headers['Content-Type'] = 'application/json'
    requestBody = JSON.stringify(body)
  }

  const csrfToken = getCookie('XSRF-TOKEN')
  if (csrfToken && isMutating) headers['X-XSRF-TOKEN'] = csrfToken

  const response = await fetch(`${API_BASE_URL}${path}`, {
    method: upperMethod,
    body: requestBody,
    credentials: 'include',
    headers,
  })

  const payload = response.status === 204
    ? null
    : response.headers.get('content-type')?.includes('application/json')
      ? await response.json()
      : null

  if (!response.ok) {
    const validationMessage = payload?.errors
      ? Object.values(payload.errors).flat().find((message) => typeof message === 'string')
      : null
    throw new ApiError(
      validationMessage || payload?.message || `The server returned ${response.status}.`,
      response.status,
    )
  }

  return payload
}

function unwrapResource(payload) {
  return payload?.data ?? payload
}

function unwrapCollection(payload) {
  return payload?.data ?? payload ?? []
}

function normalizeReport(report) {
  const date = new Date(report.dateValue)
  return {
    ...report,
    date: Number.isNaN(date.getTime())
      ? ''
      : date.toLocaleString(undefined, {
          year: 'numeric',
          month: 'short',
          day: 'numeric',
          hour: 'numeric',
          minute: '2-digit',
        }),
  }
}

export async function getCurrentUser() {
  try {
    return (await request('/api/user')).user
  } catch (error) {
    if (error instanceof ApiError && error.status === 401) return null
    throw error
  }
}

export async function registerAccount(name, email, password) {
  const payload = await request('/api/register', {
    method: 'POST',
    body: { name, email, password, password_confirmation: password },
  })

  return payload.user
}

export async function authenticateAccount(email, password) {
  const payload = await request('/api/login', {
    method: 'POST',
    body: { email, password },
  })

  return payload.user
}

export async function signOutAccount() {
  await request('/api/logout', { method: 'POST' })
}

export async function getReports() {
  return unwrapCollection(await request('/api/reports')).map(normalizeReport)
}

export async function getMyReports() {
  return unwrapCollection(await request('/api/my/reports')).map(normalizeReport)
}

export async function getConversations() {
  return unwrapCollection(await request('/api/conversations'))
}

export async function saveReport(report) {
  const body = new FormData()
  const occurredAt = new Date(report.dateValue)

  body.append('type', report.type)
  body.append('name', report.name)
  body.append('category', report.category)
  body.append('location', report.location)
  body.append('occurred_at', occurredAt.toISOString())
  body.append('description', report.description)
  if (report.photoFile instanceof File) body.append('photo', report.photoFile)
  if (report.removePhoto) body.append('remove_photo', '1')

  const path = report.id ? `/api/reports/${encodeURIComponent(report.id)}` : '/api/reports'
  if (report.id) body.append('_method', 'PUT')

  const payload = await request(path, { method: 'POST', body })
  return normalizeReport(unwrapResource(payload))
}

export async function deleteReport(reportId) {
  await request(`/api/reports/${encodeURIComponent(reportId)}`, { method: 'DELETE' })
}

export async function updateReportListing(reportId, isListed) {
  const payload = await request(`/api/reports/${encodeURIComponent(reportId)}/listing`, {
    method: 'PATCH',
    body: { is_listed: isListed },
  })
  return normalizeReport(unwrapResource(payload))
}

export async function sendContactRequest({ item, message, relatedReportId }) {
  const payload = await request(`/api/reports/${encodeURIComponent(item.id)}/contact-requests`, {
    method: 'POST',
    body: { message, related_report_id: relatedReportId || null },
  })
  return unwrapResource(payload)
}

export async function replyToConversation(threadId, message) {
  const payload = await request(`/api/conversations/${encodeURIComponent(threadId)}/messages`, {
    method: 'POST',
    body: { message },
  })
  return unwrapResource(payload)
}

export async function updateConversationOutcome(threadId, status) {
  const payload = await request(`/api/conversations/${encodeURIComponent(threadId)}/status`, {
    method: 'PATCH',
    body: { status },
  })
  return unwrapResource(payload)
}
