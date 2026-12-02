<?php
class HomeController extends Controller
{
    /** Public landing page (no login needed) */
    public function index(): void
    {
        $cleaners = (new Cleaner())->all();
        usort($cleaners, fn($a, $b) => $b['rating'] <=> $a['rating']); // best rated first
        $this->render('home/index', [
            'title'    => 'Home',
            'services' => (new Service())->all(),
            'cleaners' => array_slice($cleaners, 0, 3),
        ]);
    }

    /** Dashboard (login required) */
    public function dashboard(): void
    {
        Auth::requireLogin();
        $this->render('home/dashboard', [
            'title'    => 'Dashboard',
            'stats'    => (new Booking())->countByStatus(),
            'cleaners' => count((new Cleaner())->all()),
            'services' => count((new Service())->all()),
        ]);
    }
}