import { useState, useEffect } from 'react'
import { Link } from 'react-router-dom'
import { moviesApi } from '../services/api'
import { getMoviePosterUrl } from '../utils/imageUtils'
import './HomePage.css'

function HomePage() {
  const [currentSlide, setCurrentSlide] = useState(0)
  const [movies, setMovies] = useState([])
  const [loading, setLoading] = useState(true)

  const slides = [
    {
      title: 'Trải Nghiệm Điện Ảnh Đỉnh Cao',
      subtitle: 'Khám phá thế giới điện ảnh với những bộ phim bom tấn mới nhất',
      image: 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2050&q=80',
      features: [
        'Phim mới cập nhật hàng tuần',
        'Ghế ngồi êm ái, view đẹp',
        'Đặt vé online dễ dàng'
      ],
      buttons: [
        { text: 'Đặt Vé Ngay', link: '/phim', primary: true },
        { text: 'Xem Lịch Chiếu', link: '/lich-chieu', primary: false }
      ]
    },
    {
      title: 'Phim mới mỗi ngày',
      subtitle: 'Cập nhật những bộ phim bom tấn thế giới và Việt Nam',
      image: 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2050&q=80',
      features: [
        'Phim bom tấn thế giới',
        'Phim Việt Nam',
        'Giải thưởng quốc tế'
      ],
      buttons: [
        { text: 'Xem Phim Đang Chiếu', link: '/phim', primary: true },
        { text: 'Phim Sắp Chiếu', link: '/phim', primary: false }
      ]
    },
    {
      title: 'Ưu Đãi Đặc Biệt',
      subtitle: 'Nhiều ưu đãi hấp dẫn cho thành viên',
      image: 'https://images.unsplash.com/photo-1595769816263-9b910be24d5f?ixlib=rb-4.0.3&auto=format&fit=crop&w=2079&q=80',
      features: [
        'Giảm 50% vé các ngày thường',
        'Combo bắp nước giá sốc',
        'Ưu đãi thành viên VIP'
      ],
      buttons: [
        { text: 'Xem Ưu Đãi', link: '/khuyen-mai', primary: true },
        { text: 'Đăng Ký Thành Viên', link: '/tai-khoan', primary: false }
      ]
    },
    {
      title: 'Rạp Chiếu Hiện Đại',
      subtitle: 'Hệ thống rạp chiếu hiện đại với công nghệ tiên tiến',
      image: 'https://images.unsplash.com/photo-1574267432553-4b4628081c31?ixlib=rb-4.0.3&auto=format&fit=crop&w=2031&q=80',
      features: [
        'IMAX & 4DX',
        'Dolby Atmos',
        'Nhiều chi nhánh'
      ],
      buttons: [
        { text: 'Chọn Rạp', link: '/rap-chieu', primary: true },
        { text: 'Xem Hệ Thống Rạp', link: '/rap-chieu', primary: false }
      ]
    }
  ]

  useEffect(() => {
    const fetchMovies = async () => {
      try {
        console.log('Fetching movies...')
        const response = await moviesApi.getByStatus('NOW_SHOWING')
        console.log('Movies response:', response)
        console.log('Movies data:', response.data)
        
        if (response.data && Array.isArray(response.data)) {
          setMovies(response.data.slice(0, 6))
        } else {
          console.warn('No movies data or invalid format')
          setMovies([])
        }
      } catch (error) {
        console.error('Error fetching movies:', error)
        console.error('Error details:', error.response?.data || error.message)
        setMovies([])
        alert('Không thể tải dữ liệu phim. Vui lòng kiểm tra:\n1. Backend đã chạy tại http://localhost:8080/api\n2. Database đã có dữ liệu\n3. CORS đã được cấu hình đúng')
      } finally {
        setLoading(false)
      }
    }
    fetchMovies()
  }, [])

  useEffect(() => {
    const timer = setInterval(() => {
      setCurrentSlide((prev) => (prev + 1) % slides.length)
    }, 5000)
    return () => clearInterval(timer)
  }, [])

  const showSlide = (index) => {
    setCurrentSlide(index)
  }

  return (
    <div className="home-page">
      {/* Hero Section */}
      <section className="hero-section">
        <div className="hero-slider">
          {slides.map((slide, index) => (
            <div
              key={index}
              className={`hero-slide ${index === currentSlide ? 'active' : ''}`}
              style={{ backgroundImage: `url(${slide.image})` }}
            >
              <div className="hero-content">
                <h1 className="hero-title">{slide.title}</h1>
                <p className="hero-subtitle">{slide.subtitle}</p>
                
                <div className="hero-features">
                  {slide.features.map((feature, idx) => (
                    <div key={idx} className="feature">
                      <span className="feature-icon">✓</span>
                      <span>{feature}</span>
                    </div>
                  ))}
                </div>
                
                <div className="hero-buttons">
                  {slide.buttons.map((btn, idx) => (
                    <Link
                      key={idx}
                      to={btn.link}
                      className={`btn btn-hero ${btn.primary ? 'btn-primary' : 'btn-secondary'}`}
                    >
                      {btn.text}
                    </Link>
                  ))}
                </div>
              </div>
            </div>
          ))}
        </div>
        
        <div className="slide-indicators">
          {slides.map((_, index) => (
            <div
              key={index}
              className={`indicator ${index === currentSlide ? 'active' : ''}`}
              onClick={() => showSlide(index)}
            />
          ))}
        </div>
      </section>

      {/* Now Playing Movies Section */}
      <section className="movies-section container">
        <h2 className="section-title">Phim Đang Chiếu</h2>
        {loading ? (
          <div className="loading">
            <div className="spinner"></div>
            <p>Đang tải phim...</p>
          </div>
        ) : movies.length === 0 ? (
          <div className="no-movies">
            <i className="fas fa-film"></i>
            <p>Không có phim nào để hiển thị</p>
            <p className="no-movies-hint">
              Vui lòng kiểm tra:<br/>
              1. Backend đã chạy tại http://localhost:8080/api<br/>
              2. Database đã có dữ liệu<br/>
              3. Mở Console (F12) để xem chi tiết lỗi
            </p>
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
                      // Fallback nếu ảnh không load được
                      e.target.onerror = null
                      e.target.src = `https://via.placeholder.com/300x450/2d2d2d/e50914?text=${encodeURIComponent((movie.titleVietnamese || movie.title || 'No Image').substring(0, 20))}`
                    }}
                  />
                </div>
                <div className="movie-info">
                  <div className="movie-title">{movie.titleVietnamese || movie.title}</div>
                  <div className="movie-meta">
                    <span>{new Date(movie.releaseDate).getFullYear()}</span>
                    {movie.rating && (
                      <span className="rating">★ {movie.rating}</span>
                    )}
                  </div>
                </div>
              </Link>
            ))}
          </div>
        )}
      </section>
    </div>
  )
}

export default HomePage

