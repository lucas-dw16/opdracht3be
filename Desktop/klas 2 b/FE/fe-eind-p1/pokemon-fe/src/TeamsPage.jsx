import { useState, useEffect } from "react";
// useState = om data op te slaan die kan veranderenord)
// useEffect = om side-effects uit te voeren

import "./index.css";

function TeamsPage() {
  // Haal teams op uit localStorage of start met een lege lijst
  const [teams, setTeams] = useState(() => {
    const saved = localStorage.getItem("teams");
    return saved ? JSON.parse(saved) : [];
  });

  const [teamName, setTeamName] = useState("");
  const [selectedTeam, setSelectedTeam] = useState("");
  const [pokemonList, setPokemonList] = useState([]); // Alle Pokémon van API
  const [filteredPokemon, setFilteredPokemon] = useState([]); // Gefilterde Pokémon
  const [search, setSearch] = useState(""); // Zoekwoord
  const [page, setPage] = useState(1); // Huidige pagina van Pokémon
  const limit = 20; // Aantal Pokémon per pagina

  // Haal Pokémon op van API als pagina verandert
  useEffect(() => {
    async function fetchPokemons() {
      const offset = (page - 1) * limit; // Bereken welke Pokémon ophalen
      const res = await fetch(
        `https://pokeapi.co/api/v2/pokemon?limit=${limit}&offset=${offset}`
      );
      const data = await res.json();
      setPokemonList(data.results); // pokemon lijst opslaan
      setFilteredPokemon(data.results); // gefilterde lijst opslaan
    }
    fetchPokemons();
  }, [page]);

  // Filter Pokémon op basis van zoekwoord
  useEffect(() => {
    if (!search) {
      setFilteredPokemon(pokemonList); // Geen zoekwoord = toon alles
    } else {
      const filter = pokemonList.filter(
        (p) => p.name.toLowerCase().includes(search.toLowerCase()) // Filter op zoekwoord
      );

      // Sorteer zodat Pokémon die beginnen met zoekwoord eerst komen
      filter.sort((a, b) => {
        if (a.name.startsWith(search.toLowerCase())) return -1;
        if (b.name.startsWith(search.toLowerCase())) return 1;
        return 0;
      });

      setFilteredPokemon(filter); // Sla gefilterde lijst op
    }
  }, [search, pokemonList]);

  // Sla teams op in localStorage wanneer teams veranderen
  useEffect(() => {
    localStorage.setItem("teams", JSON.stringify(teams));
  }, [teams]);

  // Voeg een nieuw team toe
  const addTeam = () => {
    if (!teamName.trim()) return; // Geen lege naam
    if (teams.some((t) => t.name === teamName))
      return alert("Teamnaam bestaat al!");
    setTeams([...teams, { name: teamName, pokemons: [] }]); // Voeg team toe
    setTeamName(""); // Maak input leeg
  };

  // Verwijder een team
  const removeTeam = (name) => {
    setTeams(teams.filter((t) => t.name !== name));
  };

  // Voeg een Pokémon toe aan geselecteerd team
  const addPokemonToTeam = (pokemonName) => {
    if (!selectedTeam) return alert("Selecteer eerst een team!"); // Geen team geselecteerd
    setTeams(
      teams.map((team) => {
        if (
          team.name === selectedTeam &&
          !team.pokemons.includes(pokemonName)
        ) {
          return { ...team, pokemons: [...team.pokemons, pokemonName] }; // Voeg Pokémon toe
        }
        return team; // Anders niks veranderen
      })
    );
  };

  // Verwijder een Pokémon uit een team
  const removePokemonFromTeam = (teamName, pokemon) => {
    setTeams(
      teams.map((team) =>
        team.name === teamName
          ? { ...team, pokemons: team.pokemons.filter((p) => p !== pokemon) } // Filter Pokémon weg
          : team
      )
    );
  };

  return (
    <div className="teams-container">
      <h1>Pokémon Teams</h1>

      {/* Input en knop om nieuw team aan te maken */}
      <div className="team-create">
        <input
          value={teamName}
          onChange={(e) => setTeamName(e.target.value)} // Update teamName bij typen
          placeholder="Nieuwe teamnaam"
        />
        <button onClick={addTeam}>+ Team</button>
      </div>

      {/* Selecteer een team */}
      <div className="team-select">
        <select
          onChange={(e) => setSelectedTeam(e.target.value)}
          value={selectedTeam}
        >
          <option value="">Selecteer team</option>
          {teams.map((team) => (
            <option key={team.name} value={team.name}>
              {team.name}
            </option>
          ))}
        </select>
      </div>

      {/* Pokémon toevoegen */}
      <div className="pokemon-picker">
        <h3>Pokémon toevoegen aan team</h3>
        <input
          type="text"
          value={search}
          onChange={(e) => setSearch(e.target.value)} // Update zoekwoord bij typen
          placeholder="Zoek Pokémon..."
        />

        {/* Lijst van gefilterde Pokémon */}
        <div className="pokemon-list">
          {filteredPokemon.map((p) => (
            <div key={p.name} className="pokemon-item">
              <span>{p.name}</span>
              <button onClick={() => addPokemonToTeam(p.name)}>
                + Toevoegen
              </button>
            </div>
          ))}
        </div>

        {/* pagina navigatie */}
        <div className="pagination">
          <button disabled={page === 1} onClick={() => setPage(page - 1)}>
            ← Vorige
          </button>
          <span>Pagina {page}</span>
          <button onClick={() => setPage(page + 1)}>Volgende →</button>
        </div>
      </div>

      {/* toon teams */}
      {teams.length === 0 ? (
        <p>Geen teams aangemaakt.</p>
      ) : (
        teams.map((team) => (
          <div key={team.name} className="team-card">
            <h3>{team.name}</h3>
            <button onClick={() => removeTeam(team.name)}>
              Team verwijderen
            </button>
            <ul>
              {team.pokemons.length > 0 ? (
                team.pokemons.map((p) => (
                  <li key={p}>
                    <span>{p}</span>
                    <button onClick={() => removePokemonFromTeam(team.name, p)}>
                      ✕
                    </button>
                  </li>
                ))
              ) : (
                <p>Geen Pokémon toegevoegd.</p>
              )}
            </ul>
          </div>
        ))
      )}
    </div>
  );
}

export default TeamsPage;
