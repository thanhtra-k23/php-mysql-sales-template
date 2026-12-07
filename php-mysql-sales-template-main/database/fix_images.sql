-- Script sửa nhanh: xóa dữ liệu cũ và nạp lại đúng cho tiệm loa
-- Chạy lệnh: docker exec -i <tên_container_db> mysql -u<user> -p<pass> <database> < fix_images.sql

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Xóa sạch dữ liệu cũ
TRUNCATE TABLE orderdetail;
TRUNCATE TABLE orders;
TRUNCATE TABLE product_images;
TRUNCATE TABLE products;
TRUNCATE TABLE categories;
TRUNCATE TABLE suppliers;
TRUNCATE TABLE customers;
TRUNCATE TABLE employees;
TRUNCATE TABLE shippers;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================
-- DANH MỤC
-- =============================================
INSERT INTO categories (CategoryName, Description) VALUES
    ('Loa Bluetooth',      'Loa không dây kết nối Bluetooth, tiện lợi mang theo'),
    ('Loa Mini',           'Loa nhỏ gọn, dễ mang theo'),
    ('Loa Công suất lớn',  'Loa có công suất cao, âm thanh mạnh mẽ'),
    ('Amply & Mixer',      'Thiết bị khuếch đại âm thanh và mixer');

-- =============================================
-- NHÀ CUNG CẤP
-- =============================================
INSERT INTO suppliers (SupplierName, ContactName, Address, City, PostalCode, Country, Phone) VALUES
    ('Công ty TNHH JBL Việt Nam', 'Nguyễn Văn Hùng', '15 Nguyễn Huệ', 'TP. Hồ Chí Minh', '700000', 'Việt Nam', '0901234567'),
    ('Công ty Sony Việt Nam',     'Trần Thị Mai',    '42 Lê Lợi',      'Hà Nội',          '100000', 'Việt Nam', '0912345678');

-- =============================================
-- KHÁCH HÀNG
-- =============================================
INSERT INTO customers (CustomerName, ContactName, Address, City, PostalCode, Country) VALUES
    ('Nguyễn Minh Anh', 'Nguyễn Minh Anh', '12 Nguyễn Trãi', 'TP. Hồ Chí Minh', '700000', 'Việt Nam'),
    ('Trần Thanh Hà',   'Trần Thanh Hà',   '35 Hùng Vương',  'Cần Thơ',         '900000', 'Việt Nam'),
    ('Lê Quốc Bảo',     'Lê Quốc Bảo',     '18 Lê Lợi',      'Trà Vinh',        '870000', 'Việt Nam');

-- =============================================
-- NHÂN VIÊN
-- =============================================
INSERT INTO employees (LastName, FirstName, BirthDate, Notes) VALUES
    ('Nguyễn', 'Hoàng Nam',  '1995-05-15', 'Nhân viên bán hàng'),
    ('Trần',   'Thúy An',    '1997-09-20', 'Nhân viên chăm sóc khách hàng');

-- =============================================
-- ĐƠN VỊ VẬN CHUYỂN
-- =============================================
INSERT INTO shippers (ShipperName, Phone) VALUES
    ('Giao hàng nhanh',      '19001001'),
    ('Giao hàng tiết kiệm',  '19001002');

-- =============================================
-- SẢN PHẨM LOA
-- =============================================
INSERT INTO products (ProductCode, ProductName, Description, Unit, Price, StockQuantity, IsActive, SupplierID, CategoryID) VALUES
    ('JBL-BB3',
     'Loa JBL Boombox 3',
     'Loa Bluetooth JBL Boombox 3 công suất lớn 80W, chống nước IP67, thời lượng pin 24 giờ. Âm bass mạnh mẽ, thiết kế chắc chắn phù hợp dùng ngoài trời.',
     'Cái', 6990000.00, 15, TRUE, 1, 3),

    ('JBL-CH6',
     'Loa JBL Charge 6',
     'Loa Bluetooth JBL Charge 6 công suất 40W, chống nước IP67, tích hợp sạc dự phòng cho điện thoại. Thời lượng pin lên đến 20 giờ.',
     'Cái', 2990000.00, 25, TRUE, 1, 1),

    ('JBL-FL6',
     'Loa JBL Flip 6',
     'Loa Bluetooth JBL Flip 6 nhỏ gọn công suất 20W, chống nước IP67. Thiết kế trụ dọc tiện lợi, âm thanh 360 độ sống động.',
     'Cái', 2290000.00, 30, TRUE, 1, 2),

    ('JBL-GO3',
     'Loa JBL Go 3',
     'Loa Bluetooth JBL Go 3 siêu nhỏ gọn, chống nước IP67. Lý tưởng mang theo hàng ngày với thời lượng pin 5 giờ, nhiều màu sắc trẻ trung.',
     'Cái', 790000.00, 50, TRUE, 1, 2);

-- =============================================
-- HÌNH ẢNH SẢN PHẨM (tên file khớp uploads/products/)
-- =============================================
INSERT INTO product_images (ProductID, ImageFile, AltText, IsPrimary, SortOrder) VALUES
    (1, 'loa_JBL_Boombox3.jpg', 'Loa JBL Boombox 3', TRUE,  1),
    (2, 'loa_JBL_Charge6.jpg',  'Loa JBL Charge 6',  TRUE,  1),
    (3, 'loa_JBL_Flip.jpg',     'Loa JBL Flip 6',    TRUE,  1),
    (4, 'loa_JBL_Go.jpg',       'Loa JBL Go 3',      TRUE,  1);

-- =============================================
-- ĐƠN HÀNG MẪU
-- =============================================
INSERT INTO orders (OrderDate, CustomerID, EmployeeID, ShipperID) VALUES
    ('2026-08-10', 1, 1, 1),
    ('2026-08-11', 2, 2, 2),
    ('2026-08-12', 3, 1, 1);

INSERT INTO orderdetail (Quantity, UnitPrice, OrderID, ProductID) VALUES
    (1, 6990000.00, 1, 1),
    (2, 2290000.00, 1, 3),
    (1, 2990000.00, 2, 2),
    (2,  790000.00, 3, 4);
