import { fetchJson } from '../utils/api'

const API = 'http://127.0.0.1:8000/api'

export function listBasins(showDeleted = false) {
    const qs = showDeleted ? '?show_deleted=1' : ''
    return fetchJson(`${API}/basins${qs}`)
}

export function createBasin(payload) {
    return fetchJson(`${API}/basins`, {
        method: 'POST',
        body: JSON.stringify(payload),
    })
}

export function updateBasin(id, payload) {
    return fetchJson(`${API}/basins/${id}`, {
        method: 'PUT',
        body: JSON.stringify(payload),
    })
}

export function softDeleteBasin(id) {
    return fetchJson(`${API}/basins/${id}`, { method: 'DELETE' })
}

export function restoreBasin(id) {
    return fetchJson(`${API}/basins/${id}/restore`, { method: 'POST' })
}
