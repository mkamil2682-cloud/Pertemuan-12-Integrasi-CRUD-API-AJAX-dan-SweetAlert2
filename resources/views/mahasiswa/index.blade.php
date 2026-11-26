<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa - AJAX & Laravel RESTful API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Manajemen Data Mahasiswa</h2>
            <small class="text-muted">Integrasi CRUD Frontend dengan RESTful API Laravel (AJAX + Bootstrap + SweetAlert2)</small>
        </div>
        <span id="api-status" class="badge bg-secondary">Memeriksa API...</span>
    </div>

    <div class="row g-4">
        <!-- FORM CREATE & UPDATE -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header fw-bold" id="form-title">Tambah Mahasiswa</div>
                <div class="card-body">
                    <form id="mahasiswa-form" novalidate>
                        <input type="hidden" id="mahasiswa-id">

                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" id="nim" name="nim" class="form-control" maxlength="20" placeholder="Contoh: 251011701025" required>
                            <div class="invalid-feedback" id="error-nim">NIM wajib diisi (maksimal 20 karakter).</div>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" maxlength="100" placeholder="Contoh: Muhammad Kamil" required>
                            <div class="invalid-feedback" id="error-nama">Nama wajib diisi (maksimal 100 karakter).</div>
                        </div>

                        <div class="mb-3">
                            <label for="jurusan" class="form-label">Jurusan</label>
                            <input type="text" id="jurusan" name="jurusan" class="form-control" maxlength="100" placeholder="Contoh: Sistem Informasi" required>
                            <div class="invalid-feedback" id="error-jurusan">Jurusan wajib diisi (maksimal 100 karakter).</div>
                        </div>

                        <div class="mb-3">
                            <label for="angkatan" class="form-label">Angkatan (Tahun)</label>
                            <input type="number" id="angkatan" name="angkatan" class="form-control" min="1990" max="2027" placeholder="Contoh: 2025" required>
                            <div class="invalid-feedback" id="error-angkatan">Angkatan harus berupa tahun 4 digit (1990–2027).</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100" id="btn-submit">Simpan</button>
                            <button type="button" class="btn btn-outline-secondary d-none" id="btn-cancel">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABEL READ, EDIT & DELETE -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">Daftar Mahasiswa</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Angkatan</th>
                                <th width="145">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="mahasiswa-tbody">
                            @forelse($mahasiswa as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->nim }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jurusan }}</td>
                                    <td>{{ $item->angkatan }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="editMahasiswa({{ $item->id }})">Edit</button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deleteMahasiswa({{ $item->id }})">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data mahasiswa.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const API_URL = '/api/mahasiswa';
const form = document.getElementById('mahasiswa-form');

function clearValidation() {
    ['nim', 'nama', 'jurusan', 'angkatan'].forEach((field) => {
        const input = document.getElementById(field);
        input.classList.remove('is-invalid');
    });
}

function showFieldErrors(errors = {}) {
    clearValidation();
    Object.entries(errors).forEach(([field, messages]) => {
        const input = document.getElementById(field);
        const feedback = document.getElementById(`error-${field}`);
        if (input) {
            input.classList.add('is-invalid');
        }
        if (feedback && Array.isArray(messages) && messages.length > 0) {
            feedback.textContent = messages[0];
        }
    });
}

function validateClientForm(payload) {
    clearValidation();
    let isValid = true;
    const maxYear = new Date().getFullYear() + 1;

    if (!payload.nim || payload.nim.length > 20) {
        document.getElementById('nim').classList.add('is-invalid');
        document.getElementById('error-nim').textContent = 'NIM wajib diisi dan maksimal 20 karakter.';
        isValid = false;
    }

    if (!payload.nama || payload.nama.length > 100) {
        document.getElementById('nama').classList.add('is-invalid');
        document.getElementById('error-nama').textContent = 'Nama wajib diisi dan maksimal 100 karakter.';
        isValid = false;
    }

    if (!payload.jurusan || payload.jurusan.length > 100) {
        document.getElementById('jurusan').classList.add('is-invalid');
        document.getElementById('error-jurusan').textContent = 'Jurusan wajib diisi dan maksimal 100 karakter.';
        isValid = false;
    }

    if (!Number.isInteger(payload.angkatan) || payload.angkatan < 1990 || payload.angkatan > maxYear) {
        document.getElementById('angkatan').classList.add('is-invalid');
        document.getElementById('error-angkatan').textContent = `Angkatan harus berupa tahun 4 digit (1990–${maxYear}).`;
        isValid = false;
    }

    return isValid;
}

// 1. READ (GET /api/mahasiswa)
async function loadMahasiswa() {
    const badge = document.getElementById('api-status');
    const tbody = document.getElementById('mahasiswa-tbody');

    try {
        const res = await fetch(API_URL, {
            headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) {
            throw new Error('Gagal mengambil data dari RESTful API');
        }

        badge.className = 'badge bg-success';
        badge.textContent = 'API Terhubung';

        const result = await res.json();
        const rows = result.data || [];

        if (rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada data mahasiswa.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map((item, index) => `
            <tr>
                <td>${index + 1}</td>
                <td>${item.nim}</td>
                <td>${item.nama}</td>
                <td>${item.jurusan}</td>
                <td>${item.angkatan}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning" onclick="editMahasiswa(${item.id})">Edit</button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteMahasiswa(${item.id})">Hapus</button>
                </td>
            </tr>
        `).join('');
    } catch (error) {
        badge.className = 'badge bg-danger';
        badge.textContent = 'API Bermasalah';
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger">${error.message}</td></tr>`;
    }
}

// 2. CREATE (POST /api/mahasiswa) & UPDATE (PUT /api/mahasiswa/{id})
form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const id = document.getElementById('mahasiswa-id').value;
    const rawAngkatan = document.getElementById('angkatan').value.trim();

    const payload = {
        nim: document.getElementById('nim').value.trim(),
        nama: document.getElementById('nama').value.trim(),
        jurusan: document.getElementById('jurusan').value.trim(),
        angkatan: rawAngkatan !== '' ? parseInt(rawAngkatan, 10) : NaN,
    };

    if (!validateClientForm(payload)) {
        Swal.fire({
            icon: 'warning',
            title: 'Validasi Gagal',
            text: 'Periksa kembali isian formulir yang ditandai merah.',
        });
        return;
    }

    const url = id ? `${API_URL}/${id}` : API_URL;
    const method = id ? 'PUT' : 'POST';

    try {
        const res = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(payload),
        });

        const data = await res.json();

        if (!res.ok) {
            if (res.status === 422 && data.errors) {
                showFieldErrors(data.errors);
            }
            const errorText = data.errors
                ? Object.values(data.errors).flat().join('\n')
                : (data.message || 'Terjadi kesalahan saat menyimpan data.');

            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan',
                text: errorText,
            });
            return;
        }

        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: data.message || (id ? 'Data mahasiswa berhasil diperbarui.' : 'Data mahasiswa berhasil ditambahkan.'),
            timer: 1800,
            showConfirmButton: false,
        });

        resetForm();
        loadMahasiswa();
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan Jaringan',
            text: 'Tidak dapat terhubung ke server API.',
        });
    }
});

