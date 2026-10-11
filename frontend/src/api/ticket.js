import api from './axios'

export const getMyTickets = () => {
  const userId = JSON.parse(localStorage.getItem('user'))?.id

  return api.get(`/users/${userId}/tickets`)
}