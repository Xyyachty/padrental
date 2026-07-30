<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CaretakerModel;
use App\Models\CustomerModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $caretakerModel;
    protected $customerModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->caretakerModel = new CaretakerModel();
        $this->customerModel = new CustomerModel();
        $this->session = session();
    }

    /**
     * Process login - authenticate user and redirect based on role
     */
    public function login()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('/login')->with('error', 'Invalid request method');
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        // Validate inputs
        if (empty($email) || empty($password)) {
            return redirect()->to('/login')->with('error', 'Email and password are required');
        }

        // Try to find user in different tables
        $user = null;
        $userType = null;

        // 1. Check caretakers table first.
        // Caretaker accounts are also mirrored into users table with role=staff,
        // so checking users first can incorrectly remove caretaker pad scoping.
        $user = $this->caretakerModel->getCaretakerByEmail($email);
        if (!$user) {
            $user = $this->caretakerModel->getCaretakerByUsername($email);
        }
        if ($user) {
            $userType = 'caretaker';
        }

        // 2. Check users table (admin/staff direct accounts)
        if (!$user) {
            $user = $this->userModel->getUserByEmail($email);
            if (!$user) {
                $user = $this->userModel->getUserByUsername($email);
            }

            if ($user) {
                $resolvedRole = strtolower((string) ($user['role'] ?? ''));

                if ($resolvedRole === 'admin') {
                    $userType = 'admin';
                } elseif ($resolvedRole === 'staff') {
                    $userType = 'staff';
                } else {
                    $user = null;
                }
            }
        }

        // 3. Check customers table
        if (!$user) {
            $user = $this->customerModel->getCustomerByEmail($email);
            if ($user) {
                $userType = 'customer';
            }
        }

        if (!$user) {
            return redirect()->to('/login')->with('error', 'Invalid email/username or password');
        }

        // Verify password
        if (!password_verify($password, $user['password'])) {
            return redirect()->to('/login')->with('error', 'Invalid email/username or password');
        }

        // Check if account is disabled
        if (isset($user['status']) && $user['status'] === 'disabled') {
            return redirect()->to('/login')->with('error', 'Your account has been disabled. Please contact the administrator.');
        }

        // Determine role based on user type
        $role = '';
        switch ($userType) {
            case 'admin':
                $role = $user['role']; // admin
                break;
            case 'caretaker':
                $role = 'staff';
                break;
            case 'staff':
                $role = 'staff';
                break;
            case 'customer':
                $role = 'customer';
                break;
        }

        // Set session data
        $signupCompleted = $userType === 'customer' ? (int) ($user['signup_completed'] ?? 0) : 1;

        $sessionData = [
            'user_id' => $user['id'],
            'user_email' => $user['email'],
            'user_name' => $user['first_name'] . ' ' . $user['last_name'],
            'user_first_name' => $user['first_name'],
            'user_last_name' => $user['last_name'],
            'user_role' => $role,
            'user_contact' => $user['contact_number'],
            'user_full_name' => trim($user['first_name'] . ' ' . $user['last_name']),
            'signup_completed' => $signupCompleted,
            'is_logged_in' => true,
            'user_type' => $userType,
        ];

        $this->session->set($sessionData);

        // Set remember me cookie if checked (30 days)
        if ($remember) {
            $this->response->setCookie('remember_token', base64_encode($email), 30 * 24 * 60 * 60);
        }

        // Check for redirect parameter (from POST form or GET query string)
        $redirectTo = $this->request->getPost('redirect') ?: $this->request->getGet('redirect');
        
        // Redirect based on role or redirect parameter
        if ($redirectTo && $role === 'customer') {
            // Only allow redirect for customers to safe pages
            $allowedRedirects = ['rents', 'booking', 'schedule', 'mybookings', 'pads'];
            if (in_array($redirectTo, $allowedRedirects)) {
                return redirect()->to('/tenants/' . $redirectTo)
                    ->with('show_welcome', true);
            }
        }
        
        $signupCompleted = $userType === 'customer' ? (int) ($user['signup_completed'] ?? 0) : 1;
        
        return $this->redirectByRole($role, $signupCompleted);
    }

    /**
     * Process signup - register new customer
     */
    public function signup()
    {
        if (!$this->request->is('post')) {
            return redirect()->to('/signup')->with('error', 'Invalid request method');
        }

        $data = [
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'first_name' => $this->request->getPost('firstname'),
            'last_name' => $this->request->getPost('lastname'),
            'contact_number' => $this->request->getPost('contact'),
            'is_verified' => 0, // Email verification not implemented yet
            'signup_completed' => 0, // Customer needs to complete booking
            'status' => 'active'
        ];

        $confirmPassword = $this->request->getPost('confirm-password');

        // Validate password match
        if ($data['password'] !== $confirmPassword) {
            return redirect()->to('/signup')
                ->with('error', 'Passwords do not match')
                ->withInput();
        }

        // Validate terms acceptance
        if (!$this->request->getPost('terms')) {
            return redirect()->to('/signup')
                ->with('error', 'You must accept the Terms of Service')
                ->withInput();
        }

        // Attempt to create customer
        try {
            $customerId = $this->customerModel->createCustomer($data);

            if ($customerId) {
                // Set session for new customer
                $sessionData = [
                    'user_id' => $customerId,
                    'user_email' => $data['email'],
                    'user_name' => $data['first_name'] . ' ' . $data['last_name'],
                    'user_first_name' => $data['first_name'],
                    'user_last_name' => $data['last_name'],
                    'user_contact' => $data['contact_number'],
                    'user_full_name' => trim($data['first_name'] . ' ' . $data['last_name']),
                    'user_role' => 'customer',
                    'signup_completed' => 1,
                    'is_logged_in' => true,
                    'user_type' => 'customer',
                ];

                $this->session->set($sessionData);
                
                // Mark signup as completed immediately
                $this->customerModel->updateSignupStatus($customerId, true);

                // Check for redirect parameter from signup form
                $redirectTo = $this->request->getPost('redirect') ?: $this->request->getGet('redirect');
                
                if ($redirectTo) {
                    // Only allow redirect to safe pages
                    $allowedRedirects = ['rents', 'booking', 'schedule', 'mybookings', 'pads'];
                    if (in_array($redirectTo, $allowedRedirects)) {
                        return redirect()->to('/tenants/' . $redirectTo)
                            ->with('show_welcome', true);
                    }
                }

                // Default redirect to home page with welcome message
                return redirect()->to('/customer/home')
                    ->with('show_welcome', true);
            } else {
                return redirect()->to('/signup')
                    ->with('error', 'Failed to create account. Please try again.')
                    ->withInput();
            }
        } catch (\Exception $e) {
            // Handle validation errors
            $errors = $this->customerModel->errors();
            $errorMessage = 'Failed to create account: ';
            
            if (!empty($errors)) {
                $errorMessage .= implode(', ', array_values($errors));
            } else {
                $errorMessage .= $e->getMessage();
            }

            return redirect()->to('/signup')
                ->with('error', $errorMessage)
                ->withInput();
        }
    }

    /**
     * Logout - destroy session and redirect to landing page
     */
    public function logout()
    {
        // Destroy session
        $this->session->destroy();

        // Remove remember me cookie
        $this->response->deleteCookie('remember_token');

        return redirect()->to('/')->with('success', 'You have been logged out successfully');
    }

    /**
     * Complete signup - mark customer signup as completed
     * This should be called after customer makes their first booking
     */
    public function completeSignup()
    {
        $userId = $this->session->get('user_id');
        $role = $this->session->get('user_role');
        $userType = $this->session->get('user_type');

        if (!$userId || $role !== 'customer') {
            return redirect()->to('/login');
        }

        // Update signup status in customers table
        if ($this->customerModel->updateSignupStatus($userId, true)) {
            $this->session->set('signup_completed', 1);
            return true;
        }

        return false;
    }

    /**
     * Redirect user based on their role and signup status
     */
    private function redirectByRole($role, $signupCompleted = 1)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard')
                    ->with('show_welcome', true);

            case 'staff':
                return redirect()->to('/staff/dashboard')
                    ->with('show_welcome', true);

            case 'customer':
                return redirect()->to('/customer/home')
                    ->with('show_welcome', true);

            default:
                return redirect()->to('/')
                    ->with('error', 'Invalid user role');
        }
    }
}
