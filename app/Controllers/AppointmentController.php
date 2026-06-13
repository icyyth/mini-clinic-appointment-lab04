<?php
namespace App\Controllers;

class AppointmentController {
    private string $storage = __DIR__ . '/../../storage/appointments.json';
    private array $specialties = ['Nội khoa', 'Ngoại khoa', 'Nhi khoa', 'Da liễu'];

    public function create() {
        view('appointments/create', [
            'specialties' => $this->specialties,
            'old' => flash_get('old', []),
            'errors' => flash_get('errors', [])
        ]);
    }

    public function store() {
        $data = [
            'name'    => trim($_POST['name'] ?? ''),
            'phone'   => trim($_POST['phone'] ?? ''), // Thêm SĐT
            'email'   => trim($_POST['email'] ?? ''),
            'specialty' => $_POST['specialty'] ?? '',
            'website' => $_POST['website'] ?? '' // Honeypot
        ];

        $errors = [];
        if (!empty($data['website'])) $errors['_global'] = "Phát hiện hành vi Bot!";
        
        // Rate limit 5s
        if (isset($_SESSION['last_submit']) && (time() - $_SESSION['last_submit'] < 5)) {
            $errors['_global'] = "Vui lòng đợi vài giây trước khi gửi lại.";
        }

        // Validation
        if (empty($data['name'])) $errors['name'] = "Tên không được để trống.";
        if (!preg_match('/^[0-9]{10,11}$/', $data['phone'])) $errors['phone'] = "SĐT phải là số (10-11 số).";
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = "Email sai định dạng.";
        if (!in_array($data['specialty'], $this->specialties)) $errors['specialty'] = "Chuyên khoa không hợp lệ.";

        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', $data);
            redirect('/appointments/create');
        }

        // Lưu dữ liệu
        $items = json_decode(file_get_contents($this->storage), true) ?: [];
        $items[] = array_merge($data, [
            'id' => time(), 
            'created_at' => date('Y-m-d H:i')
        ]);
        file_put_contents($this->storage, json_encode($items, JSON_PRETTY_PRINT));

        $_SESSION['last_submit'] = time();
        flash_set('success', 'Đặt lịch khám thành công!');
        redirect('/appointments');
    }

    public function index() {
        $items = json_decode(file_get_contents($this->storage), true) ?: [];
        view('appointments/index', ['items' => $items, 'success' => flash_get('success')]);
    }
}