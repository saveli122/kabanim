import axios from 'axios'

export const api = axios.create({
    baseURL: import.meta.env.VITE_API_URL,
    withCredentials: true,
    withXSRFToken: true,
    headers: { Accept: 'application/json' },
})

export const auth = axios.create({
    baseURL: import.meta.env.VITE_URL,
    withCredentials: true,
    withXSRFToken: true,
    headers: { Accept: 'application/json' },
})

export async function login(email: string, password: string) {
    await auth.get('/sanctum/csrf-cookie')
    await auth.post('/login', { email, password })
}

export async function getBoardFull(board_id: number) {
    return api.get(`/boards/${board_id}/full`).then(r => r.data)
}

export async function createColumn(board_id: number, name: string, position = 0) {
    return api.post('/columns', { board_id, name, position }).then(r => r.data)
}

export async function updateColumn(id: number, payload: number) {
    return api.patch(`/columns/${id}`, payload).then(r => r.data)
}

export async function deleteColumn(id: number) {
    return api.delete(`/columns/${id}`).then(r => r.data)
}

export async function createTask(column_id: number, title: string, description = '', position = 0) {
    return api.post('/tasks', { column_id, title, description, position }).then(r => r.data)
}

export async function updateTask(id: number, payload: number) {
    return api.patch(`/tasks/${id}`, payload).then(r => r.data)
}

export async function deleteTask(id: number) {
    return api.delete(`/tasks/${id}`).then(r => r.data)
}

export async function moveTask(id: number, column_id: number, position = 0) {
    return api.post(`/tasks/${id}/move`, { column_id, position }).then(r => r.data)
}