import { Link, useNavigate, useLocation } from 'react-router-dom'
import { useState, useEffect } from 'react'
import BookingsDropdown from './BookingsDropdown'
import './Header.css'

function Header() {
  const navigate = useNavigate()
  const location = useLocation()
  const [user, setUser] = useState(() => {
    try {
      const userStr = localStorage.getItem('user')
      return userStr ? JSON.parse(userStr) : null
    } catch {
      return null
    }
  })

  // Update user when location changes (after login/logout navigation)
  useEffect(() => {
    try {
      const userStr = localStorage.getItem('user')
      const userData = userStr ? JSON.parse(userStr) : null
      console.log('Header: User data from localStorage:', userData)
      setUser(userData)
    } catch (error) {
      console.error('Header: Error parsing user data:', error)
      setUser(null)
    }
  }, [location])

  // Listen for storage changes to update user when login/logout
  useEffect(() => {
    const handleStorageChange = () => {
      try {
        const userStr = localStorage.getItem('user')
        const userData = userStr ? JSON.parse(userStr) : null
        console.log('Header: User updated from event:', userData)
        setUser(userData)
      } catch (error) {
        console.error('Header: Error parsing user data:', error)
        setUser(null)
      }
    }

    // Listen for custom event when user logs in/out
    window.addEventListener('userUpdated', handleStorageChange)
    // Listen for storage events (from other tabs)
    window.addEventListener('storage', handleStorageChange)

    // Initial check
    handleStorageChange()

    return () => {
      window.removeEventListener('userUpdated', handleStorageChange)
      window.removeEventListener('storage', handleStorageChange)
    }
  }, [])

  const handleLogout = () => {
    localStorage.removeItem('token')
    localStorage.removeItem('user')
    setUser(null)
    // Dispatch event to update other components
    window.dispatchEvent(new Event('userUpdated'))
    navigate('/')
  }

  const redirectToAccount = () => {
    navigate('/tai-khoan')
  }

  return (
    <header className="header">
      <div className="header-container">
        <Link to="/" className="logo">
          Cine<span>Max</span>
        </Link>
        
        <ul className="nav-menu">
          <li><Link to="/">Trang Chủ</Link></li>
          <li><Link to="/phim">Phim</Link></li>
          <li><Link to="/rap-chieu">Rạp Chiếu</Link></li>
          <li><Link to="/khuyen-mai">Khuyến Mãi</Link></li>
          <li><Link to="/lien-he">Liên Hệ</Link></li>
          <li><Link to="/tai-khoan">Đăng ký hội viên</Link></li>
        </ul>
        
        <div className="user-actions">
          {user ? (
            <>
              <BookingsDropdown userId={user.userId} />
              <div className="user-info">
                <span className="user-name">{user.fullName || user.name || user.email}</span>
              </div>
              <button className="btn btn-outline" onClick={handleLogout} title="Đăng Xuất">
                <i className="fas fa-sign-out-alt"></i>
                <span>Đăng Xuất</span>
              </button>
            </>
          ) : (
            <>
              <button className="btn btn-outline" onClick={redirectToAccount} title="Đăng Nhập">
                <i className="fas fa-sign-in-alt"></i>
                <span>Đăng Nhập</span>
              </button>
              <button className="btn btn-primary" onClick={redirectToAccount} title="Đăng Ký">
                <i className="fas fa-user-plus"></i>
                <span>Đăng Ký</span>
              </button>
            </>
          )}
        </div>
      </div>
    </header>
  )
}

export default Header


