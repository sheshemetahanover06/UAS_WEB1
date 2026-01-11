<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;
    
    public function __construct() {
        // Perbaikan: Cek apakah session sudah dimulai
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $this->userModel = new User();
        
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: index.php?action=dashboard');
            exit();
        }
    }
    
    public function index() {
        $users = $this->userModel->getAll();
        
        // Cek apakah file view ada
        $viewPath = __DIR__ . '/../views/users/index.php';
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            // Fallback sederhana jika file tidak ada
            $this->showSimpleUserList($users);
        }
    }
    
    public function create() {
        // Cek apakah file view ada
        $viewPath = __DIR__ . '/../views/users/create.php';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $role = $_POST['role'] ?? 'user';
            
            // Validasi input
            if (empty($username) || empty($email) || empty($password)) {
                $_SESSION['error'] = "Semua field harus diisi!";
                $this->showSimpleCreateForm();
                return;
            }
            
            // Cek apakah username/email sudah ada
            if ($this->userModel->findByUsername($username)) {
                $_SESSION['error'] = "Username sudah terdaftar!";
                $this->showSimpleCreateForm();
                return;
            }
            
            if ($this->userModel->findByEmail($email)) {
                $_SESSION['error'] = "Email sudah terdaftar!";
                $this->showSimpleCreateForm();
                return;
            }
            
            $data = [
                'username' => $username,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role' => $role
            ];
            
            if ($this->userModel->create($data)) {
                $_SESSION['success'] = "User berhasil ditambahkan!";
                header('Location: index.php?action=list_users');
                exit();
            } else {
                $_SESSION['error'] = "Gagal menambahkan user!";
                $this->showSimpleCreateForm();
            }
        } else {
            // GET request - tampilkan form
            $this->showSimpleCreateForm();
        }
    }
    
    // Helper method untuk tampilkan form sederhana
    private function showSimpleCreateForm() {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Tambah User</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
            <style>
                body { background-color: #f8f9fa; }
                .container { max-width: 600px; margin-top: 50px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='card shadow'>
                    <div class='card-header bg-primary text-white'>
                        <h4 class='mb-0'>Tambah User Baru</h4>
                    </div>
                    <div class='card-body'>
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class='alert alert-danger'><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class='alert alert-success'><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                        <?php endif; ?>
                        
                        <form method='POST' action='index.php?action=create_user'>
                            <div class='mb-3'>
                                <label class='form-label'>Username</label>
                                <input type='text' name='username' class='form-control' required value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                            </div>
                            <div class='mb-3'>
                                <label class='form-label'>Email</label>
                                <input type='email' name='email' class='form-control' required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                            </div>
                            <div class='mb-3'>
                                <label class='form-label'>Password</label>
                                <input type='password' name='password' class='form-control' required>
                            </div>
                            <div class='mb-3'>
                                <label class='form-label'>Role</label>
                                <select name='role' class='form-control'>
                                    <option value='user' <?= (isset($_POST['role']) && $_POST['role'] == 'user') ? 'selected' : '' ?>>User</option>
                                    <option value='admin' <?= (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>
                            <div class='d-flex justify-content-between'>
                                <button type='submit' class='btn btn-primary'>Simpan</button>
                                <a href='index.php?action=list_users' class='btn btn-secondary'>Kembali ke Daftar User</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
    
    private function showSimpleUserList($users) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Daftar User</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
            <style>
                body { background-color: #f8f9fa; }
                .container { margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='card shadow'>
                    <div class='card-header bg-primary text-white d-flex justify-content-between align-items-center'>
                        <h4 class='mb-0'>Daftar User</h4>
                        <a href='index.php?action=create_user' class='btn btn-light btn-sm'>+ Tambah User</a>
                    </div>
                    <div class='card-body'>
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class='alert alert-success'><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class='alert alert-danger'><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                        <?php endif; ?>
                        
                        <?php if (empty($users)): ?>
                            <div class='alert alert-info'>Belum ada user terdaftar.</div>
                        <?php else: ?>
                            <div class='table-responsive'>
                                <table class='table table-striped table-hover'>
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?= $user['id'] ?></td>
                                            <td><?= htmlspecialchars($user['username']) ?></td>
                                            <td><?= htmlspecialchars($user['email'] ?? '-') ?></td>
                                            <td>
                                                <span class='badge bg-<?= $user['role'] == 'admin' ? 'danger' : 'info' ?>'>
                                                    <?= ucfirst($user['role']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href='index.php?action=edit_user&id=<?= $user['id'] ?>' class='btn btn-warning btn-sm'>Edit</a>
                                                <a href='index.php?action=delete_user&id=<?= $user['id'] ?>' 
                                                   class='btn btn-danger btn-sm'
                                                   onclick='return confirm("Yakin hapus user <?= htmlspecialchars($user['username']) ?>?")'>
                                                    Hapus
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                        
                        <div class='mt-3'>
                            <a href='index.php?action=dashboard' class='btn btn-secondary'>Kembali ke Dashboard</a>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
    
    public function edit($id) {
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            $_SESSION['error'] = "User tidak ditemukan!";
            header('Location: index.php?action=list_users');
            exit();
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $role = $_POST['role'] ?? 'user';
            
            // Cek username sudah digunakan oleh user lain
            $existingUser = $this->userModel->findByUsername($username);
            if ($existingUser && $existingUser['id'] != $id) {
                $_SESSION['error'] = "Username sudah digunakan!";
                $this->showSimpleEditForm($user);
                return;
            }
            
            // Cek email sudah digunakan oleh user lain
            $existingEmail = $this->userModel->findByEmail($email);
            if ($existingEmail && $existingEmail['id'] != $id) {
                $_SESSION['error'] = "Email sudah digunakan!";
                $this->showSimpleEditForm($user);
                return;
            }
            
            $data = [
                'username' => $username,
                'email' => $email,
                'role' => $role
            ];
            
            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            
            if ($this->userModel->update($id, $data)) {
                $_SESSION['success'] = "User berhasil diperbarui!";
                header('Location: index.php?action=list_users');
                exit();
            } else {
                $_SESSION['error'] = "Gagal memperbarui user!";
                $this->showSimpleEditForm($user);
            }
        } else {
            $this->showSimpleEditForm($user);
        }
    }
    
    private function showSimpleEditForm($user) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Edit User</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
            <style>
                body { background-color: #f8f9fa; }
                .container { max-width: 600px; margin-top: 50px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='card shadow'>
                    <div class='card-header bg-warning text-dark'>
                        <h4 class='mb-0'>Edit User</h4>
                    </div>
                    <div class='card-body'>
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class='alert alert-danger'><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
                        <?php endif; ?>
                        
                        <form method='POST' action='index.php?action=edit_user&id=<?= $user['id'] ?>'>
                            <div class='mb-3'>
                                <label class='form-label'>Username</label>
                                <input type='text' name='username' class='form-control' value="<?= htmlspecialchars($user['username']) ?>" required>
                            </div>
                            <div class='mb-3'>
                                <label class='form-label'>Email</label>
                                <input type='email' name='email' class='form-control' value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>
                            <div class='mb-3'>
                                <label class='form-label'>Password (kosongkan jika tidak diubah)</label>
                                <input type='password' name='password' class='form-control'>
                                <small class='text-muted'>Minimal 6 karakter</small>
                            </div>
                            <div class='mb-3'>
                                <label class='form-label'>Role</label>
                                <select name='role' class='form-control'>
                                    <option value='user' <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
                                    <option value='admin' <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                            </div>
                            <div class='d-flex justify-content-between'>
                                <button type='submit' class='btn btn-primary'>Update User</button>
                                <a href='index.php?action=list_users' class='btn btn-secondary'>Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
    
    public function delete($id) {
        if ($id == $_SESSION['user_id']) {
            $_SESSION['error'] = "Tidak dapat menghapus akun sendiri!";
        } else {
            if ($this->userModel->delete($id)) {
                $_SESSION['success'] = "User berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus user!";
            }
        }
        
        header('Location: index.php?action=list_users');
        exit();
    }
}
?>