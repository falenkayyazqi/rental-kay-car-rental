USE rental_mobil_kay;
SET NAMES utf8mb4;

ALTER TABLE users
  MODIFY date_of_birth DATE NULL,
  ADD COLUMN role ENUM('user','admin') NOT NULL DEFAULT 'user' AFTER password,
  ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

INSERT INTO users (email, username, fullname, address, phone_number, date_of_birth, password, role)
SELECT a.email, a.username, a.fullname, '-', '-', NULL, a.password, 'admin'
FROM admins a
WHERE NOT EXISTS (
  SELECT 1 FROM users u WHERE u.username = a.username OR u.email = a.email
);

RENAME TABLE cars TO cars_legacy;
CREATE TABLE cars (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  brand VARCHAR(60) NOT NULL,
  category VARCHAR(50) NOT NULL DEFAULT 'MPV',
  seats TINYINT UNSIGNED NOT NULL DEFAULT 5,
  transmission ENUM('Manual','Automatic') NOT NULL DEFAULT 'Manual',
  price_per_day DECIMAL(12,2) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  status ENUM('available','maintenance','inactive') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY idx_cars_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO cars (id, name, brand, category, seats, transmission, price_per_day, image, description, status)
SELECT
  car_id,
  TRIM(CASE
    WHEN name LIKE 'Toyota %' THEN SUBSTRING(name, 8)
    WHEN name LIKE 'Mitsubishi %' THEN SUBSTRING(name, 12)
    WHEN name LIKE 'Daihatsu %' THEN SUBSTRING(name, 10)
    WHEN name LIKE 'Honda %' THEN SUBSTRING(name, 7)
    WHEN name LIKE 'Suzuki %' THEN SUBSTRING(name, 8)
    WHEN name LIKE 'Jeep %' THEN SUBSTRING(name, 6)
    WHEN name LIKE 'Mercedes-Benz %' THEN SUBSTRING(name, 15)
    WHEN name LIKE 'BMW %' THEN SUBSTRING(name, 5)
    WHEN name LIKE 'Audi %' THEN SUBSTRING(name, 6)
    WHEN name LIKE 'Mazda %' THEN SUBSTRING(name, 7)
    WHEN name LIKE 'Kia %' THEN SUBSTRING(name, 5)
    WHEN name LIKE 'Hyundai %' THEN SUBSTRING(name, 9)
    WHEN name LIKE 'Nissan %' THEN SUBSTRING(name, 8)
    ELSE name END),
  CASE
    WHEN name LIKE 'Toyota %' THEN 'Toyota'
    WHEN name LIKE 'Mitsubishi %' THEN 'Mitsubishi'
    WHEN name LIKE 'Daihatsu %' THEN 'Daihatsu'
    WHEN name LIKE 'Honda %' THEN 'Honda'
    WHEN name LIKE 'Suzuki %' THEN 'Suzuki'
    WHEN name LIKE 'Jeep %' THEN 'Jeep'
    WHEN name LIKE 'Mercedes-Benz %' THEN 'Mercedes-Benz'
    WHEN name LIKE 'BMW %' THEN 'BMW'
    WHEN name LIKE 'Audi %' THEN 'Audi'
    WHEN name LIKE 'Mazda %' THEN 'Mazda'
    WHEN name LIKE 'Kia %' THEN 'Kia'
    WHEN name LIKE 'Hyundai %' THEN 'Hyundai'
    WHEN name LIKE 'Nissan %' THEN 'Nissan'
    ELSE 'Lainnya' END,
  type, 5, 'Manual', price_per_day, car_image,
  'Data kendaraan dipindahkan dari database Rental Kay versi sebelumnya.',
  CASE WHEN status = 1 THEN 'available' ELSE 'inactive' END
FROM cars_legacy;

RENAME TABLE orders TO orders_legacy;
CREATE TABLE bookings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  car_id INT UNSIGNED NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  total_days SMALLINT UNSIGNED NOT NULL,
  total_price DECIMAL(12,2) NOT NULL,
  payment_method ENUM('Cash','Transfer') NOT NULL DEFAULT 'Cash',
  status ENUM('pending','approved','rejected','completed') NOT NULL DEFAULT 'pending',
  notes VARCHAR(500) DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY idx_booking_car_dates (car_id,start_date,end_date,status), KEY idx_booking_user (user_id),
  CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT,
  CONSTRAINT fk_booking_car FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO bookings (id, user_id, car_id, start_date, end_date, total_days, total_price, payment_method, status, created_at)
SELECT
  o.order_id, o.user_id, o.car_id, o.start_date, o.end_date,
  GREATEST(DATEDIFF(o.end_date, o.start_date), 1),
  GREATEST(DATEDIFF(o.end_date, o.start_date), 1) * c.price_per_day,
  CASE WHEN LOWER(o.payment_method) IN ('cash','tunai') THEN 'Cash' ELSE 'Transfer' END,
  CASE WHEN o.status = 1 THEN 'completed' ELSE 'pending' END,
  o.order_date
FROM orders_legacy o
JOIN cars c ON c.id = o.car_id
JOIN users u ON u.id = o.user_id;

CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  status ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id), KEY idx_contact_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE cars AUTO_INCREMENT = 22;
ALTER TABLE bookings AUTO_INCREMENT = 37;

SELECT 'users' AS table_name, COUNT(*) AS total FROM users
UNION ALL SELECT 'cars', COUNT(*) FROM cars
UNION ALL SELECT 'bookings', COUNT(*) FROM bookings
UNION ALL SELECT 'cars_legacy', COUNT(*) FROM cars_legacy
UNION ALL SELECT 'orders_legacy', COUNT(*) FROM orders_legacy;
