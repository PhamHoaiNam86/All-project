/**
 * Get movie poster URL from various sources
 * @param {Object} movie - Movie object with imdbId, posterUrl
 * @returns {string} Poster URL
 */
export function getMoviePosterUrl(movie) {
  // Nếu có posterUrl trong database, dùng luôn
  if (movie.posterUrl) {
    return movie.posterUrl
  }

  // Nếu có IMDB ID, có thể lấy từ TMDB hoặc OMDB API
  // Tạm thời dùng placeholder đẹp với gradient và tên phim
  if (movie.imdbId || movie.title) {
    const title = (movie.titleVietnamese || movie.title || 'No Image').substring(0, 25)
    // Dùng placeholder với gradient đẹp (màu đỏ CineMax theme)
    return `https://via.placeholder.com/300x450/2d2d2d/e50914?text=${encodeURIComponent(title)}`
  }

  // Fallback: placeholder mặc định
  return `https://via.placeholder.com/300x450/2d2d2d/e50914?text=No+Image`
}

/**
 * Get poster from OMDB API (requires API key)
 * @param {string} imdbId - IMDB ID (e.g., tt1375666)
 * @returns {Promise<string>} Poster URL
 */
export async function getPosterFromOMDB(imdbId) {
  try {
    // OMDB API - miễn phí nhưng cần API key
    // Có thể dùng: http://www.omdbapi.com/?i=${imdbId}&apikey=YOUR_KEY
    // Hoặc dùng TMDB API (tốt hơn, miễn phí)
    
    // Tạm thời return null, sẽ implement sau
    return null
  } catch (error) {
    console.error('Error fetching poster from OMDB:', error)
    return null
  }
}

/**
 * Get poster from TMDB API (free, no API key needed for basic usage)
 * @param {string} imdbId - IMDB ID
 * @returns {Promise<string>} Poster URL
 */
export async function getPosterFromTMDB(imdbId) {
  try {
    // TMDB API - có thể lấy poster từ IMDB ID
    // URL format: https://api.themoviedb.org/3/find/{imdb_id}?api_key=...&external_source=imdb_id
    // Poster URL: https://image.tmdb.org/t/p/w500/{poster_path}
    
    // Tạm thời return null, sẽ implement sau
    return null
  } catch (error) {
    console.error('Error fetching poster from TMDB:', error)
    return null
  }
}

/**
 * Get placeholder image with movie title
 * @param {string} title - Movie title
 * @returns {string} Placeholder URL
 */
export function getPlaceholderPoster(title) {
  const encodedTitle = encodeURIComponent(title || 'No Image')
  // Dùng placeholder service với gradient đẹp
  return `https://via.placeholder.com/300x450/2d2d2d/e50914?text=${encodedTitle}`
}

