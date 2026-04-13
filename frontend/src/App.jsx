import KategoriaSelect from "./components/KategoriaSelect";
import TablazatReceptek from "./components/TablazatReceptek";
import EgyRecept from "./components/EgyRecept";
import { ReceptProvider } from "./context/ReceptContext";
import './App.css'

function App() {
  return (
    <div className="container mt-4">
      <h1 className="mb-3">Receptek</h1>

      <ReceptProvider>
        <KategoriaSelect />
        <TablazatReceptek />
        <EgyRecept />
      </ReceptProvider>
    </div>
  );
}

export default App;