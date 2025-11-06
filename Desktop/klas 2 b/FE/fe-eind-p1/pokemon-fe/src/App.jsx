import { BrowserRouter as Router, Routes, Route } from "react-router-dom";
import { PokemonProvider } from "./PokemonContext";
import PokemonListPage from "./PokemonListPage";
import PokemonDetailPage from "./PokemonDetailPage";
import FavoritesPage from "./FavoritesPage";
import TeamsPage from "./TeamsPage";  // ⬅️ voeg dit toe
import Header from "./Header";

function App() {
  return (
    <PokemonProvider>
      <Router>
        <Header />
        <Routes>
          {/* path */}
          <Route path="/" element={<PokemonListPage />} />
          <Route path="/pokemon/:name" element={<PokemonDetailPage />} />
          <Route path="/favorites" element={<FavoritesPage />} />
          <Route path="/teams" element={<TeamsPage />} />
        </Routes>
      </Router>
    </PokemonProvider>
  );
}

export default App;
