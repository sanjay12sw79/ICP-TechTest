import axios from 'axios'

import Cookies from 'js-cookie'

export const http = axios.create({
  baseURL: 'http://localhost:8000',
  withCredentials: true,
  headers: { Accept: 'application/json' }
})
http.interceptors.request.use((config) => {
  const token = Cookies.get('XSRF-TOKEN')
  if (token) {
    config.headers['X-XSRF-TOKEN'] = decodeURIComponent(token)
  }
  return config
})