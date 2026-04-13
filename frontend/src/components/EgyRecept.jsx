import { useContext } from "react";
import { ReceptContext } from "../context/ReceptContext";

function EgyRecept() {
  const { kivalasztott } = useContext(ReceptContext);

  if (!kivalasztott) {
    return <p>Kattints egy receptre a részletekhez!</p>;
  }

  return (
    <div className="card mt-4">
      <div className="card-body">
        <h2>{kivalasztott.nev}</h2>

        {kivalasztott.kep_eleresi_ut && (
          <img
            src={kivalasztott.kep_eleresi_ut}
            alt=""
            className="img-fluid mb-3"
            style={{ maxWidth: "300px" }}
          />
        )}

        <p>{kivalasztott.leiras}</p>
      </div>
    </div>
  );
}

export default EgyRecept;