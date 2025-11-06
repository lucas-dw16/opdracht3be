import React, { useEffect, useState } from "react";

import { useParams, useNavigate } from "react-router-dom";

import { usePokemon } from "./PokemonContext";

export default function PokemonDetailPage() {
  const { name } = useParams(); 

  const navigate = useNavigate(); 

  const { pokemonList } = usePokemon(); 

  const [pokemon, setPokemon] = useState(null); 
  // State om de gedetailleerde info van deze Pokémon op te slaan

  const [loading, setLoading] = useState(true); 

  // useEffect wordt uitgevoerd zodra de component wordt geladen of 'name' verandert
  useEffect(() => {
    async function load() {
      setLoading(true);

      // Haal de data op van de PokeAPI voor deze Pokémon
      const res = await fetch(`https://pokeapi.co/api/v2/pokemon/${name}`);
      const data = await res.json();

      // Sla de relevante gegevens op in state
      setPokemon({
        name: data.name,
        sprite: data.sprites.front_default,
        types: data.types.map((t) => t.type.name),
        weight: data.weight,
        abilities: data.abilities.map((a) => a.ability.name),
      });

      setLoading(false); 
    }
    load();
  }, [name]); 


  if (loading) return <div>Laden…</div>;

  if (!pokemon) return <div>Niet gevonden</div>;

  // Vind de index van deze Pokémon in de lijst
  const index = pokemonList.findIndex((p) => p.name === name);

  // vorige Pokémon
  const prev = index > 0 ? pokemonList[index - 1].name : null;

  // volgende Pokémon
  const next = index < pokemonList.length - 1 ? pokemonList[index + 1].name : null;

  return (
    <div className="PokemonInfo">
      <h2>{pokemon.name}</h2>
      <img src={pokemon.sprite} alt={pokemon.name} />
      <p>Types: {pokemon.types.join(", ")}</p>
      <p>Gewicht: {pokemon.weight / 10} kg</p>
      <p>Abilities: {pokemon.abilities.join(", ")}</p>

      <div className="detail-buttons">
        {prev && (
          <button className="btn" onClick={() => navigate(`/pokemon/${prev}`)}>
            ← Vorige
          </button>
        )}
        {next && (
          <button className="btn" onClick={() => navigate(`/pokemon/${next}`)}>
            Volgende →
          </button>
        )}
      </div>

      <button className="btn home-btn" onClick={() => navigate("/")}>
        Terug naar lijst
      </button>
    </div>
  );
}
