<?php
    class HocVien extends Controller{
        private $data = [];
        private $HocVienModel;
        private $LopHocModel;
        public function __construct(){
            // Kiểm tra quyền Admin
            if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
                header('Location: ' . _WEB_ROOT . '/admin/login');
                exit;
            }
            // Load model từ thư mục admin
            $this->HocVienModel = $this->model('admin', 'NguoiDungModel'); 
            $this->LopHocModel = $this->model('admin', 'LopHocModel');
        }

        public function index(){
            $this->data['title'] = 'Quản lý học viên';
            
            // Xử lý bộ lọc từ GET request
            $filters = [
                'Hoten' => $_GET['search'] ?? '',
                'Email' => $_GET['email'] ?? '',
                'Sdt'   => $_GET['sdt'] ?? '',
                'Malop' => $_GET['malop'] ?? '',
                'Trangthai' => $_GET['trangthai'] ?? '',
                'Gioitinh' => $_GET['gioitinh'] ?? '',
                'Ngaysinh' => $_GET['ngaysinh'] ?? '',
                'Vaitro' => 'Học viên',
                'Sort' => $_GET['sort'] ?? 'newest'
            ];

            $this->data['listHocVien'] = $this->HocVienModel->getNguoiDungWithFilters($filters);
            $this->data['listLopHoc'] = $this->LopHocModel->getAllLopHoc();
            $this->render('admin/hocvien/index', $this->data);
        }

        public function add(){
            
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $postData = $_POST;
                
                // Luồng phụ 1: Kiểm tra tính hợp lệ
                if (empty($postData['Hoten']) || !preg_match('/[0-9]/', $postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Họ tên không được chứa chữ số')); exit;
                }
                if(empty($postData['Hoten']) || htmlspecialchars($postData['Hoten']) !== $postData['Hoten'] || !preg_match('/^[\p{L}\s]+$/u', $postData['Hoten'])    ) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Họ tên không được chứa ký tự đặc biệt')); exit;
                }
                if (!isset($postData['Gioitinh']) || empty($postData['Gioitinh'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Chưa chọn giới tính')); exit;
                }
                if (empty($postData['SDT']) || !preg_match('/^[0-9]{10}$/', $postData['SDT'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Số điện thoại không hợp lệ (phải có 10 chữ số)')); exit;
                }
                if (empty($postData['Ngaysinh'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Chưa chọn ngày sinh')); exit;
                }
                if (!empty($postData['Ngaysinh'])) {
                    $dob = new DateTime($postData['Ngaysinh']);
                    $now = new DateTime();
                    $age = $now->diff($dob)->y;
                    if ($dob > $now || $age < 15 || $age > 28) {
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Ngày sinh không hợp lệ (Học viên phải từ 15-28 tuổi)')); exit;
                    }
                }
                if (!filter_var($postData['Email'], FILTER_VALIDATE_EMAIL)) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Email không hợp lệ')); exit;
                }

                // Kiểm tra Tên tài khoản (Email) tồn tại
                if ($this->HocVienModel->checkExistAccount($postData['Email'] ?? '')) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Tên tài khoản đã tồn tại.'));
                    exit;
                }

                // Chuẩn bị dữ liệu lưu vào bảng nguoidung
                $malop = $postData['Malop'] ?? [];
                unset($postData['Malop']); 
                
                $postData['Vaitro'] = 'Học viên';
                $postData['Ngaytao'] = date('Y-m-d'); // Ngày đăng ký học
                $postData['Matkhau'] = $postData['Matkhau'] ?? '123456'; // Mật khẩu mặc định
                $postData['Matkhau'] = password_hash($postData['Matkhau'], PASSWORD_DEFAULT); // Hash mật khẩu
                
                $hocvienId = $this->HocVienModel->addNguoiDung($postData);
                if ($hocvienId) {
                    // Lưu quan hệ học viên - lớp học
                    if(!empty($malop)) {
                        $this->HocVienModel->assignClasses($hocvienId, $malop);
                    }
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien');
                    exit;
                }
            } 
            // If not a POST request, or if POST fails before redirect, it will typically fall through
            // and the user will remain on the previous page (likely the index page with the modal).
            // Error/success messages are handled via GET parameters.
        }

        public function import() { // Renamed from importExcel to match form action
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['excelFile'])) {
                $file = $_FILES['excelFile'];

                // Validate file upload
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Lỗi tải lên file: ' . $file['error']));
                    exit;
                }

                $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $allowedExtensions = ['xlsx', 'xls'];

                if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Chỉ chấp nhận file Excel (.xlsx, .xls).'));
                    exit;
                }

                // Move uploaded file to a temporary location
                $tempFilePath = $file['tmp_name'];

                // Load PhpSpreadsheet library
                // Make sure you have installed it via Composer: composer require phpoffice/phpspreadsheet
                // And your App.php or index.php includes Composer's autoloader: require_once 'vendor/autoload.php';
                try {
                    // Nạp autoloader của Composer để sử dụng thư viện PhpSpreadsheet
                    if (file_exists(_DIR_ROOT . '/vendor/autoload.php')) {
                        require_once _DIR_ROOT . '/vendor/autoload.php';
                    }

                    // Sử dụng identify để kiểm tra định dạng file thực tế trước khi load
                    $readerType = \PhpOffice\PhpSpreadsheet\IOFactory::identify($tempFilePath);
                    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($readerType);
                    $spreadsheet = $reader->load($tempFilePath);
                    $worksheet = $spreadsheet->getActiveSheet();
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();

                    if ($highestRow < 2) {
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('File Excel không có dữ liệu (trống hoặc chỉ có dòng tiêu đề).'));
                        exit;
                    }

                    // Read header row to map columns
                    $header = $worksheet->rangeToArray('A1:' . $highestColumn . '1', NULL, TRUE, FALSE)[0];

                    // Define expected column headers and their internal field names
                    $columnMap = [
                        'Họ tên' => 'Hoten',
                        'Email' => 'Email',
                        'Số điện thoại' => 'SDT',
                        'Ngày sinh' => 'Ngaysinh',
                        'Giới tính' => 'Gioitinh',
                        'Tên lớp' => 'Tenlop' // Assuming class name is provided in Excel
                    ];

                    $requiredColumns = ['Họ tên', 'Email', 'Số điện thoại', 'Ngày sinh', 'Giới tính'];
                    $missingColumns = [];
                    foreach ($requiredColumns as $reqCol) {
                        if (!in_array($reqCol, $header)) {
                            $missingColumns[] = $reqCol;
                        }
                    }
                    if (!empty($missingColumns)) {
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('File Excel thiếu các cột bắt buộc: ' . implode(', ', $missingColumns)));
                        exit;
                    }

                    $importedCount = 0;
                    $errors = [];

                    for ($row = 2; $row <= $highestRow; $row++) { // Start from row 2 to skip header
                        $rowData = $worksheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE)[0];
                        $studentData = [];
                        $classNames = [];

                        foreach ($header as $colIndex => $colName) {
                            $mappedName = $columnMap[$colName] ?? null;
                            if ($mappedName) {
                                $cellValue = isset($rowData[$colIndex]) ? trim((string)$rowData[$colIndex]) : '';

                                if ($mappedName === 'Tenlop') {
                                    $classNames[] = $cellValue;
                                } else {
                                    $studentData[$mappedName] = $cellValue;
                                }
                            }
                        }

                        // Basic validation for student data
                        if (empty($studentData['Hoten']) || empty($studentData['Email']) || empty($studentData['SDT']) || empty($studentData['Ngaysinh']) || empty($studentData['Gioitinh'])) {
                            $errors[] = "Dòng {$row}: Thiếu thông tin bắt buộc.";
                            continue;
                        }
                        if (preg_match('/[0-9]/', $studentData['Hoten'])) {
                            $errors[] = "Dòng {$row}: Họ tên '{$studentData['Hoten']}' không được chứa chữ số.";
                            continue;
                        }
                        if(preg_match('/^[\p{L}\s]+$/u', $studentData['Hoten']) === 0) {
                            $errors[] = "Dòng {$row}: Họ tên '{$studentData['Hoten']}' không được chứa ký tự đặc biệt.";
                            continue;
                        }
                        if (!filter_var($studentData['Email'], FILTER_VALIDATE_EMAIL)) {
                            $errors[] = "Dòng {$row}: Email không hợp lệ.";
                            continue;
                        }
                        if ($this->HocVienModel->checkExistAccount($studentData['Email'])) {
                            $errors[] = "Dòng {$row}: Email '{$studentData['Email']}' đã tồn tại.";
                            continue;
                        }

                        $studentData['Vaitro'] = 'Học viên';
                        $studentData['Ngaytao'] = date('Y-m-d');
                        $studentData['Matkhau'] = '123456'; // Default password

                        $hocvienId = $this->HocVienModel->addNguoiDung($studentData);
                        if ($hocvienId) {
                            $malopIds = [];
                            foreach ($classNames as $tenlop) {
                                if (!empty($tenlop)) {
                                    $malop = $this->LopHocModel->getMalopByTenlop($tenlop);
                                    if ($malop) {
                                        $malopIds[] = $malop;
                                    } else {
                                        $errors[] = "Dòng {$row}: Lớp học '{$tenlop}' không tồn tại.";
                                    }
                                }
                            }
                            if (!empty($malopIds)) {
                                $this->HocVienModel->assignClasses($hocvienId, $malopIds);
                            }
                            $importedCount++;
                        } else {
                            $errors[] = "Dòng {$row}: Lỗi khi thêm học viên '{$studentData['Hoten']}'.";
                        }
                    }

                    if (!empty($errors)) {
                        $errorMessage = "Đã nhập thành công {$importedCount} học viên. Tuy nhiên, có lỗi ở các dòng sau: " . implode('; ', $errors);
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode($errorMessage));
                        exit;
                    } else {
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?success=' . urlencode("Đã nhập thành công {$importedCount} học viên từ file Excel."));
                        exit;
                    }

                } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Lỗi đọc file Excel: ' . $e->getMessage()));
                    exit;
                } catch (Exception $e) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Lỗi hệ thống: ' . $e->getMessage()));
                    exit;
                }
            } else {
                header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Không có file nào được tải lên hoặc phương thức không hợp lệ.'));
                exit;
            }
        }

        public function edit(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['Manguoidung'] ?? '';
                $postData = $_POST;

                // Kiểm tra tính hợp lệ dữ liệu
                if (empty($postData['Hoten']) || mb_strlen($postData['Hoten']) < 3 || preg_match('/[0-9]/', $postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Họ tên phải từ 3 ký tự trở lên và không chứa chữ số')); exit;
                }
                    if(htmlspecialchars($postData['Hoten']) !== $postData['Hoten'] || preg_match('/^[\p{L}\s]+$/u', $postData['Hoten'])) {
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Họ tên không được chứa ký tự đặc biệt')); exit;
                    }
                if (empty($postData['SDT']) || !preg_match('/^[0-9]{10}$/', $postData['SDT'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Số điện thoại không hợp lệ (10 chữ số)')); exit;
                }
                if (!filter_var($postData['Email'], FILTER_VALIDATE_EMAIL)) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Email không hợp lệ')); exit;
                }

                // Kiểm tra ngày sinh hợp lý (Từ 5 - 100 tuổi)
                if (!empty($postData['Ngaysinh'])) {
                    $dob = new DateTime($postData['Ngaysinh']);
                    $now = new DateTime();
                    $age = $now->diff($dob)->y;
                    if ($dob > $now || $age < 15 || $age > 28) {
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Ngày sinh không hợp lệ (Học viên phải từ 15-28 tuổi)')); 
                        exit;
                    }
                } else {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Vui lòng chọn ngày sinh')); exit;
                }

                $malop = $postData['Malop'] ?? [];
                // Loại bỏ Malop để tránh lỗi khi cập nhật bảng nguoidung
                unset($postData['Malop']);
                
                if (!empty($postData['Matkhau'])) {
                    $postData['Matkhau'] = password_hash($postData['Matkhau'], PASSWORD_DEFAULT); // Hash mật khẩu nếu được cung cấp
                }

                $check = $this->HocVienModel->updateNguoiDung($id, $postData);
                $this->HocVienModel->syncClasses($id, $malop);
                
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien');
                    exit;
                }
            }
        }

        public function toggleStatus($id) {
            $status = $_POST['status'] ?? 'Khóa';
            $this->HocVienModel->updateStatus($id, $status);
            header('Location: ' . _WEB_ROOT . '/admin/hocvien');
            exit;
        }

        public function delete($id){
            $this->HocVienModel->deleteNguoiDung($id);
            header('Location: ' . _WEB_ROOT . '/admin/hocvien');
            exit;
        }
    }