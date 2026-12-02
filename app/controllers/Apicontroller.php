<?php
/** JSON API used by fetch() live search. GET only, login required. */
class ApiController extends Controller
{
    public function bookings(): void
    {
        if (!Auth::check()) $this->json(['error' => 'Unauthorized'], 401);
        $q = trim($_GET['q'] ?? '');
        $model = new Booking();
        if (Auth::isAdmin()) {
            $rows = $q === '' ? $model->all() : $model->search($q);
        } else {
            $rows = $q === '' ? $model->allForUser(Auth::user()['id']) : $model->searchForUser($q, Auth::user()['id']);
        }
        $this->json(['count' => count($rows), 'data' => $rows, 'isAdmin' => Auth::isAdmin(),
                      'currentUserId' => Auth::user()['id']]);
    }

    public function cleaners(): void
    {
        if (!Auth::check()) $this->json(['error' => 'Unauthorized'], 401);
        $q = trim($_GET['q'] ?? '');
        $rows = $q === '' ? (new Cleaner())->all() : (new Cleaner())->search($q);
        $this->json(['count' => count($rows), 'data' => $rows]);
    }
}