import React from 'react'
import ReactDOM from 'react-dom/client'
import App from './App.jsx'
import 'bootstrap/dist/css/bootstrap.min.css'
import { ReceptProvider } from './context/ReceptContext.jsx'


ReactDOM.createRoot(document.getElementById('root')).render(
  <ReceptProvider>
    <App />
  </ReceptProvider>
)