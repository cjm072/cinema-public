import api from './axios'

export const getBookedSeats = (showtimeId, bookingId) => {
  return api.get(`/showtimes/${showtimeId}/booked-seats`, {
    params: { booking_id: bookingId }
  })
}

export const toggleSeatLock = (payload) => {
  return api.post('/booked-seats/toggle', payload)
}