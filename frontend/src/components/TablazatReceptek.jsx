import { useContext } from "react";
import { ReceptContext } from "../context/ReceptContext";
import SorRecept from "./SorRecept";

function TablazatReceptek() {
  const { receptek, kategoriaFilter } = useContext(ReceptContext);

  const szurtReceptek = receptek.filter(r =>
    kategoriaFilter === "" || r.kat_id == kategoriaFilter
  );

  return (
    <table className="table table-striped">
      <thead>
        <tr>
          <th>Név</th>
          <th>Kategória</th>
        </tr>
      </thead>
      <tbody>
        {szurtReceptek.map(r => (
          <SorRecept key={r.id} recept={r} />
        ))}
      </tbody>
    </table>
  );
}

export default TablazatReceptek;