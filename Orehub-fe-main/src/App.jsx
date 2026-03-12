import {useEffect } from 'react'
import './App.css'
import './assets/css/main.css';
import './assets/css/responsive.css';
import AOS from 'aos';
import 'aos/dist/aos.css';
import { BrowserRouter } from 'react-router-dom';
import AppRoutes from './components/AppRoutes';

function App() {
  useEffect(() => {
    AOS.init({
      duration: 1000, // optional
      once: true,     // optional: animation only once
    });
  }, []);



  return (
    <BrowserRouter>
      <AppRoutes />
    </BrowserRouter>
  );
};

export default App;
