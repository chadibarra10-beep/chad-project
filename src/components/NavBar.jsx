import React from 'react';

const NavBar = ({ setPage }) => {
  return (
    <nav>
      <button onClick={() => setPage('dashboard')}>Dashboard</button>
      <button onClick={() => setPage('sales')}>Sales</button>
      <button onClick={() => setPage('inventory')}>Inventory</button>
      <button onClick={() => setPage('customers')}>Customers</button>
      <button onClick={() => setPage('reservations')}>Reservations</button>
    </nav>
  );
};

export default NavBar;
