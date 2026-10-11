import api from './axios'

export const verifyPassword = (currentPassword) => {
  return api.post('/profile/verifyPassword', {
    current_password: currentPassword
  })
}

export const updatePassword = (newPassword, confirmPassword) => {
  return api.put('/profile/updatePassword', {
    new_password: newPassword,
    new_password_confirmation: confirmPassword
  })
}