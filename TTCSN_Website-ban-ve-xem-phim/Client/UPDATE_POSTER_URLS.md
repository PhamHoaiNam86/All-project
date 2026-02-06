# 🖼️ Cập nhật Poster URLs cho Phim

## 📋 Vấn đề

Database hiện tại có `poster_url = NULL` cho tất cả phim, nên frontend hiển thị placeholder thay vì poster thật.

## ✅ Giải pháp tạm thời

Frontend đã được cập nhật để:
- Hiển thị placeholder đẹp với tên phim khi không có poster
- Màu sắc theo theme CineMax (đỏ #e50914)

## 🎯 Giải pháp lâu dài

### Cách 1: Cập nhật Database với Poster URLs từ TMDB

**Cần:**
- TMDB API key (miễn phí tại https://www.themoviedb.org/settings/api)
- Script để lấy poster từ TMDB dựa trên IMDB ID

**Cách làm:**
1. Lấy TMDB API key
2. Tạo script để query TMDB API với IMDB ID
3. Update database với poster URLs

### Cách 2: Dùng OMDB API (miễn phí, có giới hạn)

**OMDB API:**
- URL: `http://www.omdbapi.com/?i=IMDB_ID&apikey=YOUR_KEY`
- Poster URL: `http://img.omdbapi.com/?i=IMDB_ID&apikey=YOUR_KEY`

**Cách làm:**
1. Đăng ký API key tại http://www.omdbapi.com/apikey.aspx
2. Tạo service để lấy poster từ OMDB
3. Update database hoặc load động

### Cách 3: Upload Poster lên Server

**Cách làm:**
1. Tạo endpoint upload poster trong backend
2. Upload poster files vào thư mục `Backend/uploads/posters/`
3. Lưu URL vào database: `/api/uploads/posters/{filename}.jpg`

## 🔧 Cập nhật Database thủ công

Nếu muốn cập nhật poster URLs thủ công:

```sql
-- Update poster URL cho Inception
UPDATE movies 
SET poster_url = 'https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg' 
WHERE id = 1;

-- Update poster URL cho Interstellar
UPDATE movies 
SET poster_url = 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg' 
WHERE id = 2;

-- Update poster URL cho The Matrix
UPDATE movies 
SET poster_url = 'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg' 
WHERE id = 3;
```

## 🎨 Poster URLs mẫu (TMDB)

Dựa trên IMDB IDs trong database:

| Movie | IMDB ID | TMDB Poster URL |
|-------|---------|----------------|
| Inception | tt1375666 | https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg |
| Interstellar | tt0816692 | https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg |
| The Matrix | tt0133093 | https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg |

## 📝 Script cập nhật poster từ TMDB

Tạo file `Backend/scripts/update-posters.sh`:

```bash
#!/bin/bash

# Cần TMDB API key
TMDB_API_KEY="your_tmdb_api_key_here"

# Function để lấy poster từ TMDB
get_poster_from_tmdb() {
    local imdb_id=$1
    local response=$(curl -s "https://api.themoviedb.org/3/find/${imdb_id}?api_key=${TMDB_API_KEY}&external_source=imdb_id")
    local poster_path=$(echo $response | jq -r '.movie_results[0].poster_path')
    
    if [ "$poster_path" != "null" ] && [ -n "$poster_path" ]; then
        echo "https://image.tmdb.org/t/p/w500${poster_path}"
    else
        echo ""
    fi
}

# Update movies
mysql -u root -p cinemax_db <<EOF
UPDATE movies SET poster_url = 'https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg' WHERE imdb_id = 'tt1375666';
UPDATE movies SET poster_url = 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg' WHERE imdb_id = 'tt0816692';
UPDATE movies SET poster_url = 'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg' WHERE imdb_id = 'tt0133093';
EOF

echo "✅ Poster URLs đã được cập nhật!"
```

## 💡 Lưu ý

1. **TMDB API:** Miễn phí nhưng cần đăng ký API key
2. **OMDB API:** Miễn phí nhưng có giới hạn request
3. **Placeholder:** Đang hoạt động tốt, hiển thị tên phim
4. **CORS:** Cần đảm bảo image server cho phép CORS

## 🚀 Quick Fix

Cập nhật nhanh poster URLs cho 3 phim hiện có:

```bash
mysql -u root -p cinemax_db <<EOF
UPDATE movies SET poster_url = 'https://image.tmdb.org/t/p/w500/9gk7adHYeDvHkCSEqAvQNLV5Uge.jpg' WHERE id = 1;
UPDATE movies SET poster_url = 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg' WHERE id = 2;
UPDATE movies SET poster_url = 'https://image.tmdb.org/t/p/w500/f89U3ADr1oiB1s9GkdPOEpXUk5H.jpg' WHERE id = 3;
EOF
```

Sau đó refresh frontend, poster sẽ hiển thị!