// Ambil data untuk mode Edit (GET /api/mahasiswa/{id})
async function editMahasiswa(id) {
    try {
        const res = await fetch(`${API_URL}/${id}`, {
            headers: { 'Accept': 'application/json' }
        });
        const result = await res.json();

        if (!res.ok) {
            Swal.fire({
                icon: 'error',
                title: 'Data Tidak Ditemukan',
                text: result.message || 'Data mahasiswa tidak ditemukan.',
            });
            return;
        }

        clearValidation();
        const item = result.data;
        document.getElementById('mahasiswa-id').value = item.id;
        document.getElementById('nim').value = item.nim;
        document.getElementById('nama').value = item.nama;
        document.getElementById('jurusan').value = item.jurusan;
        document.getElementById('angkatan').value = item.angkatan;

        document.getElementById('form-title').textContent = `Edit Mahasiswa #${item.id}`;
        document.getElementById('btn-submit').textContent = 'Update';
        document.getElementById('btn-cancel').classList.remove('d-none');
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan',
            text: 'Gagal memuat detail data mahasiswa.',
        });
    }
}

// 3. DELETE (DELETE /api/mahasiswa/{id})
async function deleteMahasiswa(id) {
    const confirmResult = await Swal.fire({
        icon: 'warning',
        title: 'Hapus Data?',
        text: 'Data mahasiswa yang dihapus tidak dapat dikembalikan.',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
    });

    if (!confirmResult.isConfirmed) return;

    try {
        const res = await fetch(`${API_URL}/${id}`, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json' },
        });
        const data = await res.json();

        if (!res.ok) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menghapus',
                text: data.message || 'Data gagal dihapus.',
            });
            return;
        }

        Swal.fire({
            icon: 'success',
            title: 'Terhapus',
            text: data.message || 'Data mahasiswa berhasil dihapus.',
            timer: 1800,
            showConfirmButton: false,
        });

        loadMahasiswa();
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Kesalahan Jaringan',
            text: 'Tidak dapat menghubungi endpoint DELETE.',
        });
    }
}

function resetForm() {
    clearValidation();
    form.reset();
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