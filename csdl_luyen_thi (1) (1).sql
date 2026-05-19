-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th5 19, 2026 lúc 06:54 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `csdl_luyen_thi`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cauhoi`
--

CREATE TABLE `cauhoi` (
  `Macauhoi` int(11) NOT NULL,
  `Noidung` text NOT NULL,
  `Hinhanh` varchar(255) DEFAULT NULL,
  `Dokho` enum('Nhận biết','Thông hiểu','VD','VDC') NOT NULL,
  `Dangcauhoi` enum('Trắc nghiệm','Điền đáp án','Nhận định') NOT NULL,
  `Loigiai` text DEFAULT NULL,
  `HinhanhLoigiai` varchar(255) DEFAULT NULL,
  `Trangthai` enum('Bản nháp','Đã phát hành','Lưu trữ') DEFAULT 'Bản nháp',
  `Magiaovien` int(11) NOT NULL,
  `Machuyende` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cauhoi`
--

INSERT INTO `cauhoi` (`Macauhoi`, `Noidung`, `Hinhanh`, `Dokho`, `Dangcauhoi`, `Loigiai`, `HinhanhLoigiai`, `Trangthai`, `Magiaovien`, `Machuyende`) VALUES
(1, 'Cho hình lăng trụ ABC.A\'B\'C\' (xem hình dưới). Phát biểu nào sau đây là đúng?', 'public/uploads/giaovien/images/cauhoi/q_1_69ef7d74385ba.png', 'Nhận biết', 'Trắc nghiệm', '\\[\\begin{cases}A\'C\' \\parallel AC \\\\\\overrightarrow{A\'C\'} = \\overrightarrow{AC}\\end{cases}\\Rightarrow \\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BA} + \\overrightarrow{AC} = \\overrightarrow{BC}.\\]', NULL, 'Đã phát hành', 11, 2),
(2, 'Cho hình hộp ABCD.A\'B\'C\'D\' (xem hình dưới). Đường thẳng AB song song với mặt phẳng nào sau đây?', 'public/uploads/giaovien/images/cauhoi/q_2_69ef84e08283e.png', 'Nhận biết', 'Trắc nghiệm', 'Vì \\[\\begin{cases}AB \\parallel A\'B\' \\\\A\'B\' \\subset (A\'B\'C\'D\')\\end{cases}\\Rightarrow AB \\parallel (A\'B\'C\'D\').\\]', NULL, 'Đã phát hành', 11, 2),
(3, 'Một người chia thời lượng (đơn vị: giây) thực hiện các cuộc gọi điện thoại của mình trong một tuần thành sáu nhóm và lập bảng tần số ghép nhóm như sau.', 'public/uploads/giaovien/images/cauhoi/q_3_69ef870c1152e.png', 'Thông hiểu', 'Trắc nghiệm', 'Ta có \\(n = 40\\).\nKiểm tra \\(\\frac{3n}{4} = 30 \\rightarrow Q_3 = \\frac{x_{30} + x_{31}}{2} \\Rightarrow Q_3 \\in [120; 160)\\).\nVậy \\[Q_3 = 120 + \\frac{\\frac{3}{4} \\cdot 40 - (11 + 10 + 6)}{8} \\cdot 40 = 135.\\]', NULL, 'Đã phát hành', 11, 3),
(4, 'Trong không gian \\(Oxyz\\), cho đường thẳng \\((d)\\): \\[\\frac{x-3}{4} = \\frac{y+2}{-5} = \\frac{z-1}{2}.\\] Vectơ nào sau đây là một vectơ chỉ phương của đường thẳng \\((d)\\)?', NULL, 'Nhận biết', 'Trắc nghiệm', 'Quan sát các hệ số mẫu số, ta có vectơ chỉ phương là \\(\\vec{v}=(4;-5;2)\\).', NULL, 'Đã phát hành', 11, 2),
(5, 'Họ nguyên hàm của hàm số \\(f(x) = x^2\\) là', NULL, 'Nhận biết', 'Trắc nghiệm', '\\[ \\int x^2 \\, dx = \\frac{1}{3}x^3 + C. \\]\r\n', NULL, 'Đã phát hành', 11, 1),
(6, 'Cho cấp số cộng \\((u_n)\\) có \\(u_1 = 4\\) và công sai \\(d = -3\\). Giá trị của \\(u_5\\) bằng', NULL, 'Nhận biết', 'Trắc nghiệm', 'Ta có \\(u_5 = u_1 + 4d = 4 + 4 \\cdot (-3) = -8\\).', NULL, 'Đã phát hành', 11, 1),
(7, 'Tập nghiệm của phương trình \\(\\sin x = 0\\).', NULL, 'Nhận biết', 'Trắc nghiệm', '\\(\\sin x = 0 \\Leftrightarrow x = k\\pi, k \\in \\mathbb{Z}\\).', NULL, 'Đã phát hành', 11, 1),
(8, 'Trong mặt phẳng với hệ tọa độ \\(Oxy\\), diện tích \\(S\\) của hình phẳng giới hạn bởi đồ thị của hàm số \\(y = 2x - 3\\), trục hoành và hai đường thẳng \\(x = 1, x = 2\\) được xác định bằng công thức', NULL, 'Nhận biết', 'Trắc nghiệm', 'Diện tích \\(S\\) của hình phẳng được giới hạn bởi các đường đã cho được xác định bởi công thức \\(S = \\int_{1}^{2} |2x - 3| \\, dx\\).', NULL, 'Đã phát hành', 11, 1),
(9, 'Trong không gian \\(Oxyz\\), mặt phẳng đi qua điểm \\(A(2;1;-4)\\) nhận \\(\\vec{n} = (3;2;-1)\\) làm một vectơ pháp tuyến có phương trình là', NULL, 'Nhận biết', 'Trắc nghiệm', 'Phương trình mặt phẳng đi qua điểm \\(A(2;1;-4)\\) nhận \\(\\vec{n} = (3;2;-1)\\) làm một vectơ pháp tuyến có phương trình là \\(3(x-2) + 2(y-1) - (z+4) = 0\\).', NULL, 'Đã phát hành', 11, 2),
(10, 'Nghiệm của phương trình \\(\\log_3 (2x - 1) = 2\\) là', NULL, 'Thông hiểu', 'Trắc nghiệm', 'Điều kiện: \\(2x - 1 > 0 \\Leftrightarrow x > \\frac{1}{2}\\). \\(\\log_3 (2x - 1) = 2 \\Leftrightarrow 2x - 1 = 9 \\Leftrightarrow x = 5\\) (TMĐK). Vậy nghiệm của phương trình \\(x = 5\\).', NULL, 'Đã phát hành', 11, 1),
(11, 'Cho hàm số \\(y = \\frac{ax + b}{cx + d} \\ (ac \\neq 0, ad - bc \\neq 0)\\) có đồ thị như hình dưới.', 'public/uploads/giaovien/images/cauhoi/q_11_69f01e75381d2.png', 'Thông hiểu', 'Trắc nghiệm', 'Đường tiệm cận đứng của đồ thị hàm số đã cho có phương trình là \\(x = -1\\).', NULL, 'Đã phát hành', 11, 1),
(12, 'Cho hình chóp \\(S.ABC\\) có \\(SA\\) vuông góc với mặt phẳng \\((ABC)\\), tam giác \\(ABC\\) vuông tại \\(A\\) và \\(SA = 3\\), \\(AB = 4\\), \\(AC = 5\\). Thể tích của khối chóp \\(S.ABC\\) bằng', NULL, 'Thông hiểu', 'Trắc nghiệm', 'Thể tích của khối chóp \\(S.ABC\\) bằng \\(V = \\tfrac{1}{3} \\cdot \\left( \\tfrac{1}{2} \\cdot 4 \\cdot 5 \\right) \\cdot 3 = 10\\).', NULL, 'Đã phát hành', 11, 2),
(13, 'Cho hàm số \\(f(x) = x^3 - 12x - 8\\).', NULL, 'Thông hiểu', 'Nhận định', 'a) Hàm số đã cho có đạo hàm là \\(f\'(x) = 3x^2 - 12\\). \\(f(x) = x^3 - 12x - 8\\). Ta có: \\(f\'(x) = 3x^2 - 12\\). Chọn ĐÚNG. \r\nb) Phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{2\\}\\). Ta có: \\(f\'(x) = 3x^2 - 12\\). \\(f\'(x) = 0 \\Leftrightarrow \\left[ \\begin{array}{l} x = 2 \\\\ x = -2 \\end{array} \\right.\\). Suy ra phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{-2; 2\\}\\). \r\nChọn SAI.\r\n(c) \\(f(2) = 24\\).\r\n\\(f(2) = -24 \\neq 24\\).\r\nChọn SAI.\r\n(d) Giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(24\\).\r\n\\(f(x) = x^3 - 12x - 8\\).\r\nXét hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\).\r\nTa có: \\(f\'(x) = 3x^2 - 12\\).\r\n\\(f\'(x) = 0 \\Leftrightarrow \\left[ \\begin{array}{l} x = 2 \\in [-3;3] \\\\ x = -2 \\in [-3;3] \\end{array} \\right.\\).\r\nMà \\(f(-3) = 1; f(-2) = 8; f(2) = -24; f(3) = -17\\).\r\nSuy ra giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(8\\).\r\nChọn SAI.', NULL, 'Đã phát hành', 11, 1),
(14, 'Đối với ngành nuôi trồng thủy sản, việc kiểm soát lượng thuốc tồn dư trong nước là một nhiệm vụ quan trọng nhằm đáp ứng các tiêu chuẩn an toàn về môi trường. Khi nghiên cứu một loại thuốc trị bệnh trong nuôi trồng thủy sản, người ta sử dụng thuốc đó một lần và theo dõi nồng độ thuốc tồn dư trong nước kể từ lúc sử dụng thuốc. Kết quả cho thấy nồng độ thuốc \\(y(t)\\) (mg/lít) tại thời điểm \\(t \\geq 0\\) thỏa mãn \\(y\'(t) = k \\cdot y(t)\\).', NULL, 'VD', 'Nhận định', '(a) \\(g(t) = k \\cdot t + C \\ (t \\geq 0)\\) với \\(C\\) là một hằng số xác định.\r\nDo \\(y\'(t) = k \\cdot y(t) \\ (t \\geq 0)\\) nên \\(\\int \\frac{y\'(t)}{y(t)} \\, dt = k \\cdot t + C\\).\r\nSuy ra \\(\\ln y(t) = k \\cdot t + C = g(t)\\).\r\nChọn ĐÚNG.\r\n(b) \\(k = \\frac{\\ln 2}{6}\\).\r\nTa có: \\(t = 6\\) thì \\(y(t) = 2\\) nên \\(g(t) = \\ln 2\\).\r\n\\(t = 12\\) thì \\(y(t) = 1\\) nên \\(g(t) = 0\\).\r\nNên \\(\\begin{cases} 6k + C = \\ln 2 \\\\ 12k + C = 0 \\end{cases}\\).\r\nNên \\(k = \\frac{-C}{12}\\) suy ra \\(6 \\cdot \\frac{-C}{12} + C = \\ln 2 \\Leftrightarrow \\frac{1}{2}C = \\ln 2 \\Leftrightarrow C = 2\\ln 2\\). Suy ra \\(k = -\\frac{\\ln 2}{6}\\).\r\nChọn SAI.\r\n(c) \\(C = 2\\ln 2\\)\r\nTheo mệnh đề (b) được \\(C = 2\\ln 2\\).\r\nChọn ĐÚNG.\r\n(d) Nồng độ thuốc tồn dư trong nước tại thời điểm \\(t = 25\\) (ngày) kể từ lúc sử dụng thuốc lớn hơn \\(0,25 \\text{ mg/lít}\\).\r\nTa có: \\(g(t) = -\\frac{\\ln 2}{6} \\cdot t + 2\\ln 2\\).\r\nNên \\(t = 25\\) thì \\(g(25) = -\\frac{25\\ln 2}{6} + 2\\ln 2\\).\r\nSuy ra \\(y(25) = e^{g(25)} = e^{-\\frac{25\\ln 2}{6} + 2\\ln 2} \\approx 0,222725 \\text{ (mg/lít)}\\).\r\nChọn SAI.\r\n', NULL, 'Đã phát hành', 11, 1),
(15, 'Mô hình toán học sau đây được sử dụng trong quan sát chuyển động của một vật. Trong không gian cho hệ tọa độ \\(Oxyz\\) có \\(\\vec{i}, \\vec{j}, \\vec{k}\\) lần lượt là các vectơ đơn vị trên các trục \\(Ox, Oy, Oz\\). Cho hai điểm \\(A(5;5;0)\\). Vật chuyển động thẳng với tốc độ \\(v(t) = \\beta t + 300\\).', NULL, 'VDC', 'Nhận định', 'a) \\(a = \\cos 60^\\circ\\).\r\nVì góc giữa vectơ \\(\\vec{u}\\) với vectơ \\(\\vec{i}\\) là \\(60^\\circ\\). Nên ta có:\r\n\\(\\cos 60^\\circ = \\cos(\\vec{u}, \\vec{i}) = \\frac{a \\cdot 1 + b \\cdot 0 + c \\cdot 0}{|\\vec{u}|} = \\frac{a}{1} = a \\Rightarrow a = \\cos 60^\\circ = \\frac{1}{2}\\).\r\nChọn ĐÚNG.\r\nb) Phương trình đường thẳng \\(AB\\) là \\(\\frac{x-5}{1} = \\frac{y-5}{1} = \\frac{z}{2}\\).\r\n\\(\\cos 60^\\circ = \\cos(\\vec{u}, \\vec{j}) = \\frac{a \\cdot 0 + b \\cdot 1 + c \\cdot 0}{|\\vec{u}|} = \\frac{b}{1} = b \\Rightarrow b = \\cos 60^\\circ = \\frac{1}{2}\\);\r\n\\(\\cos 45^\\circ = \\cos(\\vec{u}, \\vec{k}) = \\frac{a \\cdot 0 + b \\cdot 0 + c \\cdot 1}{|\\vec{u}|} = \\frac{c}{1} = c \\Rightarrow c = \\cos 45^\\circ = \\frac{\\sqrt{2}}{2}\\);\r\n\\(\\Rightarrow \\vec{u} = \\left( \\frac{1}{2}; \\frac{1}{2}; \\frac{\\sqrt{2}}{2} \\right)\\).\r\nTheo giả thiết \\(\\vec{u}\\) là vectơ cùng hướng với vectơ \\(\\overrightarrow{AB}\\) nên \\(\\vec{u}\\) là VTCP của \\(AB\\).\r\nVậy đường thẳng \\(AB\\) có: \\(A(5;5;0) \\in AB\\) và có 1 VTCP \\(\\vec{v} = 2\\vec{u} = (1; 1; \\sqrt{2})\\).\r\nNên phương trình chính tắc của đường thẳng \\(AB\\) là: \\(\\frac{x-5}{1} = \\frac{y-5}{1} = \\frac{z}{\\sqrt{2}}\\).\r\nChọn SAI.\r\n(c) \\(\\beta = 2\\).\r\nỞ thời điểm ban đầu \\((t = 0)\\), vật đi qua \\(A\\) và hướng tới \\(B\\). Sau 2 giây kể từ thời điểm ban đầu, vật đi được quãng đường 604 m.\r\nTa có:\r\n\\[ S_1 = \\int_{0}^{2} v(t) \\, dt = \\int_{0}^{2} (\\beta t + 300) \\, dt = \\left. \\left( \\beta \\frac{t^2}{2} + 300t \\right) \\right|_0^2 = 604 \\Rightarrow \\beta \\frac{2^2}{2} + 300 \\cdot 2 = 604 \\Rightarrow \\beta = 2. \\]\r\nChọn ĐÚNG.\r\n(d) Giả sử sau 5 giây kể từ thời điểm ban đầu, vật đến điểm \\(B(x_B; y_B; z_B)\\). Khi đó \\(x_B > 768\\).\r\nSau 5 giây kể từ thời điểm ban đầu, vật đến điểm \\(B\\).\r\nTa có:\r\n\\[ AB = S = \\int_{0}^{5} v(t) \\, dt = \\int_{0}^{5} (2t + 300) \\, dt = \\left. (t^2 + 300t) \\right|_0^5 = 5^2 + 300 \\cdot 5 = 1525. \\]\r\nTheo giả thiết \\(\\vec{u}\\) là vectơ cùng hướng với vectơ \\(\\overrightarrow{AB}\\) nên:\r\n\\[ \\overrightarrow{AB} = k \\cdot \\vec{u} \\ \\left( k > 0, k = \\frac{AB}{|\\vec{u}|} = \\frac{1525}{1} = 1525 \\right) \\]\r\n\\(\\Rightarrow x_B - x_A = k \\cdot x_u \\Rightarrow x_B - 5 = 1525 \\cdot \\frac{1}{2} \\Rightarrow x_B = 767,5 < 768\\).\r\nChọn SAI.\r\n', 'public/uploads/giaovien/images/loigiai/ans_15_69f0504f73b5d.png', 'Đã phát hành', 11, 2),
(16, 'Một phần mềm nhận dạng tin nhắn quảng cáo trên điện thoại bằng cách dựa theo từ khóa để đánh dấu một số tin nhắn được gửi đến. Qua một thời gian dài sử dụng, người ta thấy rằng trong số tất cả các tin nhắn gửi đến, có 15% số tin nhắn bị đánh dấu. Trong số các tin nhắn bị đánh dấu, có 10% số tin nhắn không phải là quảng cáo. Trong số các tin nhắn không bị đánh dấu, có 5% số tin nhắn là quảng cáo.', NULL, 'VD', 'Nhận định', 'Gọi \\(A\\): \"Tin nhắn bị đánh dấu\"; và \\(B\\): \"Tin nhắn là quảng cáo\".\nTheo đề cho: \\(P(A) = 0,15\\); \\(P(\\bar{B}|A) = 0,1\\); \\(P(B|\\bar{A}) = 0,05\\).\nChọn ngẫu nhiên một tin nhắn được gửi đến điện thoại.\n(a) Xác suất để tin nhắn đó không bị đánh dấu bằng 0,85.\nXác suất để tin nhắn đó không bị đánh dấu là:\n\\[ P(\\bar{A}) = 1 - P(A) = 1 - 0,15 = 0,85.\\]\nChọn ĐÚNG.\n(b) Xác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu, bằng 0,95.\nXác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu là:\n\\[ P(\\bar{B}|\\bar{A}) = 1 - P(B|\\bar{A}) = 1 - 0,05 = 0,95. \\] Chọn ĐÚNG.\n(c) Xác suất để tin nhắn đó không phải là quảng cáo bằng 0,85.\nXác suất để tin nhắn đó không phải là quảng cáo là:\n\\[ P(\\bar{B}) = P(A) \\cdot P(\\bar{B}|A) + P(\\bar{A}) \\cdot P(\\bar{B}|\\bar{A}) = 0,15 \\cdot 0,1 + 0,85 \\cdot 0,95 = 0,8225. \\] Chọn SAI.\n(d) Xác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo, lớn hơn 0,95.\nXác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo là:\n\\[ P(\\bar{A}|\\bar{B}) = \\frac{P(\\bar{A})P(\\bar{B}|\\bar{A})}{P(\\bar{B})} = \\frac{0,85 \\cdot 0,95}{0,8225} = \\frac{323}{329} \\approx 0,98 > 0,95. \\] Chọn ĐÚNG.\n', NULL, 'Đã phát hành', 11, 3),
(17, 'Bạn Nam tham gia cuộc thi giải một mật thư. Theo quy tắc của cuộc thi, người chơi cần chọn ra sáu số từ tập \\(S = \\{11; 12; 13; 14; 15; 16; 17; 18; 19\\}\\) và xếp mỗi số vào đúng một vị trí trong sáu vị trí \\(A, B, C, M, N, P\\) như hình bên sao cho mỗi vị trí chỉ được xếp một số. Mật thư sẽ được giải nếu các bộ ba số xuất hiện ở những bộ ba vị trí \\((A, M, B); (B, N, C); (C, P, A)\\) tạo thành các cấp số cộng theo thứ tự đó. Bạn Nam chọn ngẫu nhiên sáu số trong tập \\(S\\) và xếp ngẫu nhiên vào các vị trí được yêu cầu. Gọi xác suất để bạn Nam giải được mật thư ở lần chọn và xếp đó là \\(a\\). Giá trị của \\(\\frac{1}{a}\\) bằng bao nhiêu?', 'public/uploads/giaovien/images/cauhoi/q_17_69f054c81ef8f.png', 'VDC', 'Điền đáp án', '', 'public/uploads/giaovien/images/loigiai/ans_17_69f057d6734a9.png', 'Đã phát hành', 11, 3),
(18, 'Nếu một doanh nghiệp sản xuất \\(x\\) sản phẩm trong một tháng \\((x \\in \\mathbb{N}^*; 1 \\leq x \\leq 4\\,500)\\) thì doanh thu nhận được khi bán hết số sản phẩm đó là \\(F(x) = -0,01x^2 + 300x\\) (nghìn đồng), trong khi chi phí sản xuất bình quân cho mỗi sản phẩm là \\(G(x) = \\frac{30\\,000}{x} + 200\\) (nghìn đồng). Giả sử số sản phẩm sản xuất ra luôn được bán hết. Trong một tháng, doanh nghiệp đó cần sản xuất ít nhất bao nhiêu sản phẩm để lợi nhuận thu được lớn hơn 100 triệu đồng?', NULL, 'VD', 'Điền đáp án', 'Tổng chi phí sản xuất \\(x\\) sản phẩm là: \\(C(x) = x \\cdot G(x) = x \\cdot \\left( \\frac{30\\,000}{x} + 200 \\right) = 30\\,000 + 200x\\).\nLợi nhuận \\(P(x)\\) thu được khi bán \\(x\\) sản phẩm là:\n\\[ P(x) = F(x) - C(x) = -0,01x^2 + 100x - 30\\,000. \\]\nĐể lợi nhuận lớn hơn 100 triệu đồng (100.000 nghìn đồng) thì \\(P(x) > 100\\,000\\):\n\\[ -0,01x^2 + 100x - 130\\,000 > 0 \\Leftrightarrow 1535,9 < x < 8464,1. \\]\nKết hợp với điều kiện \\(x \\in \\mathbb{N}^*; 1 \\leq x \\leq 4\\,500\\).\nSuy ra \\(1536 \\leq x \\leq 4\\,500\\).\nVậy doanh nghiệp cần sản xuất ít nhất 1536 sản phẩm để lợi nhuận thu được lớn hơn 100 triệu đồng.\n', NULL, 'Đã phát hành', 11, 1),
(19, 'Để gây quỹ từ thiện, câu lạc bộ thiện nguyện của một trường THPT tổ chức hoạt động bán hàng với hai mặt hàng là nước chanh và khoai chiên. Câu lạc bộ thiết kế hai thực đơn. Thực đơn 1 có giá 30 nghìn đồng, bao gồm hai cốc nước chanh và một túi khoai chiên. Thực đơn 2 có giá 50 nghìn đồng, bao gồm ba cốc nước chanh và hai túi khoai chiên. Biết rằng câu lạc bộ chỉ làm được không quá 165 cốc nước chanh và 100 túi khoai chiên. Số tiền lớn nhất mà câu lạc bộ có thể nhận được sau khi bán hết hàng bằng bao nhiêu nghìn đồng? ', NULL, 'VDC', 'Điền đáp án', NULL, 'public/uploads/giaovien/images/loigiai/ans_19_69f05e4d02fb8.png', 'Đã phát hành', 11, 1),
(20, 'Cho hình chóp \\(S.ABCD\\) có đáy \\(ABCD\\) là hình thoi với \\(\\widehat{ABC} = 60^\\circ\\) và \\(AB = 2\\). Biết rằng hình chiếu vuông góc của \\(S\\) trên mặt phẳng \\((ABCD)\\) là trọng tâm \\(H\\) của tam giác \\(ABC\\) và \\(SH = \\sqrt{3}\\). Khoảng cách giữa hai đường thẳng \\(AC\\) và \\(SD\\) bằng bao nhiêu (không làm tròn kết quả các phép tính trung gian, chỉ làm tròn kết quả cuối cùng đến hàng phần trăm)?', NULL, 'VDC', 'Điền đáp án', 'Gọi \\(O\\) là tâm hình thoi \\(ABCD\\), \\(K\\) nằm trên đoạn \\(SH\\) sao cho \\(HK = \\frac{1}{4}SH = \\frac{\\sqrt{3}}{4}\\).\nTa có \\(SD // OK \\Rightarrow SD // (ACK)\\) và \\(AC \\subset (ACK)\\).\nSuy ra \\(d(SD, AC) = d(SD, (ACK)) = d(S, (ACK)) = 3d(H, (ACK))\\).\nKẻ \\(HI \\perp OK \\ (I \\in OK) \\Rightarrow HI \\perp (ACK) \\Rightarrow d(H, (ACK)) = HI\\).\nTam giác \\(ABC\\) đều nên có \\(BO = \\frac{AB\\sqrt{3}}{2} = \\sqrt{3}\\), \\(HO = \\frac{1}{3}BO = \\frac{\\sqrt{3}}{3}\\).\n\\[ HI = \\frac{HK \\cdot HO}{\\sqrt{HK^2 + HO^2}} = \\frac{\\frac{\\sqrt{3}}{4} \\cdot \\frac{\\sqrt{3}}{3}}{\\sqrt{\\frac{3}{16} + \\frac{3}{9}}} = \\frac{\\sqrt{3}}{5} \\]\n\\[ \\Rightarrow d(SD, AC) = \\frac{3\\sqrt{3}}{5} \\approx 1,04. \\]', 'public/uploads/giaovien/images/loigiai/ans_20_69f05f9dc8601.png', 'Đã phát hành', 11, 2),
(21, 'Có bốn ngăn (trong một giá để sách) được đánh số thứ tự 1, 2,3, 4 và bảy quyển sách khác nhau. Bạn An xếp hết bảy quyển sách nói trên vào bốn ngăn đó sao cho mỗi ngăn có ít nhất một quyển sách và các quyển sách được xếp thẳng đứng thành một hàng ngang với gáy sách quay ngoài ở mỗi ngăn. Khi đã xếp xong bảy quyển sách, hai cách xếp của bạn An được gọi là giống nhau nếu chúng thỏa mãn đồng thời hai điều kiện sau đây: \n+ Với từng ngăn, số lượng quyển sách ở ngăn đó là như nhau trong cả hai cách xếp; \n+ Với từng ngăn, thứ tự từ trái sang phải của các quyển sách được xếp là như nhau trong cả hai cách xếp. \nGọi \\(T\\) là số cách xếp đôi một khác nhau của bạn An. Giá trị của \\(\\frac{T}{100}\\) bằng bao nhiêu?\n', NULL, 'VDC', 'Điền đáp án', 'Giả sử giá để sách chưa có vách ngăn, số cách sắp xếp 7 quyển sách là \\(7!\\) cách.\r\nVì giá để sách có bốn ngăn và mỗi ngăn phải có ít nhất một quyển sách, nên ta cần 3 vách ngăn.\r\nGiữa các quyển sách có 6 khoảng trống để xếp 3 vách ngăn. Do đó số cách xếp 3 vách ngăn vào 6 khoảng trống là \\(C_6^3\\) cách.\r\nVậy số cách xếp thỏa mãn yêu cầu bài toán là: \\(T = 7! \\cdot C_6^3 = 100\\,800\\) (cách).\r\nSuy ra \\(\\frac{T}{100} = \\frac{100\\,800}{100} = 1\\,008\\).', NULL, 'Đã phát hành', 11, 3),
(22, 'Để đặt được một vật trang trí trên mặt bàn, người ta thiết kế một chân đế như sau. Lấy một khối gỗ có dạng khối chóp cụt tứ giác đều với độ dài hai cạnh đáy lần lượt bằng 7,4 cm và 10,4 cm, bề dày của khối gỗ bằng 1,5 cm. Sau đó khoét bỏ đi một phần của khối gỗ sao cho phần đó có dạng vật thể \\(H\\), ở đó \\(H\\) nhận được bằng cách cắt khối cầu bán kính 5,8 cm bởi một mặt phẳng cắt mà mặt cắt là hình tròn bán kính 3,5 cm (xem hình dưới). Thể tích của khối chận đế bằng bao nhiêu centimét khối (không làm tròn kết quả các phép tính trung gian, chỉ làm tròn kết quả cuối cùng đến hàng phần mười)?', 'public/uploads/giaovien/images/cauhoi/q_22_69f062873e582.png', 'VD', 'Điền đáp án', NULL, 'public/uploads/giaovien/images/loigiai/ans_22_69f0640aba7d6.png', 'Đã phát hành', 11, 2),
(25, '<p>Cho hình lăng trụ ABC.A\'B\'C\' (xem hình dưới). Phát biểu nào sau đây là đúng?</p>', 'public/uploads/giaovien/images/cauhoi/q_25_69ff5de73acf2.png', 'Nhận biết', 'Trắc nghiệm', '<p>\\[\\begin{cases}A\'C\' \\parallel AC \\\\\\overrightarrow{A\'C\'} = \\overrightarrow{AC}\\end{cases}\\Rightarrow \\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BA} + \\overrightarrow{AC} = \\overrightarrow{BC}.\\]</p>', NULL, 'Bản nháp', 11, 2),
(26, '<p>Một phần mềm nhận dạng tin nhắn quảng cáo trên điện thoại bằng cách dựa theo từ khóa để đánh dấu một số tin nhắn được gửi đến. Qua một thời gian dài sử dụng, người ta thấy rằng trong số tất cả các tin nhắn gửi đến, có 15% số tin nhắn bị đánh dấu. Trong số các tin nhắn bị đánh dấu, có 10% số tin nhắn không phải là quảng cáo. Trong số các tin nhắn không bị đánh dấu, có 5% số tin nhắn là quảng cáo.</p>', NULL, 'VD', 'Nhận định', '<p>Gọi \\(A\\): \"Tin nhắn bị đánh dấu\"; và \\(B\\): \"Tin nhắn là quảng cáo\".</p><p>Theo đề cho: \\(P(A) = 0,15\\); \\(P(\\bar{B}|A) = 0,1\\); \\(P(B|\\bar{A}) = 0,05\\).</p><p>Chọn ngẫu nhiên một tin nhắn được gửi đến điện thoại.</p><p>(a) Xác suất để tin nhắn đó không bị đánh dấu bằng 0,85.</p><p>Xác suất để tin nhắn đó không bị đánh dấu là:</p><p>\\[ P(\\bar{A}) = 1 - P(A) = 1 - 0,15 = 0,85.\\]</p><p>Chọn ĐÚNG.</p><p>(b) Xác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu, bằng 0,95.</p><p>Xác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu là:</p><p>\\[ P(\\bar{B}|\\bar{A}) = 1 - P(B|\\bar{A}) = 1 - 0,05 = 0,95. \\] Chọn ĐÚNG.</p><p>(c) Xác suất để tin nhắn đó không phải là quảng cáo bằng 0,85.</p><p>Xác suất để tin nhắn đó không phải là quảng cáo là:</p><p>\\[ P(\\bar{B}) = P(A) \\cdot P(\\bar{B}|A) + P(\\bar{A}) \\cdot P(\\bar{B}|\\bar{A}) = 0,15 \\cdot 0,1 + 0,85 \\cdot 0,95 = 0,8225. \\] Chọn SAI.</p><p>(d) Xác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo, lớn hơn 0,95.</p><p>Xác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo là:</p><p>\\[ P(\\bar{A}|\\bar{B}) = \\frac{P(\\bar{A})P(\\bar{B}|\\bar{A})}{P(\\bar{B})} = \\frac{0,85 \\cdot 0,95}{0,8225} = \\frac{323}{329} \\approx 0,98 &gt; 0,95. \\] Chọn ĐÚNG.</p><p><br /></p>', NULL, 'Bản nháp', 11, 3),
(31, '<p class=\"ql-align-justify\">Một người chia thời lượng (đơn vị: giây) thực hiện các cuộc gọi điện thoại của mình trong một tuần thành sáu nhóm và lập bảng tần số ghép nhóm như sau.</p>', 'public/uploads/giaovien/images/cauhoi/q_31_69ff61a589ecd.png', 'Nhận biết', 'Trắc nghiệm', '<p>Ta có \\(n = 40\\).</p><p>Kiểm tra \\(\\frac{3n}{4} = 30 \\rightarrow Q_3 = \\frac{x_{30} + x_{31}}{2} \\Rightarrow Q_3 \\in [120; 160)\\).</p><p>Vậy \\[Q_3 = 120 + \\frac{\\frac{3}{4} \\cdot 40 - (11 + 10 + 6)}{8} \\cdot 40 = 135.\\]</p>', NULL, 'Bản nháp', 12, 3),
(35, '<p>yhtythtyhytyt</p>', 'public/uploads/giaovien/images/cauhoi/q_35_6a008c879ac9b.png', 'VD', 'Nhận định', '<p>jggjhgghgjgjh</p>', 'public/uploads/giaovien/images/loigiai/ans_35_6a008c879b0a3.png', 'Bản nháp', 12, 2),
(36, '<p>f</p>', NULL, 'Thông hiểu', 'Điền đáp án', '<p><br /></p>', NULL, 'Bản nháp', 12, 1),
(37, '<p>Để đặt được một vật trang trí trên mặt bàn, người ta thiết kế một chân đế như sau. Lấy một khối gỗ có dạng khối chóp cụt tứ giác đều với độ dài hai cạnh đáy lần lượt bằng 7,4 cm và 10,4 cm, bề dày của khối gỗ bằng 1,5 cm. Sau đó khoét bỏ đi một phần của khối gỗ sao cho phần đó có dạng vật thể \\(H\\), ở đó \\(H\\) nhận được bằng cách cắt khối cầu bán kính 5,8 cm bởi một mặt phẳng cắt mà mặt cắt là hình tròn bán kính 3,5 cm (xem hình dưới). Thể tích của khối chận đế bằng bao nhiêu centimét khối (không làm tròn kết quả các phép tính trung gian, chỉ làm tròn kết quả cuối cùng đến hàng phần mười)?</p>', NULL, 'VDC', 'Điền đáp án', '<p><br /></p>', NULL, 'Bản nháp', 11, 2),
(38, '<p>Cho hàm số \\(f(x) = x^3 - 12x - 8\\).</p>', NULL, 'Thông hiểu', 'Nhận định', '<p>a) Hàm số đã cho có đạo hàm là \\(f\'(x) = 3x^2 - 12\\). \\(f(x) = x^3 - 12x - 8\\). Ta có: \\(f\'(x) = 3x^2 - 12\\). Chọn ĐÚNG. </p><p>b) Phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{2\\}\\). Ta có: \\(f\'(x) = 3x^2 - 12\\). \\(f\'(x) = 0 \\Leftrightarrow \\left[ \\begin{array}{l} x = 2 \\\\ x = -2 \\end{array} \\right.\\). Suy ra phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{-2; 2\\}\\). </p><p>Chọn SAI.</p><p>(c) \\(f(2) = 24\\).</p><p>\\(f(2) = -24 \\neq 24\\).</p><p>Chọn SAI.</p><p>(d) Giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(24\\).</p><p>\\(f(x) = x^3 - 12x - 8\\).</p><p>Xét hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\).</p><p>Ta có: \\(f\'(x) = 3x^2 - 12\\).</p><p>\\(f\'(x) = 0 \\Leftrightarrow \\left[ \\begin{array}{l} x = 2 \\in [-3;3] \\\\ x = -2 \\in [-3;3] \\end{array} \\right.\\).</p><p>Mà \\(f(-3) = 1; f(-2) = 8; f(2) = -24; f(3) = -17\\).</p><p>Suy ra giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(8\\).</p><p>Chọn SAI.</p>', NULL, 'Bản nháp', 11, 3),
(39, '<p>Cho hình lăng trụ ABC.A\'B\'C\' (xem hình dưới). Phát biểu nào sau đây là đúng?</p>', NULL, 'Nhận biết', 'Trắc nghiệm', '<p>\\[\\begin{cases}A\'C\' \\parallel AC \\\\\\overrightarrow{A\'C\'} = \\overrightarrow{AC}\\end{cases}\\Rightarrow \\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BA} + \\overrightarrow{AC} = \\overrightarrow{BC}.\\]</p>', NULL, 'Bản nháp', 11, 3),
(44, '<p>hjgghgjg</p>', NULL, 'Thông hiểu', 'Nhận định', '<p><br /></p>', NULL, 'Đã phát hành', 11, 1),
(48, '<p>hjgghgjg</p>', NULL, 'Thông hiểu', 'Nhận định', '<p><br /></p>', NULL, 'Bản nháp', 11, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cautraloihocvien`
--

CREATE TABLE `cautraloihocvien` (
  `Macautraloi` int(11) NOT NULL,
  `Traloidiendapan` text DEFAULT NULL,
  `Traloinhandinh` tinyint(1) DEFAULT NULL,
  `Cotraloidung` tinyint(1) NOT NULL,
  `Malichsulamde` int(11) NOT NULL,
  `Madethi_cauhoi` int(11) NOT NULL,
  `Madethi_cauhoi_luachon` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `cautraloihocvien`
--

INSERT INTO `cautraloihocvien` (`Macautraloi`, `Traloidiendapan`, `Traloinhandinh`, `Cotraloidung`, `Malichsulamde`, `Madethi_cauhoi`, `Madethi_cauhoi_luachon`) VALUES
(46, NULL, 1, 1, 127, 4, 13),
(47, NULL, 1, 0, 127, 4, 14),
(48, NULL, 1, 0, 127, 4, 15),
(49, NULL, 1, 0, 127, 4, 16),
(50, NULL, 1, 1, 128, 4, 13),
(51, NULL, 0, 1, 128, 4, 14),
(52, NULL, 0, 1, 128, 4, 15),
(53, NULL, 0, 1, 128, 4, 16);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietgiangday`
--

CREATE TABLE `chitietgiangday` (
  `Malop` int(11) NOT NULL,
  `Magiaovien` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietgiangday`
--

INSERT INTO `chitietgiangday` (`Malop`, `Magiaovien`) VALUES
(1, 11),
(2, 11),
(3, 12);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietgiaode`
--

CREATE TABLE `chitietgiaode` (
  `Malop` int(11) NOT NULL,
  `Madethi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietgiaode`
--

INSERT INTO `chitietgiaode` (`Malop`, `Madethi`) VALUES
(1, 1),
(1, 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietlophoc`
--

CREATE TABLE `chitietlophoc` (
  `Malop` int(11) NOT NULL,
  `Mahocvien` int(11) NOT NULL,
  `Ngaythamgia` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietlophoc`
--

INSERT INTO `chitietlophoc` (`Malop`, `Mahocvien`, `Ngaythamgia`) VALUES
(1, 1, '2026-04-26'),
(1, 2, '2026-04-26'),
(1, 3, '2026-04-26'),
(1, 4, '2026-04-26'),
(1, 5, '2026-04-26'),
(1, 6, '2026-04-29'),
(1, 7, '2026-04-29'),
(1, 8, '2026-04-29'),
(1, 9, '2026-04-29'),
(1, 10, '2026-04-29'),
(2, 6, '2026-04-26'),
(2, 7, '2026-04-26'),
(2, 8, '2026-04-26'),
(2, 9, '2026-04-26'),
(2, 10, '2026-04-26'),
(3, 3, '2026-04-26'),
(3, 4, '2026-04-26'),
(3, 5, '2026-04-26'),
(3, 6, '2026-04-26');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chuyende`
--

CREATE TABLE `chuyende` (
  `Machuyende` int(11) NOT NULL,
  `Tenchuyende` varchar(200) NOT NULL,
  `Mamonhoc` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chuyende`
--

INSERT INTO `chuyende` (`Machuyende`, `Tenchuyende`, `Mamonhoc`) VALUES
(1, 'Đại số – Giải tích - Hàm số', 1),
(2, 'Hình học không gian', 1),
(3, 'Thống kê – Xác suất', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dethi`
--

CREATE TABLE `dethi` (
  `Madethi` int(11) NOT NULL,
  `Tendethi` varchar(150) NOT NULL,
  `Dokho` enum('Dễ','Trung bình','Khó','') DEFAULT NULL,
  `Thoigianbatdau` datetime DEFAULT NULL,
  `Thoigianketthuc` datetime DEFAULT NULL,
  `Ngaytao` datetime DEFAULT current_timestamp(),
  `Trangthai` enum('Bản nháp','Đã phát hành','Lưu trữ') NOT NULL DEFAULT 'Bản nháp',
  `Magiaovien` int(11) NOT NULL,
  `Mamonhoc` int(11) NOT NULL,
  `Thoigianlam` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dethi`
--

INSERT INTO `dethi` (`Madethi`, `Tendethi`, `Dokho`, `Thoigianbatdau`, `Thoigianketthuc`, `Ngaytao`, `Trangthai`, `Magiaovien`, `Mamonhoc`, `Thoigianlam`) VALUES
(1, 'Đề thi thử toán 1', 'Dễ', NULL, NULL, '2026-05-13 08:05:58', 'Đã phát hành', 11, 1, 60),
(2, 'Đề ôn luyện giữa kỳ 2 toán trường thpt', 'Khó', NULL, NULL, '2026-05-13 08:05:58', 'Bản nháp', 10, 1, 75),
(3, 'Đề thi thử lý 2 (Test)', 'Trung bình', NULL, NULL, '2026-05-18 16:38:58', 'Bản nháp', 11, 2, 90);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dethi_cauhoi`
--

CREATE TABLE `dethi_cauhoi` (
  `Madethicauhoi` int(11) NOT NULL,
  `Noidung` text NOT NULL,
  `HinhAnh` varchar(255) DEFAULT NULL,
  `Dokho` enum('Nhận biết','Thông hiểu','VD','VDC') NOT NULL,
  `Dangcauhoi` enum('Trắc nghiệm','Điền đáp án','Nhận định') NOT NULL,
  `Thutucau` int(11) NOT NULL,
  `Sodiem` decimal(5,2) NOT NULL DEFAULT 1.00,
  `Loigiai` text DEFAULT NULL,
  `HinhanhLoigiai` varchar(255) DEFAULT NULL,
  `Macauhoi` int(11) NOT NULL,
  `Madethi` int(11) NOT NULL,
  `Machuyende` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dethi_cauhoi`
--

INSERT INTO `dethi_cauhoi` (`Madethicauhoi`, `Noidung`, `HinhAnh`, `Dokho`, `Dangcauhoi`, `Thutucau`, `Sodiem`, `Loigiai`, `HinhanhLoigiai`, `Macauhoi`, `Madethi`, `Machuyende`) VALUES
(1, 'Cho hình lăng trụ ABC.A\'B\'C\' (xem hình dưới). Phát biểu nào sau đây là đúng?', 'public/uploads/giaovien/images/cauhoi/q_1_69ef7d74385ba.png', 'Nhận biết', 'Trắc nghiệm', 1, 1.00, '\\[\\begin{cases}A\'C\' \\parallel AC \\\\\\overrightarrow{A\'C\'} = \\overrightarrow{AC}\\end{cases}\\Rightarrow \\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BA} + \\overrightarrow{AC} = \\overrightarrow{BC}.\\]', '', 1, 1, 2),
(2, 'Cho hình hộp ABCD.A\'B\'C\'D\' (xem hình dưới). Đường thẳng AB song song với mặt phẳng nào sau đây?', 'public/uploads/giaovien/images/cauhoi/q_2_69ef84e08283e.png', 'Nhận biết', 'Trắc nghiệm', 2, 1.00, 'Vì \\[\\begin{cases}AB \\parallel A\'B\' \\\\A\'B\' \\subset (A\'B\'C\'D\')\\end{cases}\\Rightarrow AB \\parallel (A\'B\'C\'D\').\\]', NULL, 2, 1, 2),
(3, 'Một người chia thời lượng (đơn vị: giây) thực hiện các cuộc gọi điện thoại của mình trong một tuần thành sáu nhóm và lập bảng tần số ghép nhóm như sau.', 'public/uploads/giaovien/images/cauhoi/q_3_69ef870c1152e.png', 'Thông hiểu', 'Trắc nghiệm', 3, 1.00, 'Ta có \\(n = 40\\).\nKiểm tra \\(\\frac{3n}{4} = 30 \\rightarrow Q_3 = \\frac{x_{30} + x_{31}}{2} \\Rightarrow Q_3 \\in [120; 160)\\).\nVậy \\[Q_3 = 120 + \\frac{\\frac{3}{4} \\cdot 40 - (11 + 10 + 6)}{8} \\cdot 40 = 135.\\]', NULL, 3, 1, 3),
(4, 'Cho hàm số \\(f(x) = x^3 - 12x - 8\\).', NULL, 'Thông hiểu', 'Nhận định', 4, 1.00, 'a) Hàm số đã cho có đạo hàm là \\(f\'(x) = 3x^2 - 12\\). \\(f(x) = x^3 - 12x - 8\\). Ta có: \\(f\'(x) = 3x^2 - 12\\). Chọn ĐÚNG. \r\nb) Phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{2\\}\\). Ta có: \\(f\'(x) = 3x^2 - 12\\). \\(f\'(x) = 0 \\Leftrightarrow \\left[ \\begin{array}{l} x = 2 \\\\ x = -2 \\end{array} \\right.\\). Suy ra phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{-2; 2\\}\\). \r\nChọn SAI.\r\n(c) \\(f(2) = 24\\).\r\n\\(f(2) = -24 \\neq 24\\).\r\nChọn SAI.\r\n(d) Giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(24\\).\r\n\\(f(x) = x^3 - 12x - 8\\).\r\nXét hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\).\r\nTa có: \\(f\'(x) = 3x^2 - 12\\).\r\n\\(f\'(x) = 0 \\Leftrightarrow \\left[ \\begin{array}{l} x = 2 \\in [-3;3] \\\\ x = -2 \\in [-3;3] \\end{array} \\right.\\).\r\nMà \\(f(-3) = 1; f(-2) = 8; f(2) = -24; f(3) = -17\\).\r\nSuy ra giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(8\\).\r\nChọn SAI.', NULL, 13, 1, 1),
(5, 'Đối với ngành nuôi trồng thủy sản, việc kiểm soát lượng thuốc tồn dư trong nước là một nhiệm vụ quan trọng nhằm đáp ứng các tiêu chuẩn an toàn về môi trường. Khi nghiên cứu một loại thuốc trị bệnh trong nuôi trồng thủy sản, người ta sử dụng thuốc đó một lần và theo dõi nồng độ thuốc tồn dư trong nước kể từ lúc sử dụng thuốc. Kết quả cho thấy nồng độ thuốc \\(y(t)\\) (mg/lít) tại thời điểm \\(t \\geq 0\\) thỏa mãn \\(y\'(t) = k \\cdot y(t)\\).', NULL, 'VD', 'Nhận định', 5, 1.00, '(a) \\(g(t) = k \\cdot t + C \\ (t \\geq 0)\\) với \\(C\\) là một hằng số xác định.\r\nDo \\(y\'(t) = k \\cdot y(t) \\ (t \\geq 0)\\) nên \\(\\int \\frac{y\'(t)}{y(t)} \\, dt = k \\cdot t + C\\).\r\nSuy ra \\(\\ln y(t) = k \\cdot t + C = g(t)\\).\r\nChọn ĐÚNG.\r\n(b) \\(k = \\frac{\\ln 2}{6}\\).\r\nTa có: \\(t = 6\\) thì \\(y(t) = 2\\) nên \\(g(t) = \\ln 2\\).\r\n\\(t = 12\\) thì \\(y(t) = 1\\) nên \\(g(t) = 0\\).\r\nNên \\(\\begin{cases} 6k + C = \\ln 2 \\\\ 12k + C = 0 \\end{cases}\\).\r\nNên \\(k = \\frac{-C}{12}\\) suy ra \\(6 \\cdot \\frac{-C}{12} + C = \\ln 2 \\Leftrightarrow \\frac{1}{2}C = \\ln 2 \\Leftrightarrow C = 2\\ln 2\\). Suy ra \\(k = -\\frac{\\ln 2}{6}\\).\r\nChọn SAI.\r\n(c) \\(C = 2\\ln 2\\)\r\nTheo mệnh đề (b) được \\(C = 2\\ln 2\\).\r\nChọn ĐÚNG.\r\n(d) Nồng độ thuốc tồn dư trong nước tại thời điểm \\(t = 25\\) (ngày) kể từ lúc sử dụng thuốc lớn hơn \\(0,25 \\text{ mg/lít}\\).\r\nTa có: \\(g(t) = -\\frac{\\ln 2}{6} \\cdot t + 2\\ln 2\\).\r\nNên \\(t = 25\\) thì \\(g(25) = -\\frac{25\\ln 2}{6} + 2\\ln 2\\).\r\nSuy ra \\(y(25) = e^{g(25)} = e^{-\\frac{25\\ln 2}{6} + 2\\ln 2} \\approx 0,222725 \\text{ (mg/lít)}\\).\r\nChọn SAI.\r\n', NULL, 14, 1, 1),
(6, 'Một phần mềm nhận dạng tin nhắn quảng cáo trên điện thoại bằng cách dựa theo từ khóa để đánh dấu một số tin nhắn được gửi đến. Qua một thời gian dài sử dụng, người ta thấy rằng trong số tất cả các tin nhắn gửi đến, có 15% số tin nhắn bị đánh dấu. Trong số các tin nhắn bị đánh dấu, có 10% số tin nhắn không phải là quảng cáo. Trong số các tin nhắn không bị đánh dấu, có 5% số tin nhắn là quảng cáo.', NULL, 'VD', 'Nhận định', 6, 1.00, 'Gọi \\(A\\): \"Tin nhắn bị đánh dấu\"; và \\(B\\): \"Tin nhắn là quảng cáo\".\nTheo đề cho: \\(P(A) = 0,15\\); \\(P(\\bar{B}|A) = 0,1\\); \\(P(B|\\bar{A}) = 0,05\\).\nChọn ngẫu nhiên một tin nhắn được gửi đến điện thoại.\n(a) Xác suất để tin nhắn đó không bị đánh dấu bằng 0,85.\nXác suất để tin nhắn đó không bị đánh dấu là:\n\\[ P(\\bar{A}) = 1 - P(A) = 1 - 0,15 = 0,85.\\]\nChọn ĐÚNG.\n(b) Xác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu, bằng 0,95.\nXác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu là:\n\\[ P(\\bar{B}|\\bar{A}) = 1 - P(B|\\bar{A}) = 1 - 0,05 = 0,95. \\] Chọn ĐÚNG.\n(c) Xác suất để tin nhắn đó không phải là quảng cáo bằng 0,85.\nXác suất để tin nhắn đó không phải là quảng cáo là:\n\\[ P(\\bar{B}) = P(A) \\cdot P(\\bar{B}|A) + P(\\bar{A}) \\cdot P(\\bar{B}|\\bar{A}) = 0,15 \\cdot 0,1 + 0,85 \\cdot 0,95 = 0,8225. \\] Chọn SAI.\n(d) Xác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo, lớn hơn 0,95.\nXác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo là:\n\\[ P(\\bar{A}|\\bar{B}) = \\frac{P(\\bar{A})P(\\bar{B}|\\bar{A})}{P(\\bar{B})} = \\frac{0,85 \\cdot 0,95}{0,8225} = \\frac{323}{329} \\approx 0,98 > 0,95. \\] Chọn ĐÚNG.\n', NULL, 16, 1, 3),
(7, 'Bạn Nam tham gia cuộc thi giải một mật thư. Theo quy tắc của cuộc thi, người chơi cần chọn ra sáu số từ tập \\(S = \\{11; 12; 13; 14; 15; 16; 17; 18; 19\\}\\) và xếp mỗi số vào đúng một vị trí trong sáu vị trí \\(A, B, C, M, N, P\\) như hình bên sao cho mỗi vị trí chỉ được xếp một số. Mật thư sẽ được giải nếu các bộ ba số xuất hiện ở những bộ ba vị trí \\((A, M, B); (B, N, C); (C, P, A)\\) tạo thành các cấp số cộng theo thứ tự đó. Bạn Nam chọn ngẫu nhiên sáu số trong tập \\(S\\) và xếp ngẫu nhiên vào các vị trí được yêu cầu. Gọi xác suất để bạn Nam giải được mật thư ở lần chọn và xếp đó là \\(a\\). Giá trị của \\(\\frac{1}{a}\\) bằng bao nhiêu?', 'public/uploads/giaovien/images/cauhoi/q_17_69f054c81ef8f.png', 'VDC', 'Điền đáp án', 7, 1.00, '', 'public/uploads/giaovien/images/loigiai/ans_17_69f057d6734a9.png', 17, 1, 3),
(8, 'Nếu một doanh nghiệp sản xuất \\(x\\) sản phẩm trong một tháng \\((x \\in \\mathbb{N}^*; 1 \\leq x \\leq 4\\,500)\\) thì doanh thu nhận được khi bán hết số sản phẩm đó là \\(F(x) = -0,01x^2 + 300x\\) (nghìn đồng), trong khi chi phí sản xuất bình quân cho mỗi sản phẩm là \\(G(x) = \\frac{30\\,000}{x} + 200\\) (nghìn đồng). Giả sử số sản phẩm sản xuất ra luôn được bán hết. Trong một tháng, doanh nghiệp đó cần sản xuất ít nhất bao nhiêu sản phẩm để lợi nhuận thu được lớn hơn 100 triệu đồng?', NULL, 'VD', 'Điền đáp án', 8, 1.00, 'Tổng chi phí sản xuất \\(x\\) sản phẩm là: \\(C(x) = x \\cdot G(x) = x \\cdot \\left( \\frac{30\\,000}{x} + 200 \\right) = 30\\,000 + 200x\\).\nLợi nhuận \\(P(x)\\) thu được khi bán \\(x\\) sản phẩm là:\n\\[ P(x) = F(x) - C(x) = -0,01x^2 + 100x - 30\\,000. \\]\nĐể lợi nhuận lớn hơn 100 triệu đồng (100.000 nghìn đồng) thì \\(P(x) > 100\\,000\\):\n\\[ -0,01x^2 + 100x - 130\\,000 > 0 \\Leftrightarrow 1535,9 < x < 8464,1. \\]\nKết hợp với điều kiện \\(x \\in \\mathbb{N}^*; 1 \\leq x \\leq 4\\,500\\).\nSuy ra \\(1536 \\leq x \\leq 4\\,500\\).\nVậy doanh nghiệp cần sản xuất ít nhất 1536 sản phẩm để lợi nhuận thu được lớn hơn 100 triệu đồng.\n', NULL, 18, 1, 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dethi_cauhoi_luachon`
--

CREATE TABLE `dethi_cauhoi_luachon` (
  `Madethi_cauhoi_luachon` int(11) NOT NULL,
  `Noidung` text NOT NULL,
  `Ladapandung` tinyint(1) NOT NULL,
  `Thutu` int(11) NOT NULL,
  `Madethi_cauhoi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dethi_cauhoi_luachon`
--

INSERT INTO `dethi_cauhoi_luachon` (`Madethi_cauhoi_luachon`, `Noidung`, `Ladapandung`, `Thutu`, `Madethi_cauhoi`) VALUES
(1, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC\'}\\)', 0, 1, 1),
(2, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{C\'B\'}\\)', 0, 2, 1),
(3, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC}\\)', 1, 3, 1),
(4, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{A\'A}\\)', 0, 4, 1),
(5, '\\((CC\'A\'A)\\).', 0, 1, 2),
(6, '\\((BB\'C\'C)\\).', 0, 2, 2),
(7, '\\((A\'B\'C\'D\')\\).', 1, 3, 2),
(8, '\\((AA\'D\'D)\\).', 0, 4, 2),
(9, '145', 0, 1, 3),
(10, '140', 0, 2, 3),
(11, '135', 1, 3, 3),
(12, '130', 0, 4, 3),
(13, 'Hàm số đã cho có đạo hàm là \\(f\'(x) = 3x^2 - 12\\).', 1, 1, 4),
(14, 'Phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{2\\}\\).', 0, 2, 4),
(15, '\\(f(2) = 24\\).', 0, 3, 4),
(16, 'Giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(24\\).', 0, 4, 4),
(17, '\\(g(t) = kt + C \\ (t \\geq 0)\\) với \\(C\\) là một hằng số xác định.', 1, 1, 5),
(18, '\\(k = \\frac{\\ln 2}{6}\\). ', 0, 2, 5),
(19, '\\(C = 2\\ln 2\\).', 1, 3, 5),
(20, 'Nồng độ thuốc tồn dư trong nước tại thời điểm \\(t = 25\\) (ngày) kể từ lúc sử dụng thuốc lớn hơn \\(0,25 \\text{ mg/lít}\\).', 0, 4, 5),
(21, 'Xác suất để tin nhắn đó không bị đánh dấu bằng 0,85. ', 1, 1, 6),
(22, 'Xác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu, bằng 0,95.', 1, 2, 6),
(23, 'Xác suất để tin nhắn đó không phải là quảng cáo bằng 0,85.', 0, 3, 6),
(24, 'Xác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo, lớn hơn 0,95.', 1, 4, 6),
(25, '1260', 1, 1, 7),
(26, '1536', 1, 1, 8);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichsulamde`
--

CREATE TABLE `lichsulamde` (
  `Malichsulamde` int(11) NOT NULL,
  `Thoigianbatdau` datetime DEFAULT NULL,
  `Thoigiannop` datetime DEFAULT NULL,
  `Tongdiem` decimal(5,2) DEFAULT NULL,
  `Mahocvien` int(11) NOT NULL,
  `Madethi` int(11) NOT NULL,
  `Thoigianketthuc` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lichsulamde`
--

INSERT INTO `lichsulamde` (`Malichsulamde`, `Thoigianbatdau`, `Thoigiannop`, `Tongdiem`, `Mahocvien`, `Madethi`, `Thoigianketthuc`) VALUES
(111, '2026-05-19 04:47:41', '2026-05-19 04:47:46', 0.00, 1, 1, NULL),
(112, '2026-05-19 04:47:41', '2026-05-19 04:47:51', 0.00, 1, 1, NULL),
(113, '2026-05-19 04:47:41', '2026-05-19 04:51:29', 0.00, 1, 1, NULL),
(114, '2026-05-19 04:47:41', '2026-05-19 04:51:49', 0.00, 1, 1, NULL),
(115, '2026-05-19 04:47:41', '2026-05-19 04:53:02', 0.00, 1, 1, NULL),
(116, '2026-05-19 04:47:41', '2026-05-19 04:58:43', 10.00, 1, 1, NULL),
(117, '2026-05-19 04:59:32', '2026-05-19 04:59:39', 10.00, 1, 1, NULL),
(118, '2026-05-19 05:01:24', '2026-05-19 05:07:01', 0.00, 1, 1, NULL),
(119, '2026-05-19 05:23:12', '2026-05-19 05:23:19', 0.00, 1, 1, NULL),
(120, '2026-05-19 05:25:13', '2026-05-19 05:25:13', 1.25, 1, 1, NULL),
(121, '2026-05-19 05:25:22', '2026-05-19 05:26:19', 6.25, 1, 1, NULL),
(122, '2026-05-19 05:26:36', '2026-05-19 05:26:36', 5.00, 1, 1, NULL),
(123, '2026-05-19 05:34:55', '2026-05-19 05:35:07', 5.00, 1, 1, NULL),
(124, '2026-05-19 05:35:54', '2026-05-19 05:36:05', 5.00, 1, 1, NULL),
(125, '2026-05-19 05:43:51', '2026-05-19 05:44:21', 0.00, 1, 1, NULL),
(126, '2026-05-19 05:44:45', '2026-05-19 05:44:45', 1.25, 1, 1, NULL),
(127, '2026-05-19 05:45:25', '2026-05-19 05:55:08', 0.31, 1, 1, NULL),
(128, '2026-05-19 05:55:17', '2026-05-19 05:55:17', 1.25, 1, 1, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lophoc`
--

CREATE TABLE `lophoc` (
  `Malop` int(11) NOT NULL,
  `Tenlop` varchar(100) NOT NULL,
  `Mota` varchar(500) DEFAULT NULL,
  `Trangthai` enum('Đang hoạt động','Dừng hoạt động') NOT NULL DEFAULT 'Đang hoạt động',
  `Mamonhoc` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lophoc`
--

INSERT INTO `lophoc` (`Malop`, `Tenlop`, `Mota`, `Trangthai`, `Mamonhoc`) VALUES
(1, 'Ôn luyện Toán thi THPT 2025', 'Lớp ôn luyện môn Toán cho kỳ thi THPT năm 2025', 'Đang hoạt động', 1),
(2, 'Ôn luyện Lý 2026', 'Lớp ôn luyện môn Vật Lý cho kỳ thi THPT năm 2026', 'Đang hoạt động', 2),
(3, 'Lấy lại gốc Hóa 2026', 'Lớp củng cố kiến thức cơ bản môn Hóa cho năm 2026', 'Đang hoạt động', 3),
(4, 'test', NULL, 'Đang hoạt động', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `luachon`
--

CREATE TABLE `luachon` (
  `Maluachon` int(11) NOT NULL,
  `Noidung` text NOT NULL,
  `Ladapandung` tinyint(1) NOT NULL,
  `Thutu` int(11) NOT NULL,
  `Macauhoi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `luachon`
--

INSERT INTO `luachon` (`Maluachon`, `Noidung`, `Ladapandung`, `Thutu`, `Macauhoi`) VALUES
(1, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC\'}\\)', 0, 1, 1),
(2, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{C\'B\'}\\)', 0, 2, 1),
(3, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC}\\)', 1, 3, 1),
(4, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{A\'A}\\)', 0, 4, 1),
(5, '\\((CC\'A\'A)\\).', 0, 1, 2),
(6, '\\((BB\'C\'C)\\).', 0, 2, 2),
(7, '\\((A\'B\'C\'D\')\\).', 1, 3, 2),
(8, '\\((AA\'D\'D)\\).', 0, 4, 2),
(9, '145', 0, 1, 3),
(10, '140', 0, 2, 3),
(11, '135', 1, 3, 3),
(12, '130', 0, 4, 3),
(13, '\\(\\vec{v}=(4;5;2)\\). ', 0, 1, 4),
(14, '\\(\\vec{v}=(3;-2;1)\\). ', 0, 2, 4),
(15, '\\(\\vec{v}=(3;2;1)\\). ', 0, 3, 4),
(16, '\\(\\vec{v}=(4;-5;2)\\).', 1, 4, 4),
(17, '\\(\\frac{1}{3}x^3 + C\\)', 1, 1, 5),
(18, '\\(2x^3 + C\\)', 0, 2, 5),
(19, '\\(3x^3 + C\\)', 0, 3, 5),
(20, '\\(\\frac{1}{2}x^3 + C\\)', 0, 4, 5),
(21, '16', 0, 1, 6),
(22, '19', 0, 2, 6),
(23, '-8', 1, 3, 6),
(24, '-11', 0, 4, 6),
(25, '\\(S = \\left\\{ \\frac{\\pi}{2} + k\\pi \\mid k \\in \\mathbb{Z} \\right\\}\\). ', 0, 1, 7),
(26, '\\(S = \\{k2\\pi \\mid k \\in \\mathbb{Z}\\}\\). ', 0, 2, 7),
(27, '\\(S = \\left\\{ \\frac{\\pi}{2} + k2\\pi \\mid k \\in \\mathbb{Z} \\right\\}\\). ', 0, 3, 7),
(28, '\\(S = \\{k\\pi \\mid k \\in \\mathbb{Z}\\}\\).', 1, 4, 7),
(29, '\\(S = \\pi \\int_{1}^{2} |2x - 3| \\, dx\\). ', 0, 1, 8),
(30, '\\(S = \\int_{1}^{2} |2x - 3| \\, dx\\). ', 1, 2, 8),
(31, '\\(S = \\pi \\int_{1}^{2} (2x - 3)^2 \\, dx\\). ', 0, 3, 8),
(32, '\\(S = \\left| \\int_{1}^{2} (2x - 3) \\, dx \\right|\\). ', 0, 4, 8),
(33, '\\(3(x-2) + 2(y-1) - (z+4) = 0\\).', 1, 1, 9),
(34, '\\(2(x+3) + (y+2) - 4(z-1) = 0\\). ', 0, 2, 9),
(35, '\\(3(x+2) + 2(y+1) - (z-4) = 0\\). ', 0, 3, 9),
(36, '\\(2(x-3) + (y-2) - 4(z+1) = 0\\).', 0, 4, 9),
(37, '\\(x = \\frac{7}{2}\\). ', 0, 1, 10),
(38, '\\(x = \\frac{5}{2}\\). ', 0, 2, 10),
(39, '\\(x = 5\\). ', 1, 3, 10),
(40, '\\(x = 4\\).', 0, 4, 10),
(41, '\\(y = -2\\). ', 0, 1, 11),
(42, '\\(x = -1\\).  ', 1, 2, 11),
(43, '\\(y = -1\\).  ', 0, 3, 11),
(44, '\\(x = 2\\). ', 0, 4, 11),
(45, '30', 0, 1, 12),
(46, '20', 0, 2, 12),
(47, '60', 0, 3, 12),
(48, '10', 1, 4, 12),
(49, 'Hàm số đã cho có đạo hàm là \\(f\'(x) = 3x^2 - 12\\).', 1, 1, 13),
(50, 'Phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{2\\}\\).', 0, 2, 13),
(51, '\\(f(2) = 24\\).', 0, 3, 13),
(52, 'Giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(24\\).', 0, 4, 13),
(53, '\\(g(t) = kt + C \\ (t \\geq 0)\\) với \\(C\\) là một hằng số xác định.', 1, 1, 14),
(54, '\\(k = \\frac{\\ln 2}{6}\\). ', 0, 2, 14),
(55, '\\(C = 2\\ln 2\\).', 1, 3, 14),
(56, 'Nồng độ thuốc tồn dư trong nước tại thời điểm \\(t = 25\\) (ngày) kể từ lúc sử dụng thuốc lớn hơn \\(0,25 \\text{ mg/lít}\\).', 0, 4, 14),
(57, '\\(a = \\cos 60^\\circ\\).', 1, 1, 15),
(58, 'Phương trình đường thẳng \\(AB\\) là \\(\\frac{x-5}{1} = \\frac{y-5}{1} = \\frac{z}{2}\\).', 0, 2, 15),
(59, '\\(\\beta = 2\\).', 1, 3, 15),
(60, 'Giả sử sau 5 giây kể từ thời điểm ban đầu, vật đến điểm \\(B(x_B; y_B; z_B)\\). Khi đó \\(x_B > 768\\).', 0, 4, 15),
(61, 'Xác suất để tin nhắn đó không bị đánh dấu bằng 0,85. ', 1, 1, 16),
(62, 'Xác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu, bằng 0,95.', 1, 2, 16),
(63, 'Xác suất để tin nhắn đó không phải là quảng cáo bằng 0,85.', 0, 3, 16),
(64, 'Xác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo, lớn hơn 0,95.', 1, 4, 16),
(65, '1260', 1, 1, 17),
(66, '1536', 1, 1, 18),
(67, '2650', 1, 1, 19),
(68, '1,04', 1, 1, 20),
(69, '1008', 1, 1, 21),
(70, '96,5', 1, 1, 22),
(75, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC\'}\\)', 0, 0, 25),
(76, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{C\'B\'}\\)', 0, 1, 25),
(77, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC}\\)', 1, 2, 25),
(78, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{A\'A}\\)', 0, 3, 25),
(79, 'Xác suất để tin nhắn đó không bị đánh dấu bằng 0,85. ', 1, 0, 26),
(80, 'Xác suất để tin nhắn đó không phải là quảng cáo, biết rằng nó không bị đánh dấu, bằng 0,95.', 1, 1, 26),
(81, 'Xác suất để tin nhắn đó không phải là quảng cáo bằng 0,85.', 0, 2, 26),
(82, 'Xác suất để tin nhắn đó không bị đánh dấu, biết rằng nó không phải là quảng cáo, lớn hơn 0,95.', 1, 3, 26),
(87, '145', 0, 0, 31),
(88, '140', 0, 1, 31),
(89, '135', 1, 2, 31),
(90, '130', 0, 3, 31),
(100, 'yhtyh', 1, 0, 35),
(101, 'ythyth', 1, 1, 35),
(102, 'tyhyh', 1, 2, 35),
(103, 'ythyt', 0, 3, 35),
(104, 'f', 1, 0, 36),
(105, '98', 1, 0, 37),
(106, 'Hàm số đã cho có đạo hàm là \\(f\'(x) = 3x^2 - 12\\).', 1, 0, 38),
(107, 'Phương trình \\(f\'(x) = 0\\) có tập nghiệm là \\(S = \\{2\\}\\).', 0, 1, 38),
(108, '\\(f(2) = 24\\).', 0, 2, 38),
(109, 'Giá trị lớn nhất của hàm số \\(f(x)\\) trên đoạn \\([-3;3]\\) bằng \\(24\\).', 0, 3, 38),
(110, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC\'}\\)', 0, 0, 39),
(111, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{C\'B\'}\\)', 0, 1, 39),
(112, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{BC}\\)', 1, 2, 39),
(113, '\\(\\overrightarrow{BA} + \\overrightarrow{A\'C\'} = \\overrightarrow{A\'A}\\)', 0, 3, 39),
(130, 'a', 0, 0, 44),
(131, 'b', 1, 1, 44),
(132, 'c', 1, 2, 44),
(133, 'd', 0, 3, 44),
(134, 'e', 1, 4, 44),
(148, 'a', 0, 0, 48),
(149, 'b', 1, 1, 48),
(150, 'c', 1, 2, 48),
(151, 'd', 0, 3, 48),
(152, 'e', 1, 4, 48);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `monhoc`
--

CREATE TABLE `monhoc` (
  `Mamonhoc` int(11) NOT NULL,
  `Tenmonhoc` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `monhoc`
--

INSERT INTO `monhoc` (`Mamonhoc`, `Tenmonhoc`) VALUES
(1, 'Toán'),
(2, 'Lý'),
(3, 'Hóa');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoidung`
--

CREATE TABLE `nguoidung` (
  `Manguoidung` int(11) NOT NULL,
  `Hoten` varchar(150) NOT NULL,
  `Gioitinh` enum('Nam','Nữ','Khác') NOT NULL,
  `Email` varchar(150) NOT NULL,
  `SDT` varchar(50) NOT NULL,
  `Ngaysinh` date DEFAULT NULL,
  `Vaitro` enum('Học viên','Giáo viên','Admin') NOT NULL,
  `Matkhau` varchar(255) NOT NULL,
  `Trangthai` enum('Đang hoạt động','Dừng hoạt động') NOT NULL DEFAULT 'Đang hoạt động',
  `Ngaytao` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoidung`
--

INSERT INTO `nguoidung` (`Manguoidung`, `Hoten`, `Gioitinh`, `Email`, `SDT`, `Ngaysinh`, `Vaitro`, `Matkhau`, `Trangthai`, `Ngaytao`) VALUES
(1, 'Nguyen Van A', 'Nam', 'nguyena2011@example.com', '0901000001', '2000-01-01', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(2, 'Tran Thi B', 'Nữ', 'tranb2122@example.com', '0901000002', '2001-02-02', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(3, 'Le Van C', 'Nam', 'lec2233@example.com', '0901000003', '2002-03-03', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(4, 'Pham Thi D', 'Nữ', 'phamd2044@example.com', '0901000004', '2000-04-04', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(5, 'Hoang Van E', 'Nam', 'hoange2155@example.com', '0901000005', '2001-05-05', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(6, 'Vu Thi F', 'Nữ', 'vuf2266@example.com', '0901000006', '2002-06-06', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(7, 'Do Van G', 'Nam', 'dovg2077@example.com', '0901000007', '2000-07-07', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(8, 'Nguyen Thi H', 'Nữ', 'nguyenh2188@example.com', '0901000008', '2001-08-08', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(9, 'Tran Van I', 'Nam', 'trani2299@example.com', '0901000009', '2002-09-09', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(10, 'Le Thi J', 'Nữ', 'lej2001@example.com', '0901000010', '2000-10-10', 'Học viên', '123456', 'Đang hoạt động', '2026-04-26'),
(11, 'Nguyen Van K', 'Nam', 'nguyenk1911@example.com', '0912000001', '1980-01-01', 'Giáo viên', '123456', 'Đang hoạt động', '2026-04-26'),
(12, 'Tran Thi L', 'Nữ', 'tranl1985@example.com', '0912000002', '1985-02-02', 'Giáo viên', '123456', 'Đang hoạt động', '2026-04-26'),
(13, 'Admin N', 'Khác', 'admin@example.com', '0923000001', '1975-01-01', 'Admin', 'admin123', 'Đang hoạt động', '2026-04-26');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `cauhoi`
--
ALTER TABLE `cauhoi`
  ADD PRIMARY KEY (`Macauhoi`),
  ADD KEY `Magiaovien` (`Magiaovien`),
  ADD KEY `Machuyende` (`Machuyende`);

--
-- Chỉ mục cho bảng `cautraloihocvien`
--
ALTER TABLE `cautraloihocvien`
  ADD PRIMARY KEY (`Macautraloi`),
  ADD KEY `fk_cautraloi_lichsulamde` (`Malichsulamde`),
  ADD KEY `fk_cautraloi_dethi_cauhoi` (`Madethi_cauhoi`),
  ADD KEY `fk_cautraloi_dethi_cauhoi_luachon` (`Madethi_cauhoi_luachon`);

--
-- Chỉ mục cho bảng `chitietgiangday`
--
ALTER TABLE `chitietgiangday`
  ADD PRIMARY KEY (`Malop`,`Magiaovien`),
  ADD KEY `Magiaovien` (`Magiaovien`);

--
-- Chỉ mục cho bảng `chitietgiaode`
--
ALTER TABLE `chitietgiaode`
  ADD PRIMARY KEY (`Malop`,`Madethi`),
  ADD KEY `Madethi` (`Madethi`);

--
-- Chỉ mục cho bảng `chitietlophoc`
--
ALTER TABLE `chitietlophoc`
  ADD PRIMARY KEY (`Malop`,`Mahocvien`),
  ADD KEY `Mahocvien` (`Mahocvien`);

--
-- Chỉ mục cho bảng `chuyende`
--
ALTER TABLE `chuyende`
  ADD PRIMARY KEY (`Machuyende`),
  ADD KEY `fk_chuyende_monhoc` (`Mamonhoc`);

--
-- Chỉ mục cho bảng `dethi`
--
ALTER TABLE `dethi`
  ADD PRIMARY KEY (`Madethi`),
  ADD KEY `Magiaovien` (`Magiaovien`),
  ADD KEY `Mamonhoc` (`Mamonhoc`);

--
-- Chỉ mục cho bảng `dethi_cauhoi`
--
ALTER TABLE `dethi_cauhoi`
  ADD PRIMARY KEY (`Madethicauhoi`),
  ADD KEY `Macauhoi` (`Macauhoi`),
  ADD KEY `Madethi` (`Madethi`),
  ADD KEY `Machuyende` (`Machuyende`);

--
-- Chỉ mục cho bảng `dethi_cauhoi_luachon`
--
ALTER TABLE `dethi_cauhoi_luachon`
  ADD PRIMARY KEY (`Madethi_cauhoi_luachon`),
  ADD KEY `Madethi_cauhoi` (`Madethi_cauhoi`);

--
-- Chỉ mục cho bảng `lichsulamde`
--
ALTER TABLE `lichsulamde`
  ADD PRIMARY KEY (`Malichsulamde`),
  ADD KEY `Mahocvien` (`Mahocvien`),
  ADD KEY `Madethi` (`Madethi`);

--
-- Chỉ mục cho bảng `lophoc`
--
ALTER TABLE `lophoc`
  ADD PRIMARY KEY (`Malop`),
  ADD KEY `Mamonhoc` (`Mamonhoc`);

--
-- Chỉ mục cho bảng `luachon`
--
ALTER TABLE `luachon`
  ADD PRIMARY KEY (`Maluachon`),
  ADD KEY `Macauhoi` (`Macauhoi`);

--
-- Chỉ mục cho bảng `monhoc`
--
ALTER TABLE `monhoc`
  ADD PRIMARY KEY (`Mamonhoc`);

--
-- Chỉ mục cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`Manguoidung`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `cauhoi`
--
ALTER TABLE `cauhoi`
  MODIFY `Macauhoi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT cho bảng `cautraloihocvien`
--
ALTER TABLE `cautraloihocvien`
  MODIFY `Macautraloi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT cho bảng `chuyende`
--
ALTER TABLE `chuyende`
  MODIFY `Machuyende` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `dethi`
--
ALTER TABLE `dethi`
  MODIFY `Madethi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `dethi_cauhoi`
--
ALTER TABLE `dethi_cauhoi`
  MODIFY `Madethicauhoi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `dethi_cauhoi_luachon`
--
ALTER TABLE `dethi_cauhoi_luachon`
  MODIFY `Madethi_cauhoi_luachon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `lichsulamde`
--
ALTER TABLE `lichsulamde`
  MODIFY `Malichsulamde` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;

--
-- AUTO_INCREMENT cho bảng `lophoc`
--
ALTER TABLE `lophoc`
  MODIFY `Malop` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `luachon`
--
ALTER TABLE `luachon`
  MODIFY `Maluachon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT cho bảng `monhoc`
--
ALTER TABLE `monhoc`
  MODIFY `Mamonhoc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `Manguoidung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `cauhoi`
--
ALTER TABLE `cauhoi`
  ADD CONSTRAINT `cauhoi_ibfk_1` FOREIGN KEY (`Magiaovien`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `cauhoi_ibfk_2` FOREIGN KEY (`Machuyende`) REFERENCES `chuyende` (`Machuyende`);

--
-- Các ràng buộc cho bảng `cautraloihocvien`
--
ALTER TABLE `cautraloihocvien`
  ADD CONSTRAINT `fk_cautraloi_dethi_cauhoi` FOREIGN KEY (`Madethi_cauhoi`) REFERENCES `dethi_cauhoi` (`Madethicauhoi`),
  ADD CONSTRAINT `fk_cautraloi_dethi_cauhoi_luachon` FOREIGN KEY (`Madethi_cauhoi_luachon`) REFERENCES `dethi_cauhoi_luachon` (`Madethi_cauhoi_luachon`),
  ADD CONSTRAINT `fk_cautraloi_lichsulamde` FOREIGN KEY (`Malichsulamde`) REFERENCES `lichsulamde` (`Malichsulamde`);

--
-- Các ràng buộc cho bảng `chitietgiangday`
--
ALTER TABLE `chitietgiangday`
  ADD CONSTRAINT `chitietgiangday_ibfk_1` FOREIGN KEY (`Malop`) REFERENCES `lophoc` (`Malop`),
  ADD CONSTRAINT `chitietgiangday_ibfk_2` FOREIGN KEY (`Magiaovien`) REFERENCES `nguoidung` (`Manguoidung`);

--
-- Các ràng buộc cho bảng `chitietgiaode`
--
ALTER TABLE `chitietgiaode`
  ADD CONSTRAINT `chitietgiaode_ibfk_1` FOREIGN KEY (`Malop`) REFERENCES `lophoc` (`Malop`),
  ADD CONSTRAINT `chitietgiaode_ibfk_2` FOREIGN KEY (`Madethi`) REFERENCES `dethi` (`Madethi`);

--
-- Các ràng buộc cho bảng `chitietlophoc`
--
ALTER TABLE `chitietlophoc`
  ADD CONSTRAINT `chitietlophoc_ibfk_1` FOREIGN KEY (`Malop`) REFERENCES `lophoc` (`Malop`),
  ADD CONSTRAINT `chitietlophoc_ibfk_2` FOREIGN KEY (`Mahocvien`) REFERENCES `nguoidung` (`Manguoidung`);

--
-- Các ràng buộc cho bảng `chuyende`
--
ALTER TABLE `chuyende`
  ADD CONSTRAINT `fk_chuyende_monhoc` FOREIGN KEY (`Mamonhoc`) REFERENCES `monhoc` (`Mamonhoc`);

--
-- Các ràng buộc cho bảng `dethi`
--
ALTER TABLE `dethi`
  ADD CONSTRAINT `dethi_ibfk_1` FOREIGN KEY (`Magiaovien`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `dethi_ibfk_2` FOREIGN KEY (`Mamonhoc`) REFERENCES `monhoc` (`Mamonhoc`);

--
-- Các ràng buộc cho bảng `dethi_cauhoi`
--
ALTER TABLE `dethi_cauhoi`
  ADD CONSTRAINT `dethi_cauhoi_ibfk_1` FOREIGN KEY (`Macauhoi`) REFERENCES `cauhoi` (`Macauhoi`),
  ADD CONSTRAINT `dethi_cauhoi_ibfk_2` FOREIGN KEY (`Madethi`) REFERENCES `dethi` (`Madethi`),
  ADD CONSTRAINT `dethi_cauhoi_ibfk_3` FOREIGN KEY (`Machuyende`) REFERENCES `chuyende` (`Machuyende`);

--
-- Các ràng buộc cho bảng `dethi_cauhoi_luachon`
--
ALTER TABLE `dethi_cauhoi_luachon`
  ADD CONSTRAINT `dethi_cauhoi_luachon_ibfk_1` FOREIGN KEY (`Madethi_cauhoi`) REFERENCES `dethi_cauhoi` (`Madethicauhoi`);

--
-- Các ràng buộc cho bảng `lichsulamde`
--
ALTER TABLE `lichsulamde`
  ADD CONSTRAINT `lichsulamde_ibfk_1` FOREIGN KEY (`Mahocvien`) REFERENCES `nguoidung` (`Manguoidung`),
  ADD CONSTRAINT `lichsulamde_ibfk_2` FOREIGN KEY (`Madethi`) REFERENCES `dethi` (`Madethi`);

--
-- Các ràng buộc cho bảng `lophoc`
--
ALTER TABLE `lophoc`
  ADD CONSTRAINT `lophoc_ibfk_1` FOREIGN KEY (`Mamonhoc`) REFERENCES `monhoc` (`Mamonhoc`);

--
-- Các ràng buộc cho bảng `luachon`
--
ALTER TABLE `luachon`
  ADD CONSTRAINT `luachon_ibfk_1` FOREIGN KEY (`Macauhoi`) REFERENCES `cauhoi` (`Macauhoi`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
