import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { moviesApi } from '../services/api'
import { getMoviePosterUrl } from '../utils/imageUtils'
import './MoviesPage.css'

function MoviesPage() {
  const [movies, setMovies] = useState([])
  const [loading, setLoading] = useState(true)
  const [filter, setFilter] = useState('all') // all, NOW_SHOWING, COMING_SOON
  const [searchKeyword, setSearchKeyword] = useState('')

  useEffect(() => {
    fetchMovies()
  }, [filter])

  const fetchMovies = async () => {
    setLoading(true)
    try {
      console.log('Fetching movies with filter:', filter)
      let response
      if (filter === 'all') {
        response = await moviesApi.getAll()
      } else {
        response = await moviesApi.getByStatus(filter)
      }
      console.log('Movies response:', response)
      console.log('Movies data:', response.data)
      
      if (response.data && Array.isArray(response.data)) {
        setMovies(response.data)
      } else {
        console.warn('No movies data or invalid format')
        setMovies([])
      }
    } catch (error) {
      console.error('Error fetching movies:', error)
      console.error('Error details:', error.response?.data || error.message)
      setMovies([])
      alert('Không thể tải dữ liệu phim. Vui lòng kiểm tra backend và database.')
    } finally {
      setLoading(false)
    }
  }

  const handleSearch = async () => {
    if (!searchKeyword.trim()) {
      fetchMovies()
      return
    }

    setLoading(true)
    try {
      console.log('Searching movies with keyword:', searchKeyword)
      const response = await moviesApi.search(searchKeyword)
      console.log('Search response:', response)
      
      if (response.data && Array.isArray(response.data)) {
        setMovies(response.data)
      } else {
        setMovies([])
      }
    } catch (error) {
      console.error('Error searching movies:', error)
      console.error('Error details:', error.response?.data || error.message)
      setMovies([])
    } finally {
      setLoading(false)
    }
  }

  const handleKeyPress = (e) => {
    if (e.key === 'Enter') {
      handleSearch()
    }
  }

  return (
    <div className="movies-page">
      <div className="container">
        <div className="page-header">
          <h1 className="page-title">Danh Sách Phim</h1>
          
          <div className="search-bar">
            <input
              type="text"
              placeholder="Tìm kiếm phim..."
              value={searchKeyword}
              onChange={(e) => setSearchKeyword(e.target.value)}
              onKeyPress={handleKeyPress}
              className="search-input"
            />
            <button onClick={handleSearch} className="btn btn-primary">
              <i className="fas fa-search"></i> Tìm Kiếm
            </button>
          </div>

          <div className="filter-tabs">
            <button
              className={`filter-tab ${filter === 'all' ? 'active' : ''}`}
              onClick={() => setFilter('all')}
            >
              Tất Cả
            </button>
            <button
              className={`filter-tab ${filter === 'NOW_SHOWING' ? 'active' : ''}`}
              onClick={() => setFilter('NOW_SHOWING')}
            >
              Đang Chiếu
            </button>
            <button
              className={`filter-tab ${filter === 'COMING_SOON' ? 'active' : ''}`}
              onClick={() => setFilter('COMING_SOON')}
            >
              Sắp Chiếu
            </button>
          </div>
        </div>

        {loading ? (
          <div className="loading">
            <div className="spinner"></div>
            <p>Đang tải phim...</p>
          </div>
        ) : movies.length === 0 ? (
          <div className="no-movies">
            <i className="fas fa-film"></i>
            <p>Không tìm thấy phim nào</p>
          </div>
        ) : (
          <div className="movie-grid">
            {movies.map((movie) => (
              <Link
                key={movie.id}
                to={`/phim/${movie.id}`}
                className="movie-card"
              >
                <div className="movie-poster">
                  <img 
                    src={getMoviePosterUrl(movie)} 
                    alt={movie.titleVietnamese || movie.title}
                    onError={(e) => {
                      e.target.onerror = null
                      e.target.src = `https://via.placeholder.com/300x450/2d2d2d/e50914?text=${encodeURIComponent((movie.titleVietnamese || movie.title || 'No Image').substring(0, 20))}`
                    }}
                  />
                  {movie.status === 'NOW_SHOWING' && (
                    <span className="status-badge now-showing">Đang Chiếu</span>
                  )}
                  {movie.status === 'COMING_SOON' && (
                    <span className="status-badge coming-soon">Sắp Chiếu</span>
                  )}
                </div>
                <div className="movie-info">
                  <div className="movie-title">{movie.titleVietnamese || movie.title}</div>
                  <div className="movie-description">
                    {movie.description && movie.description.length > 100
                      ? movie.description.substring(0, 100) + '...'
                      : movie.description}
                  </div>
                  <div className="movie-meta">
                    <div className="meta-item">
                      <i className="fas fa-calendar"></i>
                      <span>{new Date(movie.releaseDate).toLocaleDateString('vi-VN')}</span>
                    </div>
                    <div className="meta-item">
                      <i className="fas fa-clock"></i>
                      <span>{movie.duration} phút</span>
                    </div>
                    {movie.rating && (
                      <div className="meta-item">
                        <i className="fas fa-star"></i>
                        <span>{movie.rating}</span>
                      </div>
                    )}
                  </div>
                  <div className="movie-price">
                    {movie.price && (
                      <span className="price">Từ {movie.price.toLocaleString('vi-VN')}đ</span>
                    )}
                  </div>
                </div>
              </Link>
            ))}
          </div>
        )}
      </div>
    </div>
  )
}

export default MoviesPage

