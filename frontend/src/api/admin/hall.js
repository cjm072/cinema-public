import api from '../axios'

/**
 * Get all halls
 */
export const getHalls = () => {
  return api.get('/halls')
}

/**
 * Get all halls from a specific cinema
 */
export const getHallsByCinema = (cinemaId) => {
  return api.get(`admin/cinemas/${cinemaId}/halls`)
}


/**
 * Get single hall
 */
export const getHall = (hallId) => {
  return api.get(`/halls/${hallId}`)
}

/**
 * Create hall
 */
export const createHall = (hallData) => {
  return api.post('/halls', hallData)
}

/**
 * Update hall
 */
export const updateHall = (hallId, hallData) => {
  return api.put(`/halls/${hallId}`, hallData)
}

/**
 * Delete hall
 */
export const deleteHall = (hallId) => {
  return api.delete(`/halls/${hallId}`)
}