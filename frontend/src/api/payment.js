import api from './axios'

export const createPaymentIntent = (bookingId) => {
    return api.post(
        'http://localhost:8000/api/payment-intent',
        { booking_id: bookingId }
    )
}

export const confirmPayment = (bookingId) => {
  return api.post(`http://localhost:8000/api/bookings/${bookingId}/confirm-payment`)
}

export const getPaymentStatus = (bookingId) => {
    return api.get(`/bookings/${bookingId}/payment-status`)
}