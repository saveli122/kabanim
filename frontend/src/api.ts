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

export async function getBoardFull(boardId: number) {
    return api.get(`/boards/${boardId}/full`).then(r => r.data)
}

export async function createColumn(boardId: number, name: string, position = 0) {
    return api.post('/columns', { boardId, name, position }).then(r => r.data)
}

export async function updateColumn(id: number, payload: number) {
    return api.patch(`/columns/${id}`, payload).then(r => r.data)
}

export async function deleteColumn(id: number) {
    return api.delete(`/columns/${id}`).then(r => r.data)
}

export async function createTask(columnId: number, title: string, description = '', position = 0) {
    return api.post('/tasks', { columnId, title, description, position }).then(r => r.data)
}

export async function updateTask(id: number, payload: number) {
    return api.patch(`/tasks/${id}`, payload).then(r => r.data)
}

export async function deleteTask(id: number) {
    return api.delete(`/tasks/${id}`).then(r => r.data)
}

export async function moveTask(id: number, columnId: number, position = 0) {
    return api.post(`/tasks/${id}/move`, { columnId, position }).then(r => r.data)
}