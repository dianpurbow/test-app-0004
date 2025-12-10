import React, { useState } from 'react';
import axios from 'axios';

export default function Login({ setToken , setRole }) {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');

    const handleLogin = async (e) => {
        e.preventDefault();
        try {
            // Tembak API Login Laravel
            const response = await axios.post('http://127.0.0.1:8000/api/login', {
                email: email,
                password: password
            });

            // Ambil token dari respon Laravel
            const token = response.data.access_token;
            const userRole = response.data.user.role;
            // Simpan ke Browser & State
            localStorage.setItem('token', token);
            localStorage.setItem('role', userRole);
            
            setToken(token);
            setRole(userRole);
            
        } catch (error) {
            alert("Login Gagal! Email/Password salah.");
        }
    };

    return (
        <div style={{ maxWidth: '300px', margin: '50px auto', padding: '20px', border: '1px solid #ccc' }}>
            <h2>Silakan Login</h2>
            <form onSubmit={handleLogin}>
                <input type="email" placeholder="Email" value={email} onChange={(e) => setEmail(e.target.value)} required style={{ display: 'block', width: '100%', marginBottom: '10px' }} />
                <input type="password" placeholder="Password" value={password} onChange={(e) => setPassword(e.target.value)} required style={{ display: 'block', width: '100%', marginBottom: '10px' }} />
                <button type="submit" style={{ width: '100%' }}>Masuk</button>
            </form>
        </div>
    );
}