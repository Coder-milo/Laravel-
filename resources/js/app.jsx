import React from 'react';
import { createRoot } from 'react-dom/client';
import '../css/app.css';
import Products from './pages/Products';

const container = document.getElementById('app');

if (container) {
  createRoot(container).render(<Products />);
}
