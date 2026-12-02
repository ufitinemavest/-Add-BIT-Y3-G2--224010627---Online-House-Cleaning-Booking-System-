<?php
class ServiceController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $this->render('services/index', ['title' => 'Services', 'services' => (new Service())->all()]);
    }

    public function create(): void
    {
        Auth::requireLogin();
        $this->handleForm(null);
    }

    public function edit(): void
    {
        Auth::requireLogin();
        $service = (new Service())->find((int)($_GET['id'] ?? 0));
        if (!$service) { flash('error', 'Service not found.'); redirect('service/index'); }
        $this->handleForm($service);
    }

    private function handleForm(?array $service): void
    {
        $model = new Service();
        $id = $service ? (int)$service['service_id'] : 0;

        if ($this->isPost()) {
            Csrf::verify();
            $name  = trim($_POST['name'] ?? '');
            $price = $_POST['price'] ?? '';
            $hours = $_POST['duration_hours'] ?? '';

            $v = new Validator();
            $v->required('name', $name, 'Service name')->length('name', $name, 'Service name', 3, 100)
              ->required('price', $price, 'Price')->numberBetween('price', $price, 'Price', 0, 99999999)
              ->required('duration_hours', $hours, 'Duration')->numberBetween('duration_hours', $hours, 'Duration', 0.5, 24);
            if (!$v->fails() && $model->nameExists($name, $id)) $v->add('name', 'A service with this name already exists.');

            if (!$v->fails()) {
                $service ? $model->update($id, $name, (float)$price, (float)$hours)
                         : $model->create($name, (float)$price, (float)$hours);
                flash('success', $service ? 'Service updated.' : 'Service added.');
                redirect('service/index');
            }
            $this->keepOld();
            $this->render('services/form', ['title' => 'Service', 'service' => $service, 'errors' => $v->errors()]);
            return;
        }
        $this->render('services/form', ['title' => $service ? 'Edit Service' : 'Add Service', 'service' => $service, 'errors' => []]);
    }

    public function delete(): void
    {
        Auth::requireLogin();
        if (!$this->isPost()) redirect('service/index');
        Csrf::verify();
        $id = (int)($_POST['id'] ?? 0);
        $model = new Service();
        if ($model->bookingCount($id) > 0) {
            flash('error', 'Cannot delete: this service is used by existing bookings.');
        } else {
            $model->delete($id);
            flash('success', 'Service deleted.');
        }
        redirect('service/index');
    }
}