import React, { useState } from 'react';
import axios from 'axios';

export default function MahasiswaCreate() {
    const [nim, setNim] = useState('');
    const [nama, setNama] = useState('');
    const [fakultas, setFakultas] = useState('');

    const handleSubmit = async (e) => {
        e.preventDefault();
        try {
            await axios.post('http://127.0.0.1:8000/api/mahasiswa', {
                nim: nim,
                nama: nama,
                fakultas: fakultas
            });
            alert('Data Berhasil Disimpan!');
            window.location.reload();
        } catch (error) {
            console.error(error);
            alert('Gagal simpan! Cek validasi NIM.');
        }
    };

    return (
        <div style={{ marginBottom: '20px', padding: '20px', border: '1px solid #ddd', borderRadius: '8px' }}>
            <h3>Tambah Mahasiswa</h3>
            <form onSubmit={handleSubmit} style={{ display: 'flex', gap: '10px' }}>
                <input 
                    type="text" placeholder="NIM" value={nim} onChange={(e) => setNim(e.target.value)} 
                    required style={{ padding: '8px' }}
                />
                <input 
                    type="text" placeholder="Nama" value={nama} onChange={(e) => setNama(e.target.value)} 
                    required style={{ padding: '8px' }}
                />
                <input 
                    type="text" placeholder="Fakultas" value={fakultas} onChange={(e) => setFakultas(e.target.value)} 
                    required style={{ padding: '8px' }}
                />
                <button type="submit" style={{ padding: '8px 15px', background: 'green', color: 'white', border: 'none', cursor: 'pointer' }}>
                    Simpan
                </button>
            </form>
        </div>
    );
}