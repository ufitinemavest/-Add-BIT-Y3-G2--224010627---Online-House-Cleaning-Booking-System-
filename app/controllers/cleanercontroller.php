<?php
class CleanerController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $this->render('cleaners/index', ['title' => 'Cleaners', 'cleaners' => (new Cleaner())->all()]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->handleForm(null);
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $cleaner = (new Cleaner())->find((int)($_GET['id'] ?? 0));
        if (!$cleaner) { flash('error', 'Cleaner not found.'); redirect('cleaner/index'); }
        $this->handleForm($cleaner);
    }

    private function handleForm(?array $cleaner): void
    {
        $model = new Cleaner();
        $id = $cleaner ? (int)$cleaner['cleaner_id'] : 0;

        if ($this->isPost()) {
            Csrf::verify();
            $name   = trim($_POST['full_name'] ?? '');
            $phone  = trim($_POST['phone'] ?? '');
            $rating = $_POST['rating'] ?? '';

            $v = new Validator();
            $v->required('full_name', $name, 'Full name')->length('full_name', $name, 'Full name', 3, 100)
              ->required('phone', $phone, 'Phone')->phone('phone', $phone)
              ->required('rating', $rating, 'Rating')->numberBetween('rating', $rating, 'Rating', 0, 5);
            if (!$v->fails() && $model->phoneExists($phone, $id)) $v->add('phone', 'Phone already used by another cleaner.');

            if (!$v->fails()) {
                $cleaner ? $model->update($id, $name, $phone, (float)$rating)
                         : $model->create($name, $phone, (float)$rating);
                flash('success', $cleaner ? 'Cleaner updated.' : 'Cleaner added.');
                redirect('cleaner/index');
            }
            $this->keepOld();
            $this->render('cleaners/form', ['title' => 'Cleaner', 'cleaner' => $cleaner, 'errors' => $v->errors()]);
            return;
        }
        $this->render('cleaners/form', ['title' => $cleaner ? 'Edit Cleaner' : 'Add Cleaner', 'cleaner' => $cleaner, 'errors' => []]);
    }

    public function delete(): void
    {
        Auth::requireLogin();
        if (!$this->isPost()) redirect('cleaner/index');
        Csrf::verify();
        $id = (int)($_POST['id'] ?? 0);
        $model = new Cleaner();
        if ($model->bookingCount($id) > 0) {
            flash('error', 'Cannot delete: this cleaner has bookings. Reassign or delete them first.');
        } else {
            $model->delete($id);
            flash('success', 'Cleaner deleted.');
        }
        redirect('cleaner/index');
    }
}