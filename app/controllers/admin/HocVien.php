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
                'Ngaytao' => $_GET['ngaytao'] ?? '',    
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
                if (!preg_match('/^[\p{L}\s]{3,}$/u', $postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Họ tên từ 3 ký tự trở lên, không chứa chữ số hay ký tự đặc biệt')); exit;
                }
                if (!isset($postData['Gioitinh']) || empty($postData['Gioitinh'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Vui lòng chọn giới tính')); exit;
                }
                if (empty($postData['SDT']) || !preg_match('/^[0-9]{10}$/', $postData['SDT'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Vui lòng nhập số điện thoại hợp lệ (10 chữ số)')); exit;
                }
                if (empty($postData['Ngaysinh'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Vui lòng chọn ngày sinh')); exit;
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
                
                
                unset($postData['addNgaytao']); // Loại bỏ trường ngày tạo từ form vì sẽ tự động gán
                $postData['Vaitro'] = 'Học viên';
                if (empty($postData['Ngaytao'])) {
                    $postData['Ngaytao'] = date('Y-m-d'); // Ngày đăng ký học mặc định
                }
               //mật khẩu mặc định là 123456, không đổi
                $postData['Matkhau'] = password_hash('123456', PASSWORD_DEFAULT); // Hash mật khẩu mặc định để bảo mật
                
                $hocvienId = $this->HocVienModel->addNguoiDung($postData);
                if ($hocvienId) {
                    // Lưu quan hệ học viên - lớp học
                    if(!empty($malop)) {
                        $this->HocVienModel->assignClasses($hocvienId, $malop);
                    }
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?success=' . urlencode('Thêm học viên thành công'));
                    exit;
                }
            } 
        }

        private function sendImportResponse($type, $message) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(['status' => $type, 'message' => $message]);
                exit;
            } else {
                $param = ($type === 'success') ? 'success=' : 'error=';
                header('Location: ' . _WEB_ROOT . '/admin/hocvien?' . $param . urlencode($message));
                exit;
            }
        }

        public function import() { 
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
                    // Tối ưu hóa: Chỉ đọc dữ liệu, không đọc định dạng để tiết kiệm RAM
                    $reader->setReadDataOnly(true);
                    $spreadsheet = $reader->load($tempFilePath);
                    $worksheet = $spreadsheet->getActiveSheet();
                    $highestRow = $worksheet->getHighestRow();
                    $highestColumn = $worksheet->getHighestColumn();

                    if ($highestRow < 2) {
                        $this->sendImportResponse('error', 'File Excel không có dữ liệu.');
                    }

                    // Read header row to map columns
                    $header = $worksheet->rangeToArray('A1:' . $highestColumn . '1', NULL, TRUE, FALSE)[0];

                    // Define expected column headers and their internal field names
                    $columnMap = [
                        'Mã học viên' => 'Manguoidung',
                        'Họ tên' => 'Hoten',
                        'Email' => 'Email',
                        'Số điện thoại' => 'SDT',
                        'Lớp học' => 'Tenlop',
                        'Giới tính' => 'Gioitinh',
                        'Ngày sinh' => 'Ngaysinh',
                        'Ngày tạo' => 'Ngaytao'
                    ];

                    $requiredColumns = ['Mã học viên', 'Họ tên', 'Email', 'Số điện thoại', 'Ngày sinh', 'Giới tính', 'Lớp học'];
                    $missingColumns = [];
                    foreach ($requiredColumns as $reqCol) {
                        if (!in_array($reqCol, array_map('trim', $header))) {
                            $missingColumns[] = $reqCol;
                        }
                    }
                    if (!empty($missingColumns)) {
                        $this->sendImportResponse('error', 'File Excel thiếu các cột: ' . implode(', ', $missingColumns));
                    }

                    $importedCount = 0;
                    $errors = [];

                    for ($row = 2; $row <= $highestRow; $row++) { // Start from row 2 to skip header
                        $studentData = [];
                        $classNames = [];

                        foreach ($header as $colIndex => $colName) {
                            $colName = trim((string)$colName); // Loại bỏ khoảng trắng ở tiêu đề cột
                            $mappedName = $columnMap[$colName] ?? null;
                            if ($mappedName) {
                                // Sử dụng mảng tọa độ [cột, hàng] thay cho getCellByColumnAndRow
                                $cell = $worksheet->getCell([$colIndex + 1, $row]);
                                
                                if (($mappedName === 'Ngaysinh' || $mappedName === 'Ngaytao') && \PhpOffice\PhpSpreadsheet\Shared\Date::isDateTime($cell)) {
                                    // Chuyển đổi số serial của Excel sang định dạng Y-m-d chuẩn
                                    $cellValue = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($cell->getValue())->format('Y-m-d');
                                } else {
                                    // Các trường khác lấy giá trị đã format hiển thị
                                    $cellValue = trim((string)$cell->getFormattedValue());
                                }

                                if ($mappedName === 'Tenlop') {
                                    $classNames[] = $cellValue;
                                } else {
                                    $studentData[$mappedName] = $cellValue;
                                }
                            }
                        }

                        // Basic validation for student data
                        // Kiểm tra các trường bắt buộc, loại bỏ 'Mã học viên' vì hệ thống tự tăng và 'Tenlop' vì nằm ở mảng riêng
                        if (empty($studentData['Hoten']) || empty($studentData['Email']) || empty($studentData['SDT']) || empty($studentData['Ngaysinh']) || empty($studentData['Gioitinh']) || empty(array_filter($classNames))) {
                            $errors[] = "Dòng {$row}: Thiếu thông tin bắt buộc.";
                            continue;
                        }

                        // Kiểm tra họ tên (giống add/edit)
                        if (!preg_match('/^[\p{L}\s]{3,}$/u', $studentData['Hoten'])) {
                            $errors[] = "Dòng {$row}: Họ tên '{$studentData['Hoten']}' phải từ 3 ký tự trở lên, không chứa chữ số hay ký tự đặc biệt.";
                            continue;
                        }

                        // Kiểm tra định dạng Email
                        if (!filter_var($studentData['Email'], FILTER_VALIDATE_EMAIL)) {
                            $errors[] = "Dòng {$row}: Email không hợp lệ.";
                            continue;
                        }
                        if ($this->HocVienModel->checkExistAccount($studentData['Email'])) {
                            $errors[] = "Dòng {$row}: Email '{$studentData['Email']}' đã tồn tại.";
                            continue;
                        }

                        // Kiểm tra độ tuổi (15-28 tuổi)
                        $dob = date_create($studentData['Ngaysinh']);
                        $now = new DateTime();
                        $age = $dob ? $now->diff($dob)->y : 0;
                        if (!$dob || $dob > $now || $age < 15 || $age > 28) {
                            $errors[] = "Dòng {$row}: Ngày sinh '{$studentData['Ngaysinh']}' không hợp lệ (Học viên phải từ 15-28 tuổi).";
                            continue;
                        }

                        $studentData['Vaitro'] = 'Học viên';
                        if (empty($studentData['Ngaytao'])) {
                            $studentData['Ngaytao'] = date('Y-m-d');
                        }
                        $studentData['Matkhau'] = password_hash('123456', PASSWORD_DEFAULT); // Hash mật khẩu bảo mật
                        unset($studentData['Manguoidung']); // Xóa ID để hệ thống tự tăng khi thêm mới
                        $studentData['Matkhau'] = !empty($studentData['Matkhau']) ? password_hash($studentData['Matkhau'], PASSWORD_DEFAULT) : $studentData['Matkhau'];

                        // Kiểm tra ràng buộc logic: Email trùng trong file hoặc DB
                        if ($this->HocVienModel->checkExistAccount($studentData['Email'])) {
                            $errors[] = "Dòng {$row}: Email '{$studentData['Email']}' đã tồn tại trên hệ thống.";
                            continue;
                        }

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
                        $this->sendImportResponse('error', $errorMessage);
                    } else {
                        $this->sendImportResponse('success', "Đã nhập thành công {$importedCount} học viên.");
                    }

                } catch (\PhpOffice\PhpSpreadsheet\Exception $e) {
                    $this->sendImportResponse('error', 'Lỗi Excel: ' . $e->getMessage());
                } catch (Exception $e) {
                    $this->sendImportResponse('error', 'Lỗi hệ thống: ' . $e->getMessage());
                }
            } else {
                $this->sendImportResponse('error', 'Yêu cầu không hợp lệ.');
            }
        }
        public function exportTemplate() {
            // Nạp autoloader của Composer để sử dụng các class của PhpSpreadsheet
            if (file_exists(_DIR_ROOT . '/vendor/autoload.php')) {
                require_once _DIR_ROOT . '/vendor/autoload.php';
            }

            // Tạo file Excel mẫu
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Mẫu nhập học viên');

            // Thiết lập tiêu đề các cột
            $headers = ['Mã học viên', 'Họ tên', 'Email', 'Số điện thoại', 'Ngày sinh', 'Giới tính', 'Lớp học', 'Ngày tạo', 'Trạng thái'];
            foreach ($headers as $index => $headerTitle) {
                $sheet->setCellValue([$index + 1, 1], $headerTitle);
            }

            // Lấy danh sách 10 học viên mới nhất từ database để làm dữ liệu mẫu
            $filters = ['Vaitro' => 'Học viên', 'Sort' => 'newest'];
            $students = $this->HocVienModel->getNguoiDungWithFilters($filters);
            $sampleStudents = array_slice($students, 0, 10);

            $row = 2;
            foreach ($sampleStudents as $hv) {
                $sheet->setCellValue('A' . $row, $hv['Manguoidung']);
                $sheet->setCellValue('B' . $row, $hv['Hoten']);
                $sheet->setCellValue('C' . $row, $hv['Email']);
                $sheet->setCellValue('D' . $row, $hv['SDT']);
                $sheet->setCellValue('E' . $row, $hv['Ngaysinh']);
                $sheet->setCellValue('F' . $row, $hv['Gioitinh']);
                $sheet->setCellValue('G' . $row, $hv['Tenlop'] ?? '');
                $sheet->setCellValue('H' . $row, $hv['Ngaytao']);
                $sheet->setCellValue('I' . $row, $hv['Trangthai']);

                $row++;
            }

            // Định dạng: in đậm dòng tiêu đề và tự động giãn độ rộng cột
            $sheet->getStyle('A1:I1')->getFont()->setBold(true);
            foreach(range('A','I') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            // Gửi file về trình duyệt để tải xuống
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="mau_import_hocvien.xlsx"');
            header('Cache-Control: max-age=0');
            
            $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save('php://output');
            exit;
        }
        public function edit(){
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $id = $_POST['Manguoidung'] ?? '';
                $postData = $_POST;

                // Kiểm tra tính hợp lệ dữ liệu
               
                if (!preg_match('/^[\p{L}\s]{3,}$/u', $postData['Hoten'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Họ tên phải từ 3 ký tự trở lên và không chứa chữ số hay ký tự đặc biệt')); exit;
                    }
                if (empty($postData['SDT']) || !preg_match('/^[0-9]{10}$/', $postData['SDT'])) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Vui lòng nhập số điện thoại hợp lệ (10 chữ số)')); exit;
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

                // Kiểm tra ngày tạo (ngày đăng ký)
                if (!empty($postData['Ngaytao'])) {
                    if (!strtotime($postData['Ngaytao'])) {
                        header('Location: ' . _WEB_ROOT . '/admin/hocvien?error=' . urlencode('Ngày đăng ký không hợp lệ')); exit;
                    }
                } else {
                    $postData['Ngaytao'] = date('Y-m-d');
                }

                unset($postData['Ngaydangky']);

                $malop = $postData['Malop'] ?? [];
                // Loại bỏ Malop để tránh lỗi khi cập nhật bảng nguoidung
                unset($postData['Malop']);
                
                if (!empty($postData['Matkhau'])) {
                    $postData['Matkhau'] = password_hash($postData['Matkhau'], PASSWORD_DEFAULT); // Hash mật khẩu nếu được cung cấp
                }

                $check = $this->HocVienModel->updateNguoiDung($id, $postData);
                $this->HocVienModel->syncClasses($id, $malop);
                
                if ($check) {
                    header('Location: ' . _WEB_ROOT . '/admin/hocvien?success=' . urlencode('Cập nhật thông tin học viên thành công'));
                    exit;
                }
            }
        }

        public function toggleStatus($id) {
            $status = $_POST['status'] ?? 'Khóa';
            $this->HocVienModel->updateStatus($id, $status);
            header('Location: ' . _WEB_ROOT . '/admin/hocvien?success=' . urlencode('Cập nhật trạng thái học viên thành công'));
            exit;
        }

        public function delete($id){
            $this->HocVienModel->deleteNguoiDung($id);
            header('Location: ' . _WEB_ROOT . '/admin/hocvien?success=' . urlencode('Xóa học viên thành công'));
            exit;
        }
    }