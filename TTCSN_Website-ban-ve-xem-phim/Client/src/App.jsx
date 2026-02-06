import { BrowserRouter as Router, Routes, Route } from 'react-router-dom'
import Header from './components/Header'
import Footer from './components/Footer'
import HomePage from './pages/HomePage'
import MoviesPage from './pages/MoviesPage'
import CinemasPage from './pages/CinemasPage'
import PromotionsPage from './pages/PromotionsPage'
import ContactPage from './pages/ContactPage'
import AccountPage from './pages/AccountPage'
import BookingPage from './pages/BookingPage'
import ShowtimesPage from './pages/ShowtimesPage'
import MovieDetailPage from './pages/MovieDetailPage'
import './App.css'

function App() {
  return (
    <Router>
      <div className="app">
        <Header />
        <main className="main-content">
          <Routes>
            <Route path="/" element={<HomePage />} />
            <Route path="/phim" element={<MoviesPage />} />
            <Route path="/phim/:id" element={<MovieDetailPage />} />
            <Route path="/rap-chieu" element={<CinemasPage />} />
            <Route path="/khuyen-mai" element={<PromotionsPage />} />
            <Route path="/lien-he" element={<ContactPage />} />
            <Route path="/tai-khoan" element={<AccountPage />} />
            <Route path="/dat-ve" element={<BookingPage />} />
            <Route path="/lich-chieu" element={<ShowtimesPage />} />
          </Routes>
        </main>
        <Footer />
      </div>
    </Router>
  )
}

export default App




