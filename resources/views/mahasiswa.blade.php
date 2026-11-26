<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa - Laravel RESTful API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Manajemen Data Mahasiswa</h2>
        <span id="api-status" class="badge bg-secondary">Mengecek API...</span>
    </div>

    <div id="alert-box"></div>

    <div class="row g-4">
        <!-- Form Create / Update -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header fw-bold" id="form-title">Tambah Mahasiswa</div>
                <div class="card-body">
                    <form id="mahasiswa-form">
                        <input type="hidden" id="mahasiswa-id">
                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input type="text" id="nim" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input type="text" id="jurusan" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Angkatan (Tahun)</label>
                            <input type="number" id="angkatan" class="form-control" min="1990" max="2030" placeholder="Contoh: 2024" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100" id="btn-submit">Simpan</button>
                            <button type="button" class="btn btn-outline-secondary d-none" id="btn-cancel">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Read / Update / Delete -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">Daftar Mahasiswa</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Angkatan</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="mahasiswa-tbody">
                            <tr><td colspan="6" class="text-center">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const API_URL = '/api/mahasiswa';

function showAlert(message, type = 'success') {
    document.getElementById('alert-box').innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
}

// 1. Cek kesehatan API & ambil data (READ)
async function loadMahasiswa() {
    const statusBadge = document.getElementById('api-status');
    const tbody = document.getElementById('mahasiswa-tbody');

    try {
        const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error('Gagal terhubung ke API');

        statusBadge.className = 'badge bg-success';
        statusBadge.textContent = 'API Aktif (200 OK)';

        const result = await res.json();
        const rows = result.data || [];

        if (rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada data mahasiswa.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map((m, idx) => `
            <tr>
                <td>${idx + 1}</td>
                <td>${m.nim}</td>
                <td>${m.nama}</td>
                <td>${m.jurusan}</td>
                <td>${m.angkatan}</td>
                <td>
                    <button class="btn btn-sm btn-warning" onclick="editMahasiswa(${m.id})">Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteMahasiswa(${m.id})">Hapus</button>
                </td>
            </tr>
        `).join('');
    } catch (err) {
        statusBadge.className = 'badge bg-danger';
        statusBadge.textContent = 'API Bermasalah';
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger">${err.message}</td></tr>`;
    }
}

// 2. Create & Update (POST / PUT)
document.getElementById('mahasiswa-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const id = document.getElementById('mahasiswa-id').value;
    const payload = {
        nim: document.getElementById('nim').value.trim(),
        nama: document.getElementById('nama').value.trim(),
        jurusan: document.getElementById('jurusan').value.trim(),
        angkatan: parseInt(document.getElementById('angkatan').value, 10),
    };

    const url = id ? `${API_URL}/${id}` : API_URL;
    const method = id ? 'PUT' : 'POST';

    const res = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    });

    const data = await res.json();
    if (!res.ok) {
        const errors = data.errors ? Object.values(data.errors).flat().join(', ') : data.message;
        showAlert(errors || 'Validasi gagal', 'danger');
        return;
    }

    showAlert(data.message || 'Berhasil disimpan', 'success');
    resetForm();
    loadMahasiswa();
});

// Isi form untuk Update (GET by ID)
async function editMahasiswa(id) {
    const res = await fetch(`${API_URL}/${id}`, { headers: { 'Accept': 'application/json' } });
    const result = await res.json();
    if (!res.ok) return showAlert(result.message || 'Data tidak ditemukan', 'danger');

    const m = result.data;
    document.getElementById('mahasiswa-id').value = m.id;
    document.getElementById('nim').value = m.nim;
    document.getElementById('nama').value = m.nama;
    document.getElementById('jurusan').value = m.jurusan;
    document.getElementById('angkatan').value = m.angkatan;

    document.getElementById('form-title').textContent = `Edit Mahasiswa #${m.id}`;
    document.getElementById('btn-submit').textContent = 'Update';
    document.getElementById('btn-cancel').classList.remove('d-none');
}

// 3. Delete (DELETE)
async function deleteMahasiswa(id) {
    if (!confirm('Yakin ingin menghapus data ini?')) return;

    const res = await fetch(`${API_URL}/${id}`, {
        method: 'DELETE',
        headers: { 'Accept': 'application/json' }
    });
    const data = await res.json();

    if (!res.ok) return showAlert(data.message || 'Gagal menghapus data', 'danger');

    showAlert(data.message || 'Data berhasil dihapus', 'success');
    loadMahasiswa();
}

function resetForm() {
    document.getElementById('mahasiswa-form').reset();
    document.getElementById('mahasiswa-id').value = '';
    document.getElementById('form-title').textContent = 'Tambah Mahasiswa';
    document.getElementById('btn-submit').textContent = 'Simpan';
    document.getElementById('btn-cancel').classList.add('d-none');
}

document.getElementById('btn-cancel').addEventListener('click', resetForm);

loadMahasiswa();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>