import api from '../axios'

/**
 * Get all cinemas
 */
export const getCinemas = () => {
  return api.get('/admin/cinemas')
}

/**
 * Get single cinema
 */
export const getCinema = (cinemaId) => {
  return api.get(`/admin/cinemas/${cinemaId}`)
}

/**
 * Create cinema
 */
export const createCinema = (cinemaData) => {
  return api.post('/admin/cinemas', cinemaData)
}

/**
 * Update cinema
 */
export const updateCinema = (cinemaId, cinemaData) => {
  return api.put(`/admin/cinemas/${cinemaId}`, cinemaData)
}

/**
 * Delete cinema
 */
export const deleteCinema = (cinemaId) => {
  return api.delete(`/admin/cinemas/${cinemaId}`)
}

/**
 * Get dashboard statistics for a cinema
 */
export const getDashboardStats = (cinemaId) => {
  return api.get(`/admin/cinemas/${cinemaId}/dashboard`)
}