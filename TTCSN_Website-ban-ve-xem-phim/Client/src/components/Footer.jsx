import { Link } from 'react-router-dom'
import './Footer.css'

function Footer() {
  return (
    <footer className="footer">
      <div className="footer-content">
        <div className="footer-links">
          <Link to="/gioi-thieu">Giới thiệu</Link>
          <Link to="/dieu-khoan">Điều khoản sử dụng</Link>
          <Link to="/bao-mat">Chính sách bảo mật</Link>
          <Link to="/cau-hoi">Câu hỏi thường gặp</Link>
          <Link to="/lien-he">Liên hệ</Link>
        </div>
        <p className="copyright">© 2023 CineMax. Tất cả các quyền được bảo lưu.</p>
      </div>
    </footer>
  )
}

export default Footer




