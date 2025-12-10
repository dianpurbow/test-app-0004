import React, { useState, useEffect } from 'react';
import axios from 'axios';

export default function MahasiswaList({ role }) { // Menerima props 'role' dari App.jsx
    const [mahasiswa, setMahasiswa] = useState([]);

    // 1. Fungsi Ambil Data (Dipisah agar bisa dipanggil ulang)
    const fetchData = async () => {
        try {
            // URL API Laravel
            const response = await axios.get('http://127.0.0.1:8000/api/mahasiswa');
            setMahasiswa(response.data.data); 
        } catch (error) {
            console.error("Error fetching data:", error);
        }
    };

    // 2. Jalankan saat komponen pertama kali dimuat
    useEffect(() => {
        fetchData();
    }, []);

    // 3. Fungsi Hapus Data
    const handleDelete = async (id) => {
        if (confirm("Yakin ingin menghapus data ini?")) {
            try {
                await axios.delete(`http://127.0.0.1:8000/api/mahasiswa/${id}`);
                alert("Data berhasil dihapus!");
                fetchData(); // Refresh tabel otomatis
            } catch (error) {
                console.error("Gagal menghapus:", error);
                alert("Gagal menghapus data.");
            }
        }
    };

    // 4. Fungsi Edit Data (Menggunakan Prompt sederhana)
    const handleEdit = async (mhs) => {
        const namaBaru = prompt("Ubah Nama:", mhs.nama);
        const fakultasBaru = prompt("Ubah Fakultas:", mhs.fakultas);
        
        if (namaBaru && fakultasBaru) {
            try {
                await axios.put(`http://127.0.0.1:8000/api/mahasiswa/${mhs.id}`, {
                    nim: mhs.nim, // NIM biarkan tetap (biasanya primary key bisnis)
                    nama: namaBaru,
                    fakultas: fakultasBaru
                });
                alert("Data berhasil diupdate!");
                fetchData(); // Refresh tabel otomatis
            } catch (error) {
                console.error("Gagal update:", error);
                alert("Gagal update data.");
            }
        }
    };

    return (
        <div style={{ marginTop: '20px' }}>
            <h2>Daftar Mahasiswa</h2>
            <table border="1" cellPadding="10" style={{ width: '100%', borderCollapse: 'collapse', textAlign: 'left' }}>
                <thead>
                    <tr style={{ background: '#f4f4f4' }}>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Fakultas</th>
                        {/* Kolom Aksi Hanya Muncul Jika Admin */}
                        {role === 'admin' && <th>Aksi</th>}
                    </tr>
                </thead>
                <tbody>
                    {mahasiswa.length > 0 ? (
                        mahasiswa.map((mhs) => (
                            <tr key={mhs.id}>
                                <td>{mhs.nim}</td>
                                <td>{mhs.nama}</td>
                                <td>{mhs.fakultas}</td>
                                
                                {/* Tombol Aksi Hanya Muncul Jika Admin */}
                                {role === 'admin' && (
                                    <td>
                                        <button 
                                            onClick={() => handleEdit(mhs)} 
                                            style={{ marginRight: '5px', background: 'orange', color: 'white', border: 'none', padding: '5px 10px', cursor: 'pointer', borderRadius: '4px' }}>
                                            Edit
                                        </button>
                                        <button 
                                            onClick={() => handleDelete(mhs.id)} 
                                            style={{ background: 'red', color: 'white', border: 'none', padding: '5px 10px', cursor: 'pointer', borderRadius: '4px' }}>
                                            Hapus
                                        </button>
                                    </td>
                                )}
                            </tr>
                        ))
                    ) : (
                        <tr>
                            <td colSpan={role === 'admin' ? 4 : 3} align="center">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    )}
                </tbody>
            </table>
        </div>
    );
}