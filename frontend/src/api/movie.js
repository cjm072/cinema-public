import api from './axios'

export const getMovies = () => api.get('/movies')

export const getMovie = (id) => api.get(`/movies/${id}`)

export const getMovieShowtimes = (id) => api.get(`/movies/${id}/showtimes`)

export const getTop10Movies = () => api.get('/movies/top10')