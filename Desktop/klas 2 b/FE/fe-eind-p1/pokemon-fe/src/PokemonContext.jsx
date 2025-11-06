import { createContext, useContext, useState } from "react";


const PokemonContext = createContext(); 
// Pokémon-data in doen

// levert de data aan
export function PokemonProvider({ children }) {
  // Lijst met alle Pokémon
  const [pokemonList, setPokemonList] = useState([]); 

  // Lijst met favorieten
  const [favorites, setFavorites] = useState([]); 

  // Functie om een Pokémon toe te voegen of te verwijderen uit favorieten
  function toggleFavorite(name) {
    setFavorites((prev) =>
      prev.includes(name)      // Als de Pokémon al in favorieten zit
        ? prev.filter((n) => n !== name) // Verwijder hem
        : [...prev, name]      // Anders voeg hem toe
    );
  }

 
  return (
    <PokemonContext.Provider
      value={{ 
        pokemonList,       
        setPokemonList, // functie om de lijst bij te werken
        favorites,         
        toggleFavorite     
      }}
    >
      {children} {/* alles wat binnen de Provider staat kan deze data gebruiken */}
    </PokemonContext.Provider>
  );
}


export const usePokemon = () => useContext(PokemonContext); 
// je kan gewoon usePokemon() gebruiken
