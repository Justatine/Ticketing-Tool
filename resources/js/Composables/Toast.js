// ============================================
// FILE: Composables/Toast.js
// ============================================
import { reactive } from 'vue'

// Global toast state
const toastState = reactive({
  toasts: []
})

let toastId = 0

export function useToast() {
  const addToast = (toast) => {
    const id = ++toastId
    const newToast = {
      id,
      ...toast,
      timestamp: Date.now()
    }

    toastState.toasts.push(newToast)

    // Auto-remove after duration
    if (toast.duration !== 0) {
      setTimeout(() => {
        removeToast(id)
      }, toast.duration || 5000)
    }

    return id
  }

  const removeToast = (id) => {
    const index = toastState.toasts.findIndex(t => t.id === id)
    if (index > -1) {
      toastState.toasts.splice(index, 1)
    }
  }

  const success = (title, message = '', options = {}) => {
    return addToast({ title, message, type: 'success', ...options })
  }

  const error = (title, message = '', options = {}) => {
    return addToast({ title, message, type: 'error', ...options })
  }

  const warning = (title, message = '', options = {}) => {
    return addToast({ title, message, type: 'warning', ...options })
  }

  const info = (title, message = '', options = {}) => {
    return addToast({ title, message, type: 'info', ...options })
  }

  const clear = () => {
    toastState.toasts = []
  }

  return {
    success,
    error,
    warning,
    info,
    clear,
    removeToast,
    toasts: toastState.toasts
  }
}
