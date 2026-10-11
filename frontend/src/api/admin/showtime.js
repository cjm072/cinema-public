import api from '../axios'

/**
 * Get all showtimes
 */
export const getShowtimesByCinema = (cinemaId) => {
  return api.get(`admin/cinemas/${cinemaId}/showtimes`)
}

/**
 * Get single showtime
 */
export const getShowtime = (showtimeId) => {
  return api.get(`/showtimes/${showtimeId}`)
}

/**
 * Create showtime
 */
export const createShowtime = (showtimeData) => {
  return api.post('/showtimes', showtimeData, {
    headers: {
      'Content-Type': 'multipart/form-data'
    }
  })
}

/**
 * Update showtime
 */
export const updateShowtime = (showtimeId, showtimeData) => {
  return api.post(
    `/showtimes/${showtimeId}?_method=PUT`,
    showtimeData,
    {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    }
  )
}

/**
 * Delete showtime
 */
export const deleteShowtime = (showtimeId) => {
  return api.delete(`/showtimes/${showtimeId}`)
}
