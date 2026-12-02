<?php
class AuthController extends Controller
{
    public function register(): void
    {
        if (Auth::check()) redirect('home/index');

        if ($this->isPost()) {
            Csrf::verify();
            $username = trim($_POST['username'] ?? '');
            $email    = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm'] ?? '';

            $user = new User();
            $v = new Validator();
            $v->required('username', $username, 'Username')->length('username', $username, 'Username', 3, 50)
              ->required('email', $email, 'Email')->email('email', $email)
              ->required('password', $password, 'Password')->password('password', $password);
            if ($password !== $confirm) $v->add('confirm', 'Passwords do not match.');
            if (!$v->fails()) {
                if ($user->usernameExists($username)) $v->add('username', 'Username already taken.');
                if ($user->emailExists($email))       $v->add('email', 'Email already registered.');
            }

            if ($v->fails()) {
                $this->keepOld();
                $this->render('auth/register', ['errors' => $v->errors(), 'title' => 'Register']);
                return;
            }
            $user->create($username, $email, $password, 'client'); // public sign-up is always "client"
            flash('success', 'Account created. Please log in.');
            redirect('auth/login');
        }
        $this->render('auth/register', ['errors' => [], 'title' => 'Register']);
    }

    public function login(): void
    {
        if (Auth::check()) redirect('home/index');

        if ($this->isPost()) {
            Csrf::verify();
            $email    = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';

            $user = (new User())->findByEmail($email);
            if ($user && password_verify($password, $user['password_hash'])) {
                Auth::login($user);
                flash('success', 'Welcome back, ' . $user['username'] . '!');
                redirect('home/index');
            }
        
            $this->keepOld();
            $this->render('auth/login', ['error' => 'Invalid email or password.', 'title' => 'Login']);
            return;
        }
        $this->render('auth/login', ['error' => null, 'title' => 'Login']);
    }

    public function logout(): void
    {
        if ($this->isPost()) {
            Csrf::verify();
            Auth::logout();
            session_start();
            flash('success', 'You have been logged out.');
        }
        redirect('auth/login');
    }
}