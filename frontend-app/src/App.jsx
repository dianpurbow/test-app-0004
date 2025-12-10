import React, { useState } from 'react';
import Login from "./components/Login";
import MahasiswaList from "./components/MahasiswaList";
import MahasiswaCreate from "./components/MahasiswaCreate";
import axios from 'axios';

function App() {
  const [token, setToken] = useState(localStorage.getItem('token'));
  const [role, setRole] = useState(localStorage.getItem('role')); // State Role

  if (token) {
      axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
  }

  const handleLogout = () => {
      localStorage.removeItem('token');
      localStorage.removeItem('role');
      setToken(null);
      setRole(null);
  };

  return (
    <div style={{ fontFamily: 'Arial, sans-serif' }}>
      {!token ? (
        // Kirim setRole ke Login
        <Login setToken={setToken} setRole={setRole} /> 
      ) : (
        <div style={{ padding: '20px' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '20px' }}>
                {/* Judul Berubah sesuai Role */}
                <h1>Portal Akademik ({role === 'admin' ? 'admin' : 'Anda pengunjung mas'})</h1>
                <button onClick={handleLogout} style={{ background: 'red', color: 'white', border: 'none', padding: '10px' }}>Logout</button>
            </div>
            
            {/* HANYA TAMPIL JIKA ADMIN */}
            {role === 'admin' && (
                <>
                    <MahasiswaCreate />
                    <hr />
                </>
            )}
            
            {/* Kirim role ke List agar tombol Edit/Hapus bisa diatur */}
            <MahasiswaList role={role} /> 
        </div>
      )}
    </div>
  );
}

export default App;