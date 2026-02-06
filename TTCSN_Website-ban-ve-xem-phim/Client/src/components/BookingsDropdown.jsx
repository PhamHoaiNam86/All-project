import { useState, useEffect, useCallback, useRef } from 'react'
import { bookingsApi } from '../services/api'
import './BookingsDropdown.css'

function BookingsDropdown({ userId }) {
  const [bookings, setBookings] = useState([])
  const [loading, setLoading] = useState(false)
  const [isOpen, setIsOpen] = useState(false)
  const dropdownRef = useRef(null)

  const fetchBookings = useCallback(async () => {
    if (!userId) return
    
    setLoading(true)
    try {
      const response = await bookingsApi.getByUserId(userId)
      setBookings(response.data || [])
    } catch (error) {
      console.error('Error fetching bookings:', error)
      setBookings([])
    } finally {
      setLoading(false)
    }
  }, [userId])

  useEffect(() => {
    fetchBookings()
  }, [fetchBookings])

  // Listen for booking updates
  useEffect(() => {
    const handleBookingUpdate = () => {
      fetchBookings()
    }

    window.addEventListener('bookingUpdated', handleBookingUpdate)
    return () => {
      window.removeEventListener('bookingUpdated', handleBookingUpdate)
    }
  }, [fetchBookings])

  // Close dropdown when clicking outside
  useEffect(() => {
    const handleClickOutside = (event) => {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
        setIsOpen(false)
      }
    }

    if (isOpen) {
      document.addEventListener('mousedown', handleClickOutside)
    }

    return () => {
      document.removeEventListener('mousedown', handleClickOutside)
    }
  }, [isOpen])

  const formatDate = (dateString) => {
    if (!dateString) return ''
    try {
      const date = new Date(dateString)
      return date.toLocaleDateString('vi-VN', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    } catch (e) {
      return dateString
    }
  }

  const formatShowtime = (showtime) => {
    if (!showtime) return 'N/A'
    try {
      const dateStr = showtime.showDate
      const timeStr = showtime.showTime
      if (dateStr && timeStr) {
        const dateTime = new Date(`${dateStr}T${timeStr}`)
        return dateTime.toLocaleString('vi-VN', {
          day: '2-digit',
          month: '2-digit',
          year: 'numeric',
          hour: '2-digit',
          minute: '2-digit'
        })
      }
      return `${dateStr || ''} ${timeStr || ''}`
    } catch (e) {
      return `${showtime.showDate || ''} ${showtime.showTime || ''}`
    }
  }

  const formatCurrency = (amount) => {
    if (!amount) return '0đ'
    return new Intl.NumberFormat('vi-VN').format(amount) + 'đ'
  }

  const getStatusBadgeClass = (status) => {
    switch (status) {
      case 'CONFIRMED':
      case 'PAID':
        return 'status-confirmed'
      case 'PENDING':
        return 'status-pending'
      case 'CANCELLED':
        return 'status-cancelled'
      default:
        return 'status-default'
    }
  }

  const getStatusText = (status) => {
    switch (status) {
      case 'CONFIRMED':
        return 'Đã xác nhận'
      case 'PAID':
        return 'Đã thanh toán'
      case 'PENDING':
        return 'Chờ xác nhận'
      case 'CANCELLED':
        return 'Đã hủy'
      default:
        return status
    }
  }

  if (!userId) return null

  return (
    <div className="bookings-dropdown" ref={dropdownRef}>
      <button
        className="bookings-button"
        onClick={() => setIsOpen(!isOpen)}
        title="Xem vé đã đặt"
        aria-expanded={isOpen}
        aria-haspopup="true"
      >
        <i className="fas fa-ticket-alt"></i>
        <span className="bookings-text">Vé của tôi</span>
        {bookings.length > 0 && (
          <span className="bookings-badge" title={`${bookings.length} vé đã đặt`}>
            {bookings.length}
          </span>
        )}
        <i className={`fas fa-chevron-${isOpen ? 'up' : 'down'}`}></i>
      </button>

      {isOpen && (
        <div className="bookings-dropdown-menu" onClick={(e) => e.stopPropagation()}>
          <div className="bookings-header">
            <h3>Vé đã đặt ({bookings.length})</h3>
            <button 
              className="close-dropdown" 
              onClick={() => setIsOpen(false)}
              title="Đóng"
            >
              <i className="fas fa-times"></i>
            </button>
          </div>
          <div className="bookings-list">
            {loading ? (
              <div className="bookings-loading">
                <div className="spinner-small"></div>
                <span>Đang tải...</span>
              </div>
            ) : bookings.length === 0 ? (
              <div className="bookings-empty">
                <i className="fas fa-ticket-alt"></i>
                <p>Chưa có vé nào</p>
              </div>
            ) : (
              bookings.map((booking) => (
                <div key={booking.id} className="booking-item">
                  <div className="booking-header">
                    <div className="booking-code">
                      <strong>Mã vé: {booking.bookingCode}</strong>
                    </div>
                    <span className={`status-badge ${getStatusBadgeClass(booking.bookingStatus)}`}>
                      {getStatusText(booking.bookingStatus)}
                    </span>
                  </div>
                  
                  {booking.showtime && (
                    <div className="booking-details">
                      <div className="booking-detail-item">
                        <i className="fas fa-film"></i>
                        <span>{booking.showtime.movieTitleVietnamese || booking.showtime.movieTitle || 'N/A'}</span>
                      </div>
                      <div className="booking-detail-item">
                        <i className="fas fa-building"></i>
                        <span>{booking.showtime.cinemaName || 'N/A'}</span>
                      </div>
                      <div className="booking-detail-item">
                        <i className="fas fa-calendar"></i>
                        <span>{formatShowtime(booking.showtime)}</span>
                      </div>
                      {booking.seatNames && booking.seatNames.length > 0 && (
                        <div className="booking-detail-item">
                          <i className="fas fa-chair"></i>
                          <span>Ghế: {booking.seatNames.join(', ')}</span>
                        </div>
                      )}
                      <div className="booking-detail-item">
                        <i className="fas fa-money-bill-wave"></i>
                        <span className="booking-amount">{formatCurrency(booking.finalAmount || booking.totalAmount)}</span>
                      </div>
                    </div>
                  )}
                  
                  <div className="booking-footer">
                    <span className="booking-date">
                      Đặt ngày: {formatDate(booking.bookingDate)}
                    </span>
                  </div>
                </div>
              ))
            )}
          </div>
        </div>
      )}
    </div>
  )
}

export default BookingsDropdown

