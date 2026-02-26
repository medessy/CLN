CREATE TABLE companies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  rc_number VARCHAR(50) NULL,
  tin VARCHAR(50) NULL,
  email VARCHAR(120) NULL,
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  status ENUM('pending','active','suspended') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NULL,
  role_id INT NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id),
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE routes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  route_name VARCHAR(120) NOT NULL,
  distance_km DECIMAL(10,2) NOT NULL,
  origin_lat DECIMAL(10,6) NULL,
  origin_lng DECIMAL(10,6) NULL,
  destination_lat DECIMAL(10,6) NULL,
  destination_lng DECIMAL(10,6) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE shipment_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  reference_no VARCHAR(50) NOT NULL,
  cargo_type VARCHAR(50) NOT NULL,
  direction ENUM('northbound','southbound') NOT NULL,
  origin_route_id INT NOT NULL,
  destination_route_id INT NOT NULL,
  cargo_weight_tonnes DECIMAL(10,2) NOT NULL,
  requested_date DATE NOT NULL,
  status ENUM('pending','matched','in_trip','delivered') NOT NULL DEFAULT 'pending',
  notes TEXT NULL,
  FOREIGN KEY (company_id) REFERENCES companies(id)
);

CREATE TABLE vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  plate_no VARCHAR(30) NOT NULL UNIQUE,
  type VARCHAR(50) NOT NULL,
  capacity_tonnes DECIMAL(10,2) NOT NULL,
  cbm DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('active','maintenance','inactive') NOT NULL DEFAULT 'active',
  assigned_company_id INT NULL,
  last_lat DECIMAL(10,6) NULL,
  last_lng DECIMAL(10,6) NULL,
  last_ping_at DATETIME NULL,
  FOREIGN KEY (assigned_company_id) REFERENCES companies(id)
);

CREATE TABLE vehicle_lease_schedules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL UNIQUE,
  monthly_fixed_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
  cost_per_km DECIMAL(12,2) NOT NULL DEFAULT 0,
  fuel_economy_kmpl DECIMAL(10,2) NOT NULL DEFAULT 2.8,
  diesel_price_per_litre DECIMAL(10,2) NOT NULL DEFAULT 990,
  dispatch_allowance DECIMAL(12,2) NOT NULL DEFAULT 25000,
  overhead_pct DECIMAL(5,2) NOT NULL DEFAULT 25,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);

CREATE TABLE drivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  license_no VARCHAR(60) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  kpi_star_rating DECIMAL(3,2) NOT NULL DEFAULT 3.0
);

CREATE TABLE trips (
  id INT AUTO_INCREMENT PRIMARY KEY,
  trip_no VARCHAR(30) NOT NULL UNIQUE,
  route_id INT NOT NULL,
  vehicle_id INT NULL,
  driver_id INT NULL,
  qr_token VARCHAR(80) NOT NULL UNIQUE,
  status ENUM('planned','dispatched','in_transit','arrived','completed') NOT NULL DEFAULT 'planned',
  estimated_arrival DATETIME NULL,
  actual_arrival DATETIME NULL,
  backhaul_efficiency_pct DECIMAL(5,2) NOT NULL DEFAULT 0,
  speed_violations INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (route_id) REFERENCES routes(id),
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id),
  FOREIGN KEY (driver_id) REFERENCES drivers(id)
);

CREATE TABLE trip_shipments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  trip_id INT NOT NULL,
  shipment_id INT NOT NULL,
  leg ENUM('outbound','backhaul') NOT NULL,
  distance_km DECIMAL(10,2) NOT NULL,
  tkms DECIMAL(12,2) NOT NULL,
  UNIQUE KEY uniq_trip_shipment (trip_id, shipment_id),
  FOREIGN KEY (trip_id) REFERENCES trips(id),
  FOREIGN KEY (shipment_id) REFERENCES shipment_requests(id)
);

CREATE TABLE trip_checkins (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  trip_id INT NOT NULL,
  driver_id INT NULL,
  checkin_type ENUM('pickup','delivery') NOT NULL,
  lat DECIMAL(10,6) NOT NULL,
  lng DECIMAL(10,6) NOT NULL,
  geofence_pass TINYINT(1) NOT NULL DEFAULT 0,
  override_reason VARCHAR(255) NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (trip_id) REFERENCES trips(id),
  FOREIGN KEY (driver_id) REFERENCES drivers(id)
);

CREATE TABLE pod_otps (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  trip_id INT NOT NULL,
  code VARCHAR(10) NOT NULL,
  expires_at DATETIME NOT NULL,
  verified_at DATETIME NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (trip_id) REFERENCES trips(id)
);


CREATE TABLE billing_runs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  run_no VARCHAR(40) NOT NULL UNIQUE,
  period_start DATE NOT NULL,
  period_end DATE NOT NULL,
  status ENUM('draft','approved','issued') NOT NULL DEFAULT 'draft',
  total_tkms DECIMAL(14,2) NOT NULL DEFAULT 0,
  total_amount DECIMAL(14,2) NOT NULL DEFAULT 0,
  created_by INT NOT NULL,
  created_at DATETIME NOT NULL,
  approved_at DATETIME NULL,
  issued_at DATETIME NULL,
  FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE billing_run_lines (
  id INT AUTO_INCREMENT PRIMARY KEY,
  billing_run_id INT NOT NULL,
  company_id INT NOT NULL,
  tkms DECIMAL(14,2) NOT NULL,
  subtotal DECIMAL(14,2) NOT NULL,
  platform_fee DECIMAL(14,2) NOT NULL,
  vat_amount DECIMAL(14,2) NOT NULL,
  total_amount DECIMAL(14,2) NOT NULL,
  approved TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (billing_run_id) REFERENCES billing_runs(id),
  FOREIGN KEY (company_id) REFERENCES companies(id)
);

CREATE TABLE invoices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  trip_id INT NULL,
  invoice_no VARCHAR(40) NOT NULL UNIQUE,
  subtotal DECIMAL(12,2) NOT NULL,
  platform_fee DECIMAL(12,2) NOT NULL,
  vat_amount DECIMAL(12,2) NOT NULL,
  total_amount DECIMAL(12,2) NOT NULL,
  status ENUM('draft','sent','partially_paid','paid','overdue','void') NOT NULL DEFAULT 'draft',
  due_date DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id),
  FOREIGN KEY (trip_id) REFERENCES trips(id)
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  method VARCHAR(30) NOT NULL,
  reference_no VARCHAR(80) NULL,
  paid_at DATETIME NOT NULL,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id)
);

CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NULL,
  trip_id INT NULL,
  invoice_id INT NULL,
  uploaded_by INT NOT NULL,
  document_type ENUM('pod','waybill','contract','general') NOT NULL DEFAULT 'general',
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(120) NOT NULL,
  file_size INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id),
  FOREIGN KEY (trip_id) REFERENCES trips(id),
  FOREIGN KEY (invoice_id) REFERENCES invoices(id),
  FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  body TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE audit_logs (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  action VARCHAR(120) NOT NULL,
  entity VARCHAR(80) NOT NULL,
  entity_id INT NOT NULL,
  payload_json TEXT NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_audit_user (user_id),
  INDEX idx_audit_action (action),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE login_attempts (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  ip_address VARCHAR(64) NOT NULL,
  email VARCHAR(120) NOT NULL,
  was_successful TINYINT(1) NOT NULL DEFAULT 0,
  attempted_at DATETIME NOT NULL,
  INDEX idx_login_attempts (ip_address, email, attempted_at)
);

CREATE TABLE password_resets (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token VARCHAR(128) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL,
  created_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT NOT NULL
);

CREATE TABLE tracker_devices (
  id INT AUTO_INCREMENT PRIMARY KEY,
  vehicle_id INT NOT NULL,
  imei VARCHAR(30) NOT NULL UNIQUE,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);

CREATE TABLE tracker_pings (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  device_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  lat DECIMAL(10,6) NOT NULL,
  lng DECIMAL(10,6) NOT NULL,
  speed_kmh DECIMAL(8,2) NOT NULL DEFAULT 0,
  heading DECIMAL(8,2) NOT NULL DEFAULT 0,
  ignition TINYINT(1) NOT NULL DEFAULT 0,
  odometer DECIMAL(12,2) NOT NULL DEFAULT 0,
  pinged_at DATETIME NOT NULL,
  INDEX idx_vehicle_ping (vehicle_id, pinged_at),
  FOREIGN KEY (device_id) REFERENCES tracker_devices(id),
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);
