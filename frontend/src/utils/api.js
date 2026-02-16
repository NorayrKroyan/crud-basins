export async function fetchJson(url, opts = {}) {
    const res = await fetch(url, {
        headers: {
            'Content-Type': 'application/json',
            ...(opts.headers || {}),
        },
        ...opts,
    })

    const text = await res.text()
    let data = null
    try { data = text ? JSON.parse(text) : null } catch { data = text }

    if (!res.ok) {
        const msg = (data && (data.message || data.error)) || `HTTP ${res.status} ${res.statusText}`
        throw new Error(msg)
    }

    return data
}
