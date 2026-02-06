import axios from 'axios'
import config from '../../config.js'

const api = axios.create({
  baseURL: config.API_URL,
  headers: {
    'Content-Type': 'application/json',
  },
})

// Request interceptor để thêm token nếu có
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor để xử lý lỗi
api.interceptors.response.use(
  (response) => {
    console.log('API Response:', response.config.method?.toUpperCase(), response.config.url, response.status)
    return response
  },
  (error) => {
    console.error('API Error:', error.config?.method?.toUpperCase(), error.config?.url, error.response?.status)
    console.error('Error details:', error.response?.data || error.message)
    
    if (error.response?.status === 401) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      window.location.href = '/tai-khoan'
    } else if (!error.response) {
      console.error('Network error - Backend có thể chưa chạy!')
      alert('Không thể kết nối đến backend!\nVui lòng kiểm tra:\n1. Backend đã chạy tại http://localhost:8082/api\n2. Database đã có dữ liệu\n3. CORS đã được cấu hình đúng')
    }
    return Promise.reject(error)
  }
)

// Movies API
export const moviesApi = {
  getAll: () => api.get('/movies'),
  getById: (id) => api.get(`/movies/${id}`),
  getByStatus: (status) => api.get(`/movies/status/${status}`),
  search: (keyword) => api.get(`/movies/search?keyword=${keyword}`),
  getByImdbId: (imdbId) => api.get(`/movies/imdb/${imdbId}`),
}

// Auth API
export const authApi = {
  register: (data) => api.post('/auth/register', data),
  login: (data) => api.post('/auth/login', data),
}

// Cinemas API
export const cinemasApi = {
  getAll: () => api.get('/cinemas'),
  getById: (id) => api.get(`/cinemas/${id}`),
  getByCity: (city) => api.get(`/cinemas/city/${city}`),
  getCities: () => api.get('/cinemas/cities'),
  filter: (params) => api.get('/cinemas/filter', { params }),
}

// Showtimes API
export const showtimesApi = {
  getByDate: (date) => api.get(`/showtimes/date/${date}`),
  getByDateAndCinema: (date, cinemaId) => api.get(`/showtimes/date/${date}/cinema/${cinemaId}`),
  getByDateAndMovie: (date, movieId) => api.get(`/showtimes/date/${date}/movie/${movieId}`),
  getById: (id) => api.get(`/showtimes/${id}`),
  getSeats: (showtimeId) => api.get(`/showtimes/${showtimeId}/seats`),
}

// Bookings API
export const bookingsApi = {
  create: (data, userId) => {
    const url = userId ? `/bookings?userId=${userId}` : '/bookings'
    return api.post(url, data)
  },
  getByCode: (bookingCode) => api.get(`/bookings/code/${bookingCode}`),
  getByUserId: (userId) => api.get(`/bookings/user/${userId}`),
}

export default api

