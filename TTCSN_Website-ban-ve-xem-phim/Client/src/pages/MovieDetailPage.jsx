import { useState, useEffect } from 'react'
import { useParams, Link, useNavigate } from 'react-router-dom'
import { moviesApi } from '../services/api'
import { getMoviePosterUrl } from '../utils/imageUtils'
import './MovieDetailPage.css'

function MovieDetailPage() {
  const { id } = useParams()
  const navigate = useNavigate()
  const [movie, setMovie] = useState(null)
  const [loading, setLoading] = useState(true)
  const [showTrailer, setShowTrailer] = useState(false)
  const [trailerVideoId, setTrailerVideoId] = useState(null)

  const closeTrailer = () => {
    setShowTrailer(false)
    setTrailerVideoId(null)
  }

  useEffect(() => {
    fetchMovie()
  }, [id])

  useEffect(() => {
    const handleEscape = (e) => {
      if (e.key === 'Escape') {
        closeTrailer()
      }
    }
    if (showTrailer) {
      document.addEventListener('keydown', handleEscape)
    }
    return () => {
      document.removeEventListener('keydown', handleEscape)
    }
  }, [showTrailer])

  const fetchMovie = async () => {
    setLoading(true)
    try {
      const response = await moviesApi.getById(id)
      setMovie(response.data)
    } catch (error) {
      console.error('Error fetching movie:', error)
    } finally {
      setLoading(false)
    }
  }

  const handleBookTicket = () => {
    navigate(`/dat-ve?movieId=${id}`)
  }

  const extractVideoId = (url) => {
    if (!url) return null
    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/
    const match = url.match(regExp)
    return (match && match[2].length === 11) ? match[2] : null
  }

  const handleOpenTrailer = async () => {
    if (!movie) return
    
    // Nếu có trailerUrl trong movie data
    if (movie.trailerUrl) {
      // Extract video ID từ URL
      const videoId = extractVideoId(movie.trailerUrl)
      if (videoId) {
        setTrailerVideoId(videoId)
        setShowTrailer(true)
        return
      }
    }
    
    // Nếu không có trailerUrl, tìm kiếm trên YouTube (như file HTML cũ)
    try {
      setShowTrailer(true)
      setTrailerVideoId(null) // Set loading state
      
      // YouTube API Key (từ file HTML cũ)
      const YT_API_KEY = 'AIzaSyClS7QXw9qktL4tEQC2qXCBdncSBvzwCP8'
      
      // Tìm trailer với query: "{title} trailer official"
      const searchQuery = encodeURIComponent(`${movie.title || movie.titleVietnamese} trailer official`)
      const url = `https://www.googleapis.com/youtube/v3/search?part=snippet&type=video&maxResults=1&q=${searchQuery}&key=${YT_API_KEY}`
      
      const response = await fetch(url)
      if (!response.ok) {
        throw new Error('YouTube API lỗi')
      }
      
      const data = await response.json()
      const item = data.items && data.items[0]
      
      if (item && item.id && item.id.videoId) {
        const videoId = item.id.videoId
        setTrailerVideoId(videoId)
      } else {
        setTrailerVideoId(null)
        alert('Không tìm thấy trailer trên YouTube.')
        setShowTrailer(false)
      }
    } catch (error) {
      console.error('Error fetching trailer from YouTube:', error)
      setTrailerVideoId(null)
      alert('Lỗi khi tải trailer. Vui lòng thử lại sau.')
      setShowTrailer(false)
    }
  }

  if (loading) {
    return (
      <div className="movie-detail-page">
        <div className="loading">
          <div className="spinner"></div>
          <p>Đang tải thông tin phim...</p>
        </div>
      </div>
    )
  }

  if (!movie) {
    return (
      <div className="movie-detail-page">
        <div className="no-movie">
          <i className="fas fa-film"></i>
          <p>Không tìm thấy phim</p>
          <Link to="/phim" className="btn btn-primary">Quay lại danh sách phim</Link>
        </div>
      </div>
    )
  }

  return (
    <div className="movie-detail-page">
      <div className="container">
        <header className="detail-header">
          <Link to="/" className="logo">
            <i className="fas fa-film"></i><span>CINEMAX</span>
          </Link>
          <Link to="/phim" className="back-link">
            <i className="fas fa-arrow-left"></i> Quay lại danh sách phim
          </Link>
        </header>

        <div className="detail-card">
          <img 
            className="poster"
            src={getMoviePosterUrl(movie)} 
            alt={movie.titleVietnamese || movie.title}
            onError={(e) => {
              e.target.onerror = null
              e.target.src = `https://via.placeholder.com/500x750/1a2a3a/ffffff?text=No+Image`
            }}
          />
          
          <div className="info">
            <div>
              <div className="title">
                {movie.titleVietnamese || movie.title}
                {movie.releaseDate && ` (${new Date(movie.releaseDate).getFullYear()})`}
              </div>
              <div className="meta">
                {movie.rating && (
                  <span className="tag">IMDb: {movie.rating}</span>
                )}
                {movie.duration && (
                  <span className="tag">{movie.duration} phút</span>
                )}
                {movie.genre && (
                  <span className="tag">{movie.genre.split(',')[0].trim()}</span>
                )}
              </div>
            </div>

            <div className="info-row">
              {/* Hiển thị các tag bổ sung như Language, Country, Awards nếu có */}
              {/* Tạm thời hiển thị genre tags */}
              {movie.genre && movie.genre.split(',').map((g, idx) => (
                <div key={idx} className="tag">{g.trim()}</div>
              ))}
            </div>

            {movie.description && (
              <div className="overview">
                {movie.description}
              </div>
            )}

            <div className="info-row">
              {movie.director && (
                <div className="tag">Đạo diễn: {movie.director}</div>
              )}
              {movie.actors && (
                <div className="tag">Diễn viên: {movie.actors}</div>
              )}
              {movie.genre && (
                <div className="tag">Thể loại: {movie.genre}</div>
              )}
            </div>

            <div className="actions">
              <button onClick={handleBookTicket} className="btn">
                Đặt vé
              </button>
              <button onClick={handleOpenTrailer} className="btn secondary">
                Xem trailer
              </button>
            </div>
          </div>
        </div>
      </div>

      {showTrailer && (
        <div 
          className="trailer-modal" 
          onClick={(e) => {
            if (e.target.className === 'trailer-modal') {
              closeTrailer()
            }
          }}
          role="dialog"
          aria-hidden="false"
        >
          <div className="trailer-wrapper">
            <button 
              className="trailer-close" 
              aria-label="Đóng trailer" 
              onClick={closeTrailer}
            >
              ✕
            </button>
            <div className="trailer-container">
              {trailerVideoId ? (
                <iframe 
                  src={`https://www.youtube.com/embed/${trailerVideoId}?autoplay=1&rel=0`}
                  frameBorder="0"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowFullScreen
                  title="Trailer"
                ></iframe>
              ) : (
                <div style={{ 
                  position: 'absolute',
                  left: 0,
                  top: 0,
                  width: '100%',
                  height: '100%',
                  display: 'flex',
                  flexDirection: 'column',
                  alignItems: 'center',
                  justifyContent: 'center',
                  color: 'white',
                  background: '#000'
                }}>
                  <div className="spinner"></div>
                  <p style={{ marginTop: '1rem' }}>Đang tải trailer...</p>
                </div>
              )}
            </div>
          </div>
        </div>
      )}
    </div>
  )
}

export default MovieDetailPage

