import { NavLink } from "react-router-dom"; // NavLink = link die kan zien of je op deze pagina zit
// Het helpt je meerdere “pagina’s” te maken zonder dat de browser echt opnieuw laadt

function Navigation() {
  return (

    // je gebruikt isActive om de link een andere CSS-class te geven als hij actief is
    <nav className="navigation">
      <NavLink 
        to="/" 
        className={({ isActive }) => (isActive ? "home-favorieten active-link" : "home-favorieten")}
      >
        Home
      </NavLink>
      {" | "}
      <NavLink 
        to="/pokemon/pikachu" 
        className={({ isActive }) => (isActive ? "detail active-link" : "detail")} 
      >
        Voorbeeld Detail
      </NavLink>
      {" | "}
      <NavLink 
        to="/favorites" 
        className={({ isActive }) => (isActive ? "home-favorieten active-link" : "home-favorieten")}
      >
        Favorieten
      </NavLink>
      {" | "}
      <NavLink 
        to="/teams" 
        className={({ isActive }) => (isActive ? "detail active-link" : "detail")}
      >
        Teams
      </NavLink>
    </nav>
  );
}

export default Navigation
