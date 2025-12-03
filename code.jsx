import { useState } from 'react';
import NavBar from './components/NavBar';
import Dashboard from './pages/Dashboard';
import Sales from './pages/Sales';
import Inventory from './pages/Inventory';
import Customers from './pages/Customers';
import Reservations from './pages/Reservations';

function App() {
  const [page, setPage] = useState('dashboard');

  const renderPage = () => {
    switch (page) {
      case 'dashboard': return <Dashboard />;
      case 'sales': return <Sales />;
      case 'inventory': return <Inventory />;
      case 'customers': return <Customers />;
      case 'reservations': return <Reservations />;
      default: return <Dashboard />;
    }
  };

  return (
    <div>
      <NavBar setPage={setPage} />
      {renderPage()}
    </div>
  );
}

export default App;
     