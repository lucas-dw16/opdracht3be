import { Link } from "react-router-dom"; 
// Klikken op deze link brengt je naar een andere pagina zonder dat de hele browser refresh

import { usePokemon } from "./PokemonContext"; 
// Pokémon-data uit context halen


function PokemonCard({ name, image }) {
  // Haal favorietenlijst en functie om favoriet toe te voegen/verwijderen uit de context
  const { favorites, toggleFavorite } = usePokemon();

  // Check of deze Pokémon in de favorietenlijst zit
  const isFavorite = favorites.includes(name);

  return (
    <div className="card">
      {/* Klikbare afbeelding en naam die naar de detailpagina van deze Pokémon gaan */}
      <Link to={`/pokemon/${name}`}>
        <img src={image} alt={name} /> {/* Toon Pokémon-afbeelding */}
        <h3>{name}</h3> {/* Toon Pokémon-naam */}
      </Link>

    
      <button
        onClick={() => toggleFavorite(name)} 
        className="btn"
      >
        
        {isFavorite ? "★" : "☆"} Favoriet
      </button>
    </div>
  );
}

export default PokemonCard;

