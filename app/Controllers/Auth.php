<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;
    protected CustomerModel $customerModel;

    public function __construct()
    {
        $this->userModel     = new UserModel();
        $this->customerModel = new CustomerModel();
        helper('form');
    }

    public function login()
    {
        if ($user = session()->get('user')) {
            return redirect()->to($this->redirectByRole($user['role'] ?? 'user'));
        }

        return view('auth/login');
    }

    public function authenticate()
    {
        $input    = $this->request->getPost();
        $username = trim($input['username'] ?? '');
        $password = (string) ($input['password'] ?? '');
        $role     = $input['role'] ?? '';

        $user = $this->userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password tidak valid.');
        }

        if ($role && $user['role'] !== $role) {
            return redirect()->back()->withInput()->with('error', 'Role tidak sesuai dengan akun.');
        }

        $user = $this->syncCustomerId($user);

        session()->set('user', [
            'id'          => $user['id'],
            'name'        => $user['name'],
            'username'    => $user['username'],
            'role'        => $user['role'],
            'customer_id' => $user['customer_id'] ?? null,
        ]);

        return redirect()->to($this->redirectByRole($user['role']));
    }

    public function register(): string
    {
        if (session()->get('user')) {
            return redirect()->to('/');
        }

        return view('auth/register');
    }

    public function store()
    {
        $input = $this->request->getPost();

        // Explicit validation rules to provide immediate, clear feedback
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'username'         => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'            => 'permit_empty|valid_email|max_length[100]|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[20]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[admin,karyawan,user]',
        ];

        if (!$this->validate($rules)) {
            // Return associative errors so the view can show field-level messages
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'         => trim($input['name'] ?? ''),
            'username'     => trim($input['username'] ?? ''),
            'email'        => trim($input['email'] ?? ''),
            'phone'        => trim($input['phone'] ?? ''),
            'password'     => $input['password'] ?? '',
            'role'         => $this->normalizeRole($input['role'] ?? 'user'),
        ];

        // Auto-create customer profile only for regular customers (role === 'user')
        $data['customer_id'] = null;
        if (($data['role'] ?? '') === 'user') {
            $customerId = $this->createCustomerProfile($data['name'], $data['phone'], $data['email']);
            if ($customerId === null) {
                $errors = $this->customerModel->errors() ?: ['general' => 'Gagal membuat profil customer.'];
                log_message('error', 'Customer create failed: ' . json_encode($errors));
                return redirect()->back()->withInput()->with('errors', $errors);
            }
            $data['customer_id'] = $customerId;
        }

        if (!$this->userModel->save($data)) {
            $errs = $this->userModel->errors() ?: ['general' => 'Gagal menyimpan pengguna.'];
            log_message('error', 'User create failed: ' . json_encode($errs) . ' Input: ' . json_encode($input));
            return redirect()->back()->withInput()->with('errors', $errs);
        }

        // Verify user exists after save; sometimes DB issues cause no row to be persisted
        $created = $this->userModel->where('username', $data['username'])->first();
        if (!$created) {
            log_message('error', 'User claimed saved but not found: ' . json_encode(['input' => $input, 'insert_id' => $this->userModel->getInsertID()]));
            return redirect()->back()->withInput()->with('error', 'Registrasi gagal menyimpan data ke database. Silakan coba lagi atau hubungi admin.');
        }

        // Log info about new user to help debugging visibility in admin
        log_message('info', 'New user registered: ' . json_encode(['id' => $created['id'], 'username' => $created['username'], 'email' => $created['email'], 'customer_id' => $created['customer_id'] ?? null]));

        return redirect()->to(site_url('login'))->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function logout()
    {
        session()->remove('user');
        session()->destroy();

        return redirect()->to(site_url('login'))->with('success', 'Berhasil logout.');
    }

    private function redirectByRole(string $role): string
    {
        return match ($role) {
            'admin'     => site_url('admin/dashboard'),
            'karyawan'  => site_url('admin/orders'),
            default     => site_url('my/orders'),
        };
    }

    private function createCustomerProfile(string $name, string $phone, string $email): ?int
    {
        if (empty($name)) {
            return null;
        }

        // Insert without code first to obtain a guaranteed sequential id
        $payload = [
            'name'      => $name,
            'phone'     => $phone,
            'email'     => $email,
            'joined_at' => date('Y-m-d'),
            // ensure role is set so model validation passes
            'role'      => 'user',
        ];

        // Skip validation during the initial insert because 'code' is required by the model
        $this->customerModel->skipValidation(true);
        $insertId = $this->customerModel->insert($payload);
        // restore validation to default
        $this->customerModel->skipValidation(false);

        if (!$insertId) {
            log_message('error', 'Customer insert failed during registration. Payload: ' . json_encode($payload) . ' Errors: ' . json_encode($this->customerModel->errors()));
            return null;
        }

        $id = (int) $insertId;
        if ($id <= 0) {
            log_message('error', 'Customer insert succeeded but insert ID not found.');
            return null;
        }

        // Generate code based on the insert id to preserve sequential ordering
        $code = 'CUST-' . str_pad((string) $id, 3, '0', STR_PAD_LEFT);
        if (!$this->customerModel->update($id, ['code' => $code])) {
            log_message('error', 'Failed to update customer code for id ' . $id . ' to ' . $code . '. Errors: ' . json_encode($this->customerModel->errors()));
            // We still return the id (customer exists), but an admin can fix the code if needed
        }

        return $id;
    }

    private function generateCustomerCode(): string
    {
        // Fallback generator for manual/code paths: use highest id + 1
        $last = $this->customerModel->withDeleted()->orderBy('id', 'DESC')->first();
        $nextNumber = ($last['id'] ?? 0) + 1;
        return 'CUST-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function normalizeRole(string $role): string
    {
        $allowed = ['admin', 'karyawan', 'user'];
        return in_array($role, $allowed, true) ? $role : 'user';
    }

    private function syncCustomerId(array $user): array
    {
        if (!empty($user['customer_id'])) {
            return $user;
        }

        // Cari customer berdasar email atau phone
        $customer = null;
        if (!empty($user['email'])) {
            $customer = $this->customerModel->where('email', $user['email'])->first();
        }
        if (!$customer && !empty($user['phone'])) {
            $customer = $this->customerModel->where('phone', $user['phone'])->first();
        }

        if ($customer) {
            $this->userModel->update($user['id'], ['customer_id' => $customer['id']]);
            $user['customer_id'] = $customer['id'];
        }

        return $user;
    }
}
