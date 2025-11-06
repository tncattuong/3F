-- Tạo database
DROP DATABASE IF EXISTS fastfood_web;
CREATE DATABASE fastfood_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fastfood_web;

-- Bảng người dùng
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Bảng loại món ăn
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- Bảng sản phẩm với ràng buộc khóa ngoại cho category_id
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    category_id INT,
    available BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Bảng giỏ hàng
CREATE TABLE cart_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE cart_items_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Bảng đơn hàng
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    status ENUM('pending', 'paid', 'shipped', 'cancelled') DEFAULT 'pending',
    total_price DECIMAL(10, 2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Bảng chi tiết đơn hàng
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    price DECIMAL(10, 2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Bảng thanh toán
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    method VARCHAR(50),
    status ENUM('success', 'failed') DEFAULT 'success',
    paid_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- Bảng rating
CREATE TABLE ratings (
  id INT PRIMARY KEY AUTO_INCREMENT,
  rating_value TINYINT CHECK (rating_value BETWEEN 1 AND 5),
  user_id INT,
  created_at DATETIME
);

-- Bảng phản hồi khách hàng
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT, 
    rating_value TINYINT CHECK (rating_value BETWEEN 1 AND 5),
    comments TEXT, 
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Dữ liệu mẫu cho users
INSERT INTO users (name, email, password_hash, phone, address, role) 
VALUES 
('Fonix', 'hieult6681@ut.edu.vn', '$2y$10$PxETuASKoeXjEuaORxGfx.qEg0SLB7OjzBy23Ibbh0ru6QGefO5hG', '0941300521', '360A Xô Viết Nghệ Tĩnh, P25, Q. Bình Thạnh, TP. HCM', 'admin'),
('Nguyễn Văn C', 'c@example.com', '$2y$10$hashedpassword', '0900000011', 'HCM', 'customer'),
('Trần Thị D', 'd@example.com', '$2y$10$hashedpassword', '0900000012', 'Hà Nội', 'customer'),
('Lê Quốc E', 'e@example.com', '$2y$10$hashedpassword', '0900000013', 'Đà Nẵng', 'customer'),
('Phạm Thị F', 'f@example.com', '$2y$10$hashedpassword', '0900000014', 'Hải Phòng', 'customer'),
('Võ Văn G', 'g@example.com', '$2y$10$hashedpassword', '0900000015', 'Cần Thơ', 'customer'),
('Hoàng Thị H', 'h@example.com', '$2y$10$hashedpassword', '0900000016', 'Huế', 'customer'),
('Ngô Quốc I', 'i@example.com', '$2y$10$hashedpassword', '0900000017', 'Vũng Tàu', 'customer'),
('Đặng Thị J', 'j@example.com', '$2y$10$hashedpassword', '0900000018', 'Quảng Ninh', 'customer'),
('Lý Minh K', 'k@example.com', '$2y$10$hashedpassword', '0900000019', 'Biên Hòa', 'customer'),
('Phan Văn L', 'l@example.com', '$2y$10$hashedpassword', '0900000020', 'Bình Dương', 'customer');

-- Dữ liệu mẫu cho categories
INSERT INTO categories (name)
VALUES
  ('Pizza'),
  ('Bánh mì'),
  ('Nước'),
  ('Đồ ăn nhanh'),
  ('Mì'),
  ('Gà'),
  ('Phở'),
  ('Bánh canh'),
  ('Chả'),
  ('Đồ ăn tươi sống'),
  ('Bánh');

-- Dữ liệu mẫu cho products
INSERT INTO products (name, description, price, image_url, category_id, available) 
VALUES
  ('Pizza Margherita', 'Pizza với phô mai mozzarella, sốt cà chua và lá húng quế', 120000, '../FastFoodPictures/Pizza Margherita.jpg', 1, TRUE),
  ('Pizza Pepperoni', 'Pizza với xúc xích pepperoni, phô mai mozzarella và sốt cà chua', 130000, '../FastFoodPictures/Pizza Pepperoni.jpg', 1, TRUE),
  ('Bánh mì thịt', 'Bánh mì với thịt nướng, rau sống, sốt mayonnaise', 30000, '../FastFoodPictures/banhMiThit.jpg', 2, TRUE),
  ('Bánh mì chả cá', 'Bánh mì kẹp chả cá, rau sống và nước sốt đặc biệt', 35000, '../FastFoodPictures/banhMiChaCa.jpg', 2, TRUE),
  ('Nước Coca Cola', 'Nước giải khát Coca Cola', 15000, '../FastFoodPictures/coca.jpg', 3, TRUE),
  ('Nước Pepsi', 'Nước giải khát Pepsi', 15000, '../FastFoodPictures/pepsi.jpg', 3, TRUE),
  ('Khoai tây chiên', 'Khoai tây chiên giòn, ăn kèm với sốt ketchup', 25000, '../FastFoodPictures/khoaiTayChien.jpg', 4, TRUE),
  ('Gà rán', 'Gà rán giòn bên ngoài, mềm bên trong', 40000, '../FastFoodPictures/gaRan.jpg', 6, TRUE),
  ('Mì xào thập cẩm', 'Mì xào với rau củ, thịt gà và hải sản', 35000, '../FastFoodPictures/miXaoThapCam.jpg', 5, TRUE),
  ('Phở bò', 'Phở bò với thịt bò tươi và nước dùng đậm đà', 50000, '../FastFoodPictures/pho.jpg', 7, TRUE),
  ('Bánh canh cua', 'Bánh canh với thịt cua tươi và nước dùng thanh ngọt', 45000, '../FastFoodPictures/banhCanhCua.jpg', 8, TRUE),
  ('Chả giò', 'Chả giò chiên giòn, ăn kèm rau sống và nước mắm', 20000, '../FastFoodPictures/chaGio.jpg', 9, TRUE),
  ('Bánh canh tôm', 'Bánh canh với tôm tươi, nước dùng thanh ngọt', 50000, '../FastFoodPictures/banhCanhTom.jpg', 8, TRUE),
  ('Bánh Donut', 'Bánh donut chiên giòn, phủ đường hoặc socola', 25000, '../FastFoodPictures/banhDonut.jpg', 11, TRUE),
  ('Combo Bốc Lửa (xúc xích + khoai tây chiên)', 'Combo gồm xúc xích nướng và khoai tây chiên giòn', 60000, '../FastFoodPictures/combo1.jpg', 4, TRUE),
  ('Gà chiên lăn bột phô mai', 'Gà chiên giòn với lớp bột phô mai thơm ngon', 70000, '../FastFoodPictures/gaChienBotPhoMai.jpg', 6, TRUE),
  ('Gà cay phô mai', 'Gà chiên với sốt phô mai cay, hương vị đậm đà', 75000, '../FastFoodPictures/gaCayPhoMai.jpg', 6, TRUE),
  ('Mì trộn', 'Mì trộn với rau củ, thịt và sốt đặc biệt', 40000, '../FastFoodPictures/miTron.jpg', 5, TRUE),
  ('Chả lụa', 'Chả lụa truyền thống, ăn kèm cơm hoặc bún', 30000, '../FastFoodPictures/chaLua.jpg', 9, TRUE),
  ('Salad rau củ', 'Salad với các loại rau củ tươi ngon, sốt mayonnaise', 35000, '../FastFoodPictures/SaladRauCu.jpg', 4, TRUE),
  ('Trứng cứt chiên', 'Trứng chiên với gia vị đặc biệt, giòn ngon', 20000, '../FastFoodPictures/trungCutChien.jpg', 4, TRUE),
  ('Trà Dâu Ổi', 'Trà với vị dâu tây và ổi thơm ngon, giải khát tuyệt vời', 20000, '../FastFoodPictures/traDauOi.jpg', 3, TRUE),
  ('Soda Chanh Dây', 'Soda với hương vị chanh dây tươi mát', 25000, '../FastFoodPictures/sodaChanhDay.jpg', 3, TRUE),
  ('Soda Vải', 'Soda với vị vải tươi ngon, ngọt ngào', 25000, '../FastFoodPictures/sodaVai.jpg', 3, TRUE),
  ('Nước Chanh', 'Nước chanh tươi mát, thơm ngon', 15000, '../FastFoodPictures/nuocChanh.jpg', 3, TRUE),
  ('Nước Ép Dưa Hấu', 'Nước ép từ dưa hấu tươi, ngọt ngào', 25000, '../FastFoodPictures/nuocEpDuaHau.jpg', 3, TRUE);
  
-- Dữ liệu mẫu cho orders
INSERT INTO orders (user_id, status, total_price)
VALUES
  (1, 'paid', 150000);

-- Dữ liệu mẫu cho order_items
INSERT INTO order_items (order_id, product_id, quantity, price)
VALUES
  (1, 1, 1, 120000),
  (1, 3, 2, 15000);

-- Dữ liệu mẫu cho payments
INSERT INTO payments (order_id, method, status)
VALUES
  (1, 'cash', 'success');

-- Dữ liệu mẫu cho bảng ratings
INSERT INTO ratings (rating_value, user_id, created_at) VALUES
(5, 1, NOW()),
(4, 2, NOW()),
(3, 3, NOW()),
(5, 4, NOW()),
(2, 5, NOW()),
(4, 6, NOW()),
(5, 7, NOW()),
(3, 8, NOW()),
(5, 9, NOW()),
(4, 10, NOW());

-- Dữ liệu bảng feedback
INSERT INTO feedback (user_id, product_id, rating_value, comments, created_at) VALUES
(1, 1, 5, 'Món ăn ngon, phục vụ nhanh!', NOW()),
(2, 2, 4, 'Bánh mì khá ổn, nhưng giao hàng hơi chậm.', NOW()),
(3, 3, 3, 'Nước uống bình thường, không có gì đặc biệt.', NOW()),
(4, 1, 5, 'Pizza tuyệt vời, đáng tiền!', NOW()),
(5, 2, 2, 'Không hợp khẩu vị lắm, hy vọng cải thiện.', NOW()),
(6, 3, 4, 'Coca Cola lạnh đúng chuẩn, ngon!', NOW()),
(7, 4, 5, 'Khoai tây chiên giòn, món ăn yêu thích của tôi!', NOW()),
(8, 1, 3, 'Pizza hơi nguội khi nhận, cần cải thiện đóng gói.', NOW()),
(9, 2, 5, 'Bánh mì xuất sắc, sẽ mua lần nữa!', NOW()),
(10, 3, 4, 'Thức uống giải khát tốt, nhưng giá hơi cao.', NOW());
