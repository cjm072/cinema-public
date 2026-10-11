import axios from '../axios'

export const scanTicket = (qrData) => {

    return axios.post('/admin/tickets/scan', {

        qr_code_data: qrData

    })

}