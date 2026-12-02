<?php
/** Admin-only user management (Read, Update role, Delete). Create = public registration. */
class UserController extends Controller
{
    public function index(): void
    {
        Auth::requireAdmin();
        $this->render('users/index', ['title' => 'Users', 'users' => (new User())->all()]);
    }

    public function role(): void
    {
        Auth::requireAdmin();
        if (!$this->isPost()) redirect('user/index');
        Csrf::verify();
        $id = (int)($_POST['id'] ?? 0);
        $role = $_POST['role'] ?? '';
        if (!in_array($role, ['admin', 'client'], true)) { flash('error', 'Invalid role.'); redirect('user/index'); }
        if ($id === Auth::user()['id']) { flash('error', 'You cannot change your own role.'); redirect('user/index'); }
        (new User())->updateRole($id, $role);
        flash('success', 'User role updated.');
        redirect('user/index');
    }

    public function delete(): void
    {
        Auth::requireAdmin();
        if (!$this->isPost()) redirect('user/index');
        Csrf::verify();
        $id = (int)($_POST['id'] ?? 0);
        if ($id === Auth::user()['id']) { flash('error', 'You cannot delete your own account.'); redirect('user/index'); }
        (new User())->delete($id);
        flash('success', 'User deleted.');
        redirect('user/index');
    }
}