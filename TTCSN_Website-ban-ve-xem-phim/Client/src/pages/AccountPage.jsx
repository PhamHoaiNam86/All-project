import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { authApi } from '../services/api'
import './AccountPage.css'

function AccountPage() {
  const navigate = useNavigate()
  const [isLogin, setIsLogin] = useState(true)
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState('')
  const [formData, setFormData] = useState({
    fullName: '',
    email: '',
    phone: '',
    password: '',
    confirmPassword: ''
  })

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value
    })
    setError('')
  }

  const handleSubmit = async (e) => {
    e.preventDefault()
    setError('')
    setLoading(true)

    try {
      if (isLogin) {
        // Login
        const response = await authApi.login({
          email: formData.email,
          password: formData.password
        })
        // Backend trả về AuthResponse trực tiếp: { token, userId, email, fullName, membershipType }
        localStorage.setItem('token', response.data.token)
        // Lưu user info (bỏ token vì đã lưu riêng)
        const userInfo = {
          userId: response.data.userId,
          email: response.data.email,
          fullName: response.data.fullName,
          membershipType: response.data.membershipType
        }
        localStorage.setItem('user', JSON.stringify(userInfo))
        console.log('AccountPage: User saved to localStorage:', userInfo)
        // Dispatch event để Header update (có delay nhỏ để đảm bảo localStorage đã lưu)
        setTimeout(() => {
          window.dispatchEvent(new Event('userUpdated'))
        }, 100)
        // Redirect về trang chủ, không reload để giữ state
        navigate('/', { replace: true })
      } else {
        // Register
        if (formData.password !== formData.confirmPassword) {
          setError('Mật khẩu xác nhận không khớp')
          setLoading(false)
          return
        }
        const response = await authApi.register({
          fullName: formData.fullName,
          email: formData.email,
          phone: formData.phone,
          password: formData.password
        })
        // Backend trả về AuthResponse trực tiếp: { token, userId, email, fullName, membershipType }
        localStorage.setItem('token', response.data.token)
        // Lưu user info (bỏ token vì đã lưu riêng)
        const userInfo = {
          userId: response.data.userId,
          email: response.data.email,
          fullName: response.data.fullName,
          membershipType: response.data.membershipType
        }
        localStorage.setItem('user', JSON.stringify(userInfo))
        console.log('AccountPage: User saved to localStorage:', userInfo)
        // Dispatch event để Header update (có delay nhỏ để đảm bảo localStorage đã lưu)
        setTimeout(() => {
          window.dispatchEvent(new Event('userUpdated'))
        }, 100)
        // Redirect về trang chủ, không reload để giữ state
        navigate('/', { replace: true })
      }
    } catch (error) {
      // Xử lý validation errors từ backend
      if (error.response?.data?.errors) {
        // Nếu errors là object (Map<String, String>)
        const errors = error.response.data.errors
        if (typeof errors === 'object' && !Array.isArray(errors)) {
          // Lấy tất cả error messages
          const errorMessages = Object.values(errors).join('\n')
          setError(errorMessages)
        } else if (Array.isArray(errors)) {
          // Nếu errors là array
          const errorMessages = errors.map(err => err.defaultMessage || err.message || err).join('\n')
          setError(errorMessages)
        } else {
          setError(error.response.data.message || 'Có lỗi xảy ra khi đăng ký')
        }
      } else if (error.response?.data?.message) {
        setError(error.response.data.message)
      } else if (error.message) {
        setError(error.message)
      } else {
        setError('Đã có lỗi xảy ra. Vui lòng thử lại.')
      }
      console.error('Error:', error.response?.data || error.message)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="account-page">
      <div className="container">
        <div className="account-container">
          <div className="account-header">
            <h1>{isLogin ? 'Đăng Nhập' : 'Đăng Ký'}</h1>
            <button
              className="toggle-btn"
              onClick={() => {
                setIsLogin(!isLogin)
                setError('')
                setFormData({
                  fullName: '',
                  email: '',
                  phone: '',
                  password: '',
                  confirmPassword: ''
                })
              }}
            >
              {isLogin ? 'Chưa có tài khoản? Đăng ký' : 'Đã có tài khoản? Đăng nhập'}
            </button>
          </div>

          <form onSubmit={handleSubmit} className="account-form">
            {error && (
              <div className="error-message">
                <i className="fas fa-exclamation-circle"></i>
                {error}
              </div>
            )}

            {!isLogin && (
              <>
                <div className="form-group">
                  <label htmlFor="fullName">Họ và tên <span className="required">*</span></label>
                  <input
                    type="text"
                    id="fullName"
                    name="fullName"
                    value={formData.fullName}
                    onChange={handleChange}
                    required
                    placeholder="Nhập họ và tên"
                  />
                </div>
                <div className="form-group">
                  <label htmlFor="phone">Số điện thoại <span className="required">*</span></label>
                  <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value={formData.phone}
                    onChange={handleChange}
                    required
                    placeholder="Nhập số điện thoại"
                    pattern="[0-9]{10,11}"
                    title="Số điện thoại phải có 10-11 chữ số"
                  />
                </div>
              </>
            )}

            <div className="form-group">
              <label htmlFor="email">Email</label>
              <input
                type="email"
                id="email"
                name="email"
                value={formData.email}
                onChange={handleChange}
                required
                placeholder="Nhập email"
              />
            </div>

            <div className="form-group">
              <label htmlFor="password">Mật khẩu</label>
              <input
                type="password"
                id="password"
                name="password"
                value={formData.password}
                onChange={handleChange}
                required
                placeholder="Nhập mật khẩu"
                minLength={6}
              />
            </div>

            {!isLogin && (
              <div className="form-group">
                <label htmlFor="confirmPassword">Xác nhận mật khẩu</label>
                <input
                  type="password"
                  id="confirmPassword"
                  name="confirmPassword"
                  value={formData.confirmPassword}
                  onChange={handleChange}
                  required
                  placeholder="Nhập lại mật khẩu"
                  minLength={6}
                />
              </div>
            )}

            <button type="submit" className="btn btn-primary btn-large" disabled={loading}>
              {loading ? (
                <>
                  <div className="spinner-small"></div>
                  Đang xử lý...
                </>
              ) : (
                isLogin ? 'Đăng Nhập' : 'Đăng Ký'
              )}
            </button>
          </form>
        </div>
      </div>
    </div>
  )
}

export default AccountPage


