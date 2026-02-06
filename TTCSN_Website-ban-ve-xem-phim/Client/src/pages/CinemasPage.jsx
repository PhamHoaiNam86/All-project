import { useState, useEffect } from 'react'
import { cinemasApi } from '../services/api'
import './CinemasPage.css'

function CinemasPage() {
  const [cinemas, setCinemas] = useState([])
  const [loading, setLoading] = useState(true)
  const [cities, setCities] = useState([])
  const [selectedCity, setSelectedCity] = useState('all')

  useEffect(() => {
    fetchCities()
  }, [])

  useEffect(() => {
    fetchCinemas()
  }, [selectedCity])

  const fetchCities = async () => {
    try {
      const response = await cinemasApi.getCities()
      setCities(response.data)
    } catch (error) {
      console.error('Error fetching cities:', error)
    }
  }

  const fetchCinemas = async () => {
    setLoading(true)
    try {
      let response
      if (selectedCity === 'all') {
        response = await cinemasApi.getAll()
      } else {
        response = await cinemasApi.getByCity(selectedCity)
      }
      setCinemas(response.data)
    } catch (error) {
      console.error('Error fetching cinemas:', error)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="cinemas-page">
      <div className="container">
        <h1 className="page-title">Hệ Thống Rạp Chiếu</h1>

        <div className="filter-section">
          <label htmlFor="city-filter">Chọn thành phố:</label>
          <select
            id="city-filter"
            value={selectedCity}
            onChange={(e) => setSelectedCity(e.target.value)}
            className="city-select"
          >
            <option value="all">Tất cả thành phố</option>
            {cities.map((city) => (
              <option key={city} value={city}>
                {city}
              </option>
            ))}
          </select>
        </div>

        {loading ? (
          <div className="loading">
            <div className="spinner"></div>
            <p>Đang tải rạp chiếu...</p>
          </div>
        ) : cinemas.length === 0 ? (
          <div className="no-cinemas">
            <i className="fas fa-building"></i>
            <p>Không tìm thấy rạp chiếu nào</p>
          </div>
        ) : (
          <div className="cinemas-grid">
            {cinemas.map((cinema) => (
              <div key={cinema.id} className="cinema-card">
                <div className="cinema-header">
                  <h3 className="cinema-name">{cinema.name}</h3>
                  {cinema.city && (
                    <span className="cinema-city">{cinema.city}</span>
                  )}
                </div>
                {cinema.address && (
                  <div className="cinema-info">
                    <i className="fas fa-map-marker-alt"></i>
                    <span>{cinema.address}</span>
                  </div>
                )}
                {cinema.phone && (
                  <div className="cinema-info">
                    <i className="fas fa-phone"></i>
                    <span>{cinema.phone}</span>
                  </div>
                )}
                {cinema.description && (
                  <p className="cinema-description">{cinema.description}</p>
                )}
              </div>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}

export default CinemasPage




