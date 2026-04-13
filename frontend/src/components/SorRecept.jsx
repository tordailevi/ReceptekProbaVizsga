import { useContext } from "react";
import { ReceptContext } from "../context/ReceptContext";

function SorRecept({ recept }) {
  const { setKivalasztott } = useContext(ReceptContext);

  return (
    <tr
      style={{ cursor: "pointer" }}
      onClick={() => setKivalasztott(recept)}
    >
      <td>{recept.nev}</td>
      <td>{recept.kategoria.nev}</td>
    </tr>
  );
}

export default SorRecept;