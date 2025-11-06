import React from "react"; 
import { usePokemon } from "./PokemonContext"; 
import PokemonCard from "./PokemonCard"; 

export default function FavoritesPage() {
  // Haal de lijst van alle Pokémon en de favorieten uit de context
  const { pokemonList, favorites } = usePokemon();

  // Filter de Pokémon die favoriet zijn
  const favoritePokemons = pokemonList.filter(p => favorites.includes(p.name));

  // Geen favoriteten = tekst
  if (favoritePokemons.length === 0) 
    return <p className="favorite-text">Je hebt nog geen favorieten toegevoegd!</p>;

  // Als er wel favorieten zijn, toon de pagina
  return (
    <div>
      
      <h2 className="PokemonLijst">Favoriete Pokémon</h2>

      
      <div className="pokemon-grid">
        {favoritePokemons.map(p => {
          // Haal het ID van de Pokémon uit de URL (voor afbeelding)
          const id = p.url.split("/").filter(Boolean).pop();

          // URL van de Pokémon-afbeelding
          const img = `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/${id}.png`;

          // Toon één Pokémon-kaart per favoriet
          return <PokemonCard key={p.name} name={p.name} image={img} />;
        })}
      </div>
    </div>
  );
}
