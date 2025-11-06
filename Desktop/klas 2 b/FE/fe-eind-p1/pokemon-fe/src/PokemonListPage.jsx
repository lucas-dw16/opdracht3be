import React, { useEffect } from "react";
// data ophalen

import { usePokemon } from "./PokemonContext";

import PokemonCard from "./PokemonCard";

export default function PokemonListPage() {

  const { pokemonList, setPokemonList } = usePokemon();

  // useEffect wordt uitgevoerd wnr de component wordt geladen
  useEffect(() => {
    async function load() {
      // 150 Pokemon op halen van de pokeapi
      const res = await fetch("https://pokeapi.co/api/v2/pokemon?limit=150");
      const data = await res.json();

      setPokemonList(data.results); 
    }
    load();
  }, [setPokemonList]); // Alleen opnieuw uitvoeren als setPokemonList verandert

  if (!pokemonList.length) return <p>Laden...</p>;

  return (
    <div>
      
      <h2 className="PokemonLijst">Pokémon Lijst</h2>

      <div className="pokemon-grid">
        {pokemonList.map((p) => {
          // Haal het ID uit de URL van de Pokemon
          const id = p.url.split("/").filter(Boolean).pop();

          //de link naar het Pokemon afbeelding
          const img = `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/${id}.png`;

          // Render een PokemonCard voor elke Pokemon
          return <PokemonCard key={p.name} name={p.name} image={img} />;
        })}
      </div>
    </div>
  );
}
