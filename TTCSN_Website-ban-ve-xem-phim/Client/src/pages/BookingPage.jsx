import { useState, useEffect } from 'react'
import { useSearchParams, useNavigate } from 'react-router-dom'
import { moviesApi, showtimesApi, cinemasApi, bookingsApi } from '../services/api'
import './BookingPage.css'

function BookingPage() {
  const [searchParams] = useSearchParams()
  const navigate = useNavigate()
  const movieId = searchParams.get('movieId')
  
  // States
  const [currentStep, setCurrentStep] = useState(1)
  const [movie, setMovie] = useState(null)
  const [cinemas, setCinemas] = useState([])
  const [showtimes, setShowtimes] = useState([])
  const [seats, setSeats] = useState([])
  const [loading, setLoading] = useState(true)
  const [seatsLoading, setSeatsLoading] = useState(false)
  const [errorMessage, setErrorMessage] = useState('')
  
  // Booking data
  const [selectedCinema, setSelectedCinema] = useState(null)
  const [selectedShowtime, setSelectedShowtime] = useState(null)
  const [selectedSeats, setSelectedSeats] = useState([])
  const [selectedPaymentMethod, setSelectedPaymentMethod] = useState(null)
  const [selectedDate, setSelectedDate] = useState(new Date().toISOString().split('T')[0])

  useEffect(() => {
    if (movieId) {
      fetchMovie()
      fetchCinemas()
    }
  }, [movieId])

  useEffect(() => {
    if (selectedCinema && movieId) {
      // Set default date to today if not set
      if (!selectedDate) {
        setSelectedDate(new Date().toISOString().split('T')[0])
      }
      fetchShowtimes()
    }
  }, [selectedCinema, movieId])
  
  // Fetch showtimes when date changes
  useEffect(() => {
    if (selectedCinema && selectedDate && movieId) {
      fetchShowtimes()
    }
  }, [selectedDate])

  useEffect(() => {
    if (selectedShowtime) {
      fetchSeats()
    }
  }, [selectedShowtime])

  const fetchMovie = async () => {
    try {
      const response = await moviesApi.getById(movieId)
      setMovie(response.data)
    } catch (error) {
      console.error('Error fetching movie:', error)
    }
  }

  const fetchCinemas = async () => {
    try {
      const response = await cinemasApi.getAll()
      setCinemas(response.data)
    } catch (error) {
      console.error('Error fetching cinemas:', error)
    } finally {
      setLoading(false)
    }
  }

  const fetchShowtimes = async () => {
    setLoading(true)
    try {
      const response = await showtimesApi.getByDateAndCinema(selectedDate, selectedCinema.id)
      // Filter by movie
      let filtered = response.data.filter(st => st.movieId === parseInt(movieId))
      
      // Group by time và chỉ lấy 1 showtime đầu tiên cho mỗi giờ (để tránh trùng)
      // Hoặc có thể group và hiển thị room name
      const groupedByTime = {}
      filtered.forEach(st => {
        const timeKey = st.showTime // e.g., "09:00:00"
        if (!groupedByTime[timeKey]) {
          groupedByTime[timeKey] = st
        }
      })
      
      // Convert back to array và sort by time
      filtered = Object.values(groupedByTime).sort((a, b) => {
        return a.showTime.localeCompare(b.showTime)
      })
      
      setShowtimes(filtered)
    } catch (error) {
      console.error('Error fetching showtimes:', error)
      setShowtimes([])
    } finally {
      setLoading(false)
    }
  }

  const fetchSeats = async () => {
    setSeatsLoading(true)
    try {
      const response = await showtimesApi.getSeats(selectedShowtime.id)
      console.log('Seats response:', response.data)
      if (response.data && response.data.length > 0) {
        setSeats(response.data)
      } else {
        // Nếu không có seats, tạo mock seats
        generateMockSeats()
      }
    } catch (error) {
      console.error('Error fetching seats:', error)
      // Tạo mock seats nếu API chưa có hoặc lỗi
      generateMockSeats()
    } finally {
      setSeatsLoading(false)
    }
  }

  const generateMockSeats = () => {
    // Tạo mock seats như trong HTML
    const rows = ['A', 'B', 'C', 'D', 'E', 'F', 'G']
    const mockSeats = []
    rows.forEach((row, rowIndex) => {
      for (let i = 1; i <= 10; i++) {
        mockSeats.push({
          id: `${row}${i}`,
          rowNumber: row,
          seatNumber: i,
          seatType: (row === 'A' || row === 'B') ? 'VIP' : 'NORMAL',
          status: Math.random() > 0.8 ? 'BOOKED' : 'AVAILABLE',
          seatName: `${row}${i}`
        })
      }
    })
    setSeats(mockSeats)
  }

  const handleCinemaSelect = (cinema) => {
    setSelectedCinema(cinema)
    setSelectedShowtime(null)
    setSelectedSeats([])
    setErrorMessage('') // Clear error when user makes selection
  }

  const handleShowtimeSelect = (showtime) => {
    setSelectedShowtime(showtime)
    setSelectedSeats([])
    setErrorMessage('') // Clear error when user makes selection
  }

  const handleSeatSelect = (seat) => {
    if (seat.status === 'BOOKED' || seat.status === 'BLOCKED') return
    
    setSelectedSeats(prev => {
      const exists = prev.find(s => s.id === seat.id)
      if (exists) {
        return prev.filter(s => s.id !== seat.id)
      } else {
        return [...prev, seat]
      }
    })
    setErrorMessage('') // Clear error when user selects seat
  }

  const handlePaymentMethodSelect = (method) => {
    setSelectedPaymentMethod(method)
  }

  const nextStep = () => {
    setErrorMessage('') // Clear previous error
    
    if (currentStep === 1) {
      if (!selectedCinema || !selectedShowtime) {
        setErrorMessage('Vui lòng chọn rạp và suất chiếu!')
        return
      }
    } else if (currentStep === 2) {
      if (selectedSeats.length === 0) {
        setErrorMessage('Vui lòng chọn ít nhất một ghế ngồi!')
        return
      }
    }
    setCurrentStep(currentStep + 1)
  }

  const prevStep = () => {
    setCurrentStep(currentStep - 1)
  }

  const calculateTotal = () => {
    if (!movie || selectedSeats.length === 0) return 0
    
    let total = 0
    selectedSeats.forEach(seat => {
      if (seat.seatType === 'VIP' && movie.vipPrice) {
        total += movie.vipPrice
      } else {
        total += movie.price || 0
      }
    })
    return total
  }

  const handleBooking = async () => {
    if (!selectedPaymentMethod) {
      alert('Vui lòng chọn phương thức thanh toán!')
      return
    }

    const user = JSON.parse(localStorage.getItem('user'))
    if (!user) {
      navigate('/tai-khoan')
      return
    }

    try {
      // Chỉ lấy seat IDs là number (từ API)
      const seatIds = selectedSeats
        .map(seat => typeof seat.id === 'number' ? seat.id : null)
        .filter(id => id !== null)
      
      // Nếu không có seat IDs hợp lệ, báo lỗi
      if (seatIds.length === 0) {
        alert('Vui lòng chọn ghế hợp lệ!')
        return
      }

      // Convert payment method to uppercase để match enum trong backend
      const paymentMethodUpper = selectedPaymentMethod?.toUpperCase()
      
      const bookingData = {
        showtimeId: selectedShowtime.id,
        seatIds: seatIds,
        paymentMethod: paymentMethodUpper
      }
      
      const response = await bookingsApi.create(bookingData, user.userId)
      
      // Dispatch event để BookingsDropdown refresh
      window.dispatchEvent(new Event('bookingUpdated'))
      
      // Show success modal
      alert(`Đặt vé thành công!\nMã đặt vé: ${response.data.bookingCode}\nTổng tiền: ${calculateTotal().toLocaleString('vi-VN')}đ`)
      navigate('/')
    } catch (error) {
      alert('Đặt vé thất bại: ' + (error.response?.data?.message || error.message))
    }
  }

  // Group seats by row
  const groupedSeats = seats.reduce((acc, seat) => {
    const row = seat.rowNumber
    if (!acc[row]) {
      acc[row] = []
    }
    acc[row].push(seat)
    return acc
  }, {})

  const sortedRows = Object.keys(groupedSeats).sort()

  return (
    <div className="booking-page">
      <div className="container">
        {/* Process Steps */}
        <div className="booking-process">
          <div className={`process-step ${currentStep === 1 ? 'active' : currentStep > 1 ? 'completed' : ''}`}>
            <div className="step-number">1</div>
            <div>Chọn Rạp & Suất Chiếu</div>
          </div>
          <div className={`process-step ${currentStep === 2 ? 'active' : currentStep > 2 ? 'completed' : ''}`}>
            <div className="step-number">2</div>
            <div>Chọn Ghế</div>
          </div>
          <div className={`process-step ${currentStep === 3 ? 'active' : ''}`}>
            <div className="step-number">3</div>
            <div>Thanh Toán</div>
          </div>
        </div>

        {/* Step 1: Cinema & Showtime Selection */}
        {currentStep === 1 && (
          <section className="selection-section active">
            <h2>Chọn Rạp & Suất Chiếu</h2>
            <p>Chọn rạp chiếu và thời gian phù hợp với bạn</p>
            
            {errorMessage && (
              <div className="error-message-booking">
                <i className="fas fa-exclamation-circle"></i>
                {errorMessage}
              </div>
            )}

            <div style={{ marginTop: '2rem' }}>
              <h3>Chọn Rạp Chiếu</h3>
              <div className="cinema-list">
                {cinemas.map((cinema) => (
                  <div
                    key={cinema.id}
                    className={`cinema-item ${selectedCinema?.id === cinema.id ? 'selected' : ''}`}
                    onClick={() => handleCinemaSelect(cinema)}
                  >
                    <h3>{cinema.name}</h3>
                    <p>{cinema.address || cinema.city || ''}</p>
                  </div>
                ))}
              </div>
            </div>

            {selectedCinema && (
              <div style={{ marginTop: '2rem' }}>
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
                  <h3>Chọn Suất Chiếu</h3>
                  <input
                    type="date"
                    value={selectedDate}
                    onChange={(e) => setSelectedDate(e.target.value)}
                    min={new Date().toISOString().split('T')[0]}
                    className="date-input"
                    style={{ padding: '0.5rem', fontSize: '0.9rem' }}
                  />
                </div>
                {loading ? (
                  <div className="loading">
                    <div className="spinner"></div>
                    <p>Đang tải suất chiếu...</p>
                  </div>
                ) : showtimes.length === 0 ? (
                  <p>Không có suất chiếu nào cho ngày này</p>
                ) : (
                  <div className="time-slots">
                    {showtimes.map((showtime) => (
                      <div
                        key={showtime.id}
                        className={`time-slot ${selectedShowtime?.id === showtime.id ? 'selected' : ''} ${showtime.availableSeats === 0 ? 'disabled' : ''}`}
                        onClick={() => showtime.availableSeats > 0 && handleShowtimeSelect(showtime)}
                      >
                        {new Date(`${showtime.showDate}T${showtime.showTime}`).toLocaleTimeString('vi-VN', {
                          hour: '2-digit',
                          minute: '2-digit'
                        })}
                      </div>
                    ))}
                  </div>
                )}
              </div>
            )}

            <div className="navigation-buttons">
              <div></div>
              <button className="btn btn-primary btn-large" onClick={nextStep}>
                Tiếp Theo
              </button>
            </div>
          </section>
        )}

        {/* Step 2: Seat Selection */}
        {currentStep === 2 && (
          <section className="selection-section active">
            <h2>Chọn Ghế Ngồi</h2>
            <p>Chọn ghế ngồi ưa thích của bạn</p>
            
            {errorMessage && (
              <div className="error-message-booking">
                <i className="fas fa-exclamation-circle"></i>
                {errorMessage}
              </div>
            )}

            <div className="seat-selection">
              <div className="screen">MÀN HÌNH CHÍNH</div>

              <div className="seats-container">
                {seatsLoading ? (
                  <div className="loading">
                    <div className="spinner"></div>
                    <p>Đang tải sơ đồ ghế...</p>
                  </div>
                ) : seats.length === 0 ? (
                  <p>Không có ghế nào</p>
                ) : (
                  <div className="seats-layout">
                    {sortedRows.map((row) => (
                      <div key={row} className="seat-row">
                        {groupedSeats[row]
                          .sort((a, b) => a.seatNumber - b.seatNumber)
                          .map((seat) => {
                            const isSelected = selectedSeats.find(s => s.id === seat.id)
                            const isOccupied = seat.status === 'BOOKED' || seat.status === 'BLOCKED'
                            
                            return (
                              <div
                                key={seat.id}
                                className={`seat ${seat.seatType === 'VIP' ? 'vip' : ''} ${isSelected ? 'selected' : ''} ${isOccupied ? 'occupied' : ''}`}
                                onClick={() => !isOccupied && handleSeatSelect(seat)}
                                title={seat.seatName}
                              >
                                {seat.seatName}
                              </div>
                            )
                          })}
                      </div>
                    ))}
                  </div>
                )}

                <div className="seat-legend">
                  <div className="legend-item">
                    <div className="seat legend"></div>
                    <span>Ghế thường</span>
                  </div>
                  <div className="legend-item">
                    <div className="seat legend vip"></div>
                    <span>Ghế VIP</span>
                  </div>
                  <div className="legend-item">
                    <div className="seat legend selected"></div>
                    <span>Đã chọn</span>
                  </div>
                  <div className="legend-item">
                    <div className="seat legend occupied"></div>
                    <span>Đã đặt</span>
                  </div>
                </div>
              </div>
            </div>

            <div className="navigation-buttons">
              <button className="btn btn-outline btn-large" onClick={prevStep}>
                Quay Lại
              </button>
              <button className="btn btn-primary btn-large" onClick={nextStep}>
                Tiếp Theo
              </button>
            </div>
          </section>
        )}

        {/* Step 3: Payment */}
        {currentStep === 3 && (
          <section className="selection-section active">
            <h2>Thanh Toán</h2>
            <p>Xác nhận thông tin và hoàn tất thanh toán</p>

            <div className="booking-summary">
              <h3>Thông Tin Đặt Vé</h3>
              <div className="summary-item">
                <span>Phim:</span>
                <span>{movie?.titleVietnamese || movie?.title || 'Chưa chọn'}</span>
              </div>
              <div className="summary-item">
                <span>Rạp:</span>
                <span>{selectedCinema?.name || 'Chưa chọn'}</span>
              </div>
              <div className="summary-item">
                <span>Suất chiếu:</span>
                <span>
                  {selectedShowtime
                    ? new Date(`${selectedShowtime.showDate}T${selectedShowtime.showTime}`).toLocaleString('vi-VN')
                    : 'Chưa chọn'}
                </span>
              </div>
              <div className="summary-item">
                <span>Ghế:</span>
                <span>{selectedSeats.length > 0 ? selectedSeats.map(s => s.seatName).join(', ') : 'Chưa chọn'}</span>
              </div>
              <div className="summary-item">
                <span>Số lượng:</span>
                <span>{selectedSeats.length} vé</span>
              </div>
              <div className="summary-item summary-total">
                <span>Tổng tiền:</span>
                <span>{calculateTotal().toLocaleString('vi-VN')}đ</span>
              </div>
            </div>

            <h3>Chọn Phương Thức Thanh Toán</h3>
            <div className="payment-methods">
              <div
                className={`payment-method ${selectedPaymentMethod === 'momo' ? 'selected' : ''}`}
                onClick={() => handlePaymentMethodSelect('momo')}
              >
                <div className="payment-icon">💳</div>
                <div>Ví MoMo</div>
              </div>
              <div
                className={`payment-method ${selectedPaymentMethod === 'zalopay' ? 'selected' : ''}`}
                onClick={() => handlePaymentMethodSelect('zalopay')}
              >
                <div className="payment-icon">💵</div>
                <div>ZaloPay</div>
              </div>
              <div
                className={`payment-method ${selectedPaymentMethod === 'banking' ? 'selected' : ''}`}
                onClick={() => handlePaymentMethodSelect('banking')}
              >
                <div className="payment-icon">🏦</div>
                <div>Chuyển Khoản</div>
              </div>
              <div
                className={`payment-method ${selectedPaymentMethod === 'cash' ? 'selected' : ''}`}
                onClick={() => handlePaymentMethodSelect('cash')}
              >
                <div className="payment-icon">💵</div>
                <div>Tiền Mặt</div>
              </div>
            </div>

            <div className="navigation-buttons">
              <button className="btn btn-outline btn-large" onClick={prevStep}>
                Quay Lại
              </button>
              <button className="btn btn-success btn-large" onClick={handleBooking}>
                Hoàn Tất Đặt Vé
              </button>
            </div>
          </section>
        )}
      </div>
    </div>
  )
}

export default BookingPage
