import { createContext, useState, useEffect } from "react";
import axios from "axios";


export const ReceptContext = createContext();

export const ReceptProvider = ({ children }) => {
  const [receptek, setReceptek] = useState([]);
  const [kategoriak, setKategoriak] = useState([]);
  const [kivalasztott, setKivalasztott] = useState(null);
  const [kategoriaFilter, setKategoriaFilter] = useState("");

  useEffect(() => {
    axios.get("http://127.0.0.1:8000/api/receptek")
      .then(res => setReceptek(res.data))
      .catch(err => console.log(err));

    axios.get("http://127.0.0.1:8000/api/kategoriak")
      .then(res => setKategoriak(res.data))
      .catch(err => console.log(err));
  }, []);

  return (
    <ReceptContext.Provider value={{
      receptek,
      kategoriak,
      kivalasztott,
      setKivalasztott,
      kategoriaFilter,
      setKategoriaFilter
    }}>
      {children}
    </ReceptContext.Provider>
  );
};