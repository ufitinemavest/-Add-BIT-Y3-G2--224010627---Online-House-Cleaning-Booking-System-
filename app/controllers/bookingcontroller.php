<?php
class BookingController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $model = new Booking();
        $bookings = Auth::isAdmin() ? $model->all() : $model->allForUser(Auth::user()['id']);
        $this->render('bookings/index', ['title' => 'Bookings', 'bookings' => $bookings]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->handleForm(null);
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $booking = (new Booking())->find((int)($_GET['id'] ?? 0));
        if (!$booking) { flash('error', 'Booking not found.'); redirect('booking/index'); }
        if (!Auth::isAdmin() && (int)$booking['user_id'] !== Auth::user()['id']) {
            http_response_code(403);
            exit('403 - You cannot edit another account\'s booking.');
        }
        $this->handleForm($booking);
    }

    private function handleForm(?array $booking): void
    {
        $model    = new Booking();
        $cleaners = (new Cleaner())->all();
        $services = (new Service())->all();
        $id       = $booking ? (int)$booking['booking_id'] : 0;
        $isAdmin  = Auth::isAdmin();

        if ($this->isPost()) {
            Csrf::verify();
            $name      = trim($_POST['client_name'] ?? '');
            $phone     = trim($_POST['client_phone'] ?? '');
            $cleanerId = (int)($_POST['cleaner_id'] ?? 0);
            $serviceId = (int)($_POST['service_id'] ?? 0);
            $dateRaw   = trim($_POST['booking_date'] ?? '');
            // clients can never choose a status: new bookings are "pending"
            $status    = $isAdmin ? ($_POST['status'] ?? 'pending')
                                  : ($booking ? $booking['status'] : 'pending');

            $v = new Validator();
            $v->required('client_name', $name, 'Client name')->length('client_name', $name, 'Client name', 2, 100)
              ->required('client_phone', $phone, 'Phone')->phone('client_phone', $phone)
              ->inList('status', $status, Booking::STATUSES, 'Status');

            $svc = (new Service())->find($serviceId);
            $cl  = (new Cleaner())->find($cleanerId);
            if (!$cl)  $v->add('cleaner_id', 'Choose a valid cleaner.');
            if (!$svc) $v->add('service_id', 'Choose a valid service.');

            // datetime-local sends "2026-12-01T09:00"
            $date = str_replace('T', ' ', $dateRaw);
            if (strlen($date) === 16) $date .= ':00';
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', $date);
            if (!$dt || $dt->format('Y-m-d H:i:s') !== $date) {
                $v->add('booking_date', 'Choose a valid date and time.');
            } elseif (!$booking && $dt < new DateTime()) {
                $v->add('booking_date', 'Booking date must be in the future.');
            }

            if (!$v->fails() && $status !== 'cancelled' &&
                $model->hasConflict($cleanerId, $date, (float)$svc['duration_hours'], $id)) {
                $v->add('cleaner_id', 'This cleaner is already booked for that time slot.');
            }

            if (!$v->fails()) {
                $data = ['user_id' => Auth::user()['id'], 'client_name' => $name, 'client_phone' => $phone, 'cleaner_id' => $cleanerId,
                         'service_id' => $serviceId, 'booking_date' => $date, 'status' => $status];
                if ($booking) {
                    $model->update($id, $data);
                    flash('success', 'Booking updated.');
                } else {
                    $model->create($data);
                    flash('success', 'Booking created successfully.');
                }
                redirect('booking/index');
            }
            $this->keepOld();
            $this->render('bookings/form', compact('booking', 'cleaners', 'services') +
                ['title' => 'Booking', 'errors' => $v->errors(), 'isAdmin' => $isAdmin]);
            return;
        }
        $this->render('bookings/form', compact('booking', 'cleaners', 'services') +
            ['title' => $booking ? 'Edit Booking' : 'New Booking', 'errors' => [], 'isAdmin' => $isAdmin]);
    }

    public function delete(): void
    {
        Auth::requireLogin();
        if (!$this->isPost()) redirect('booking/index');
        Csrf::verify();
        $model = new Booking();
        $id = (int)($_POST['id'] ?? 0);
        $booking = $model->find($id);
        if (!$booking) { flash('error', 'Booking not found.'); redirect('booking/index'); }
        if (!Auth::isAdmin() && (int)$booking['user_id'] !== Auth::user()['id']) {
            http_response_code(403);
            exit('403 - You cannot delete another account\'s booking.');
        }
        $model->delete($id);
        flash('success', 'Booking deleted.');
        redirect('booking/index');
    }
}