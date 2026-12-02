
USE cleaning_booking;

INSERT INTO users (username, email, password_hash, role) VALUES
('admin',  'admin@gmail.com',  '$2y$10$57JFYu2.Et1lqnFsl5TmQ.4Z9XIBnM2SMMTVMf0BS.4MMiNuiKim2', 'admin'),
('client', 'client@gmail.com', '$2y$10$9QF0J7nKHMJlUTNi1h61Pu8vAM3GC9VayUvDpSugkL81/PPAi1HRK', 'client');

INSERT INTO cleaners (full_name, phone, rating) VALUES
('Jean Bosco Niyonzima', '+250788100002', 4.5),
('Grace Mukamana', '+250788100003', 4.9),
('Eric Habimana',  '+250788100004', 4.2),
('Claudine Uwera', '+250788100005', 4.7);

INSERT INTO services (name, price, duration_hours) VALUES
('Standard House Cleaning', 25000.00, 3.0),
('Deep Cleaning',           50000.00, 6.0),
('Kitchen & Bathroom Cleaning', 20000.00, 2.0),
('Move-in / Move-out Cleaning', 70000.00, 8.0),
('Window Cleaning',         15000.00, 1.5);

SET @booking_user_id = (
  SELECT user_id FROM users WHERE email = 'client@gmail.com'
);

INSERT INTO bookings (user_id, client_name, client_phone, cleaner_id, service_id, booking_date, status) VALUES
(@booking_user_id, 'Marie Claire',  '+250788200001', 1, 1, '2026-12-01 09:00:00', 'confirmed'),
(@booking_user_id, 'Patrick Nshuti','+250788200002', 2, 2, '2026-12-02 08:00:00', 'pending'),
(@booking_user_id, 'Diane Ineza',   '+250788200003', 3, 3, '2026-12-03 14:00:00', 'pending'),
(@booking_user_id, 'Samuel Kamanzi','+250788200004', 1, 5, '2026-11-15 10:00:00', 'completed'),
(@booking_user_id, 'Claudine Uwera','+250788200005', 4, 4, '2026-12-05 07:30:00', 'cancelled');