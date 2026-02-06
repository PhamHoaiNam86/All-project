import { useState, useEffect } from 'react'
import { showtimesApi, moviesApi, cinemasApi } from '../services/api'
import './ShowtimesPage.css'

function ShowtimesPage() {
  const [showtimes, setShowtimes] = useState([])
  const [movies, setMovies] = useState([])
  const [cinemas, setCinemas] = useState([])
  const [loading, setLoading] = useState(true)
  const [selectedDate, setSelectedDate] = useState(new Date().toISOString().split('T')[0])
  const [selectedMovie, setSelectedMovie] = useState('all')
  const [selectedCinema, setSelectedCinema] = useState('all')

  useEffect(() => {
    fetchMovies()
    fetchCinemas()
  }, [])

  useEffect(() => {
    fetchShowtimes()
  }, [selectedDate, selectedMovie, selectedCinema])

  const fetchMovies = async () => {
    try {
      const response = await moviesApi.getAll()
      setMovies(response.data)
    } catch (error) {
      console.error('Error fetching movies:', error)
    }
  }

  const fetchCinemas = async () => {
    try {
      const response = await cinemasApi.getAll()
      setCinemas(response.data)
    } catch (error) {
      console.error('Error fetching cinemas:', error)
    }
  }

  const fetchShowtimes = async () => {
    setLoading(true)
    try {
      let response
      if (selectedMovie !== 'all' && selectedCinema !== 'all') {
        response = await showtimesApi.getByDateAndMovie(selectedDate, selectedMovie)
        // Filter by cinema
        const filtered = response.data.filter(
          (st) => st.cinema?.id === parseInt(selectedCinema)
        )
        setShowtimes(filtered)
      } else if (selectedMovie !== 'all') {
        response = await showtimesApi.getByDateAndMovie(selectedDate, selectedMovie)
        setShowtimes(response.data)
      } else if (selectedCinema !== 'all') {
        response = await showtimesApi.getByDateAndCinema(selectedDate, selectedCinema)
        setShowtimes(response.data)
      } else {
        response = await showtimesApi.getByDate(selectedDate)
        setShowtimes(response.data)
      }
    } catch (error) {
      console.error('Error fetching showtimes:', error)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="showtimes-page">
      <div className="container">
        <h1 className="page-title">Lịch Chiếu Phim</h1>

        <div className="filters">
          <div className="filter-group">
            <label htmlFor="date">Ngày chiếu:</label>
            <input
              type="date"
              id="date"
              value={selectedDate}
              onChange={(e) => setSelectedDate(e.target.value)}
              className="filter-input"
            />
          </div>

          <div className="filter-group">
            <label htmlFor="movie">Phim:</label>
            <select
              id="movie"
              value={selectedMovie}
              onChange={(e) => setSelectedMovie(e.target.value)}
              className="filter-select"
            >
              <option value="all">Tất cả phim</option>
              {movies.map((movie) => (
                <option key={movie.id} value={movie.id}>
                  {movie.titleVietnamese || movie.title}
                </option>
              ))}
            </select>
          </div>

          <div className="filter-group">
            <label htmlFor="cinema">Rạp:</label>
            <select
              id="cinema"
              value={selectedCinema}
              onChange={(e) => setSelectedCinema(e.target.value)}
              className="filter-select"
            >
              <option value="all">Tất cả rạp</option>
              {cinemas.map((cinema) => (
                <option key={cinema.id} value={cinema.id}>
                  {cinema.name}
                </option>
              ))}
            </select>
          </div>
        </div>

        {loading ? (
          <div className="loading">
            <div className="spinner"></div>
            <p>Đang tải lịch chiếu...</p>
          </div>
        ) : showtimes.length === 0 ? (
          <div className="no-showtimes">
            <i className="fas fa-calendar-times"></i>
            <p>Không có lịch chiếu nào</p>
          </div>
        ) : (
          <div className="showtimes-list">
            {showtimes.map((showtime) => (
              <div key={showtime.id} className="showtime-card">
                <div className="showtime-info">
                  <div className="showtime-movie">
                    <h3>{showtime.movie?.titleVietnamese || showtime.movie?.title}</h3>
                    <p className="showtime-cinema">{showtime.cinema?.name}</p>
                  </div>
                  <div className="showtime-time">
                    <div className="time-slot">
                      {new Date(showtime.showTime).toLocaleTimeString('vi-VN', {
                        hour: '2-digit',
                        minute: '2-digit'
                      })}
                    </div>
                    <div className="showtime-date">
                      {new Date(showtime.showTime).toLocaleDateString('vi-VN')}
                    </div>
                  </div>
                </div>
                <div className="showtime-actions">
                  <button className="btn btn-primary">Đặt Vé</button>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}

export default ShowtimesPage




