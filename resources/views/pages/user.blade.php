@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">User Management</h2>
            <p class="text-muted">Kelola akun admin, direktur, dan superadmin.</p>
        </div>
        <button id="createUserButton" class="btn btn-primary">Tambah User</button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover" id="usersTable">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div id="userAlert" class="alert alert-danger d-none"></div>
</div>

<style>
    .requirement-item {
        padding: 4px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .requirement-item .badge {
        min-width: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .input-group .btn-outline-secondary {
        border-color: #dee2e6;
    }

    .input-group .btn-outline-secondary:hover {
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }
</style>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalTitle">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="userForm">
                    @csrf
                    <input type="hidden" id="userId" name="id">

                    <div class="mb-3">
                        <label for="userName" class="form-label">Nama</label>
                        <input type="text" id="userName" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="userEmail" class="form-label">Email</label>
                        <input type="email" id="userEmail" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="userRole" class="form-label">Role</label>
                        <select id="userRole" name="role" class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="direktur">Direktur</option>
                            <option value="superadmin">Superadmin</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="userPassword" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" id="userPassword" name="password" class="form-control">
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Minimal 8 karakter (huruf, angka, dan simbol). Biarkan kosong jika tidak ingin mengubah password.</div>
                        <div id="passwordRequirement" class="mt-2">
                            <small>
                                <div class="requirement-item" id="req-length">
                                    <span class="badge bg-secondary">✗</span> Minimal 8 karakter
                                </div>
                                <div class="requirement-item" id="req-uppercase">
                                    <span class="badge bg-secondary">✗</span> Setidaknya 1 huruf besar
                                </div>
                                <div class="requirement-item" id="req-lowercase">
                                    <span class="badge bg-secondary">✗</span> Setidaknya 1 huruf kecil
                                </div>
                                <div class="requirement-item" id="req-number">
                                    <span class="badge bg-secondary">✗</span> Setidaknya 1 angka
                                </div>
                            </small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="userPasswordConfirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" id="userPasswordConfirmation" name="password_confirmation" class="form-control">
                            <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmation">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div id="userFormError" class="alert alert-danger d-none"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="saveUserButton">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const userAlert = document.getElementById('userAlert');
    const userFormError = document.getElementById('userFormError');
    const userModal = new bootstrap.Modal(document.getElementById('userModal'));
    const userForm = document.getElementById('userForm');
    const saveUserButton = document.getElementById('saveUserButton');
    const createUserButton = document.getElementById('createUserButton');
    const passwordInput = document.getElementById('userPassword');
    const togglePasswordButton = document.getElementById('togglePassword');
    const togglePasswordConfirmationButton = document.getElementById('togglePasswordConfirmation');
    const passwordConfirmationInput = document.getElementById('userPasswordConfirmation');

    // Toggle password visibility
    togglePasswordButton.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        const icon = this.querySelector('i');
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });

    // Toggle password confirmation visibility
    togglePasswordConfirmationButton.addEventListener('click', function() {
        const type = passwordConfirmationInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordConfirmationInput.setAttribute('type', type);
        const icon = this.querySelector('i');
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    });

    // Check password requirements in real-time
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        
        // Check length
        const lengthMet = password.length >= 8;
        updateRequirement('req-length', lengthMet);
        
        // Check uppercase
        const uppercaseMet = /[A-Z]/.test(password);
        updateRequirement('req-uppercase', uppercaseMet);
        
        // Check lowercase
        const lowercaseMet = /[a-z]/.test(password);
        updateRequirement('req-lowercase', lowercaseMet);
        
        // Check number
        const numberMet = /[0-9]/.test(password);
        updateRequirement('req-number', numberMet);
    });

    function updateRequirement(elementId, isMet) {
        const element = document.getElementById(elementId);
        const badge = element.querySelector('.badge');
        
        if (isMet) {
            badge.classList.remove('bg-secondary');
            badge.classList.add('bg-success');
            badge.textContent = '✓';
        } else {
            badge.classList.remove('bg-success');
            badge.classList.add('bg-secondary');
            badge.textContent = '✗';
        }
    }

    async function fetchUsers() {
        const response = await fetch('/api/users', {
            credentials: 'same-origin',
        });
        if (!response.ok) {
            const data = await response.json();
            userAlert.textContent = data.message || 'Gagal memuat daftar user.';
            userAlert.classList.remove('d-none');
            return;
        }

        const users = await response.json();
        const tbody = document.querySelector('#usersTable tbody');
        tbody.innerHTML = '';

        users.forEach(user => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td>${user.role}</td>
                <td>${new Date(user.created_at).toLocaleString()}</td>
                <td>
                    <button class="btn btn-sm btn-warning me-2" data-id="${user.id}" onclick="editUser(${user.id})">Edit</button>
                    <button class="btn btn-sm btn-danger" data-id="${user.id}" onclick="deleteUser(${user.id})">Hapus</button>
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    function resetForm() {
        userForm.reset();
        document.getElementById('userId').value = '';
        userFormError.classList.add('d-none');
        // Reset password visibility
        passwordInput.setAttribute('type', 'password');
        passwordConfirmationInput.setAttribute('type', 'password');
        document.getElementById('togglePassword').querySelector('i').classList.add('bi-eye');
        document.getElementById('togglePassword').querySelector('i').classList.remove('bi-eye-slash');
        document.getElementById('togglePasswordConfirmation').querySelector('i').classList.add('bi-eye');
        document.getElementById('togglePasswordConfirmation').querySelector('i').classList.remove('bi-eye-slash');
        // Reset requirements
        document.querySelectorAll('.requirement-item .badge').forEach(badge => {
            badge.classList.remove('bg-success');
            badge.classList.add('bg-secondary');
            badge.textContent = '✗';
        });
    }

    createUserButton.addEventListener('click', () => {
        resetForm();
        document.getElementById('userModalTitle').textContent = 'Tambah User';
        saveUserButton.textContent = 'Simpan';
        userModal.show();
    });

    saveUserButton.addEventListener('click', async () => {
        userFormError.classList.add('d-none');

        const userId = document.getElementById('userId').value;
        const name = document.getElementById('userName').value;
        const email = document.getElementById('userEmail').value;
        const role = document.getElementById('userRole').value;
        const password = document.getElementById('userPassword').value;
        const passwordConfirmation = document.getElementById('userPasswordConfirmation').value;

        // Validate password if provided
        if (password) {
            if (password.length < 8) {
                userFormError.textContent = 'Password harus minimal 8 karakter.';
                userFormError.classList.remove('d-none');
                return;
            }
            if (!/[A-Z]/.test(password) || !/[a-z]/.test(password) || !/[0-9]/.test(password)) {
                userFormError.textContent = 'Password harus mengandung huruf besar, huruf kecil, dan angka.';
                userFormError.classList.remove('d-none');
                return;
            }
            if (password !== passwordConfirmation) {
                userFormError.textContent = 'Konfirmasi password tidak sesuai.';
                userFormError.classList.remove('d-none');
                return;
            }
        }

        const payload = {
            name,
            email,
            role,
        };

        if (password) {
            payload.password = password;
            payload.password_confirmation = passwordConfirmation;
        }

        const method = userId ? 'PUT' : 'POST';
        const url = userId ? `/api/users/${userId}` : '/api/users';

        const response = await fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(payload),
            credentials: 'same-origin',
        });

        const data = await response.json();

        if (!response.ok) {
            userFormError.textContent = data.message || Object.values(data.errors || {})[0] || 'Terjadi kesalahan.';
            userFormError.classList.remove('d-none');
            return;
        }

        userModal.hide();
        fetchUsers();
    });

    window.editUser = async function (id) {
        resetForm();
        document.getElementById('userModalTitle').textContent = 'Edit User';
        saveUserButton.textContent = 'Perbarui';

        const response = await fetch(`/api/users/${id}`, {
            credentials: 'same-origin',
        });

        if (!response.ok) {
            const data = await response.json();
            userAlert.textContent = data.message || 'Gagal memuat user.';
            userAlert.classList.remove('d-none');
            return;
        }

        const user = await response.json();
        document.getElementById('userId').value = user.id;
        document.getElementById('userName').value = user.name;
        document.getElementById('userEmail').value = user.email;
        document.getElementById('userRole').value = user.role;
        userModal.show();
    };

    window.deleteUser = async function (id) {
        if (!confirm('Hapus user ini?')) {
            return;
        }

        const response = await fetch(`/api/users/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            const data = await response.json();
            userAlert.textContent = data.message || 'Gagal menghapus user.';
            userAlert.classList.remove('d-none');
            return;
        }

        fetchUsers();
    };

    fetchUsers();
</script>
@endsection
