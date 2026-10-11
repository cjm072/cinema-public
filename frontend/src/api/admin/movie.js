import api from '../axios'

/**
 * Get all movies
 */
export const getMovies = () => {
  return api.get('/admin/movies')
}

/**
 * Get single movie
 */
export const getMovie = (movieId) => {
  return api.get(`/admin/movies/${movieId}`)
}

/**
 * Create movie
 */
export const createMovie = (movieData) => {
  return api.post('/admin/movies', movieData, {
    headers: {
      'Content-Type': 'multipart/form-data'
    }
  })
}

/**
 * Update movie
 */
export const updateMovie = (movieId, movieData) => {
  return api.post(
    `/admin/movies/${movieId}?_method=PUT`,
    movieData,
    {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    }
  )
}

/**
 * Delete movie
 */
export const deleteMovie = (movieId) => {
  return api.delete(`/admin/movies/${movieId}`)
}