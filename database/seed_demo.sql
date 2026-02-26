INSERT INTO companies (name, rc_number, tin, email, phone, address, status) VALUES
('Medessy Enterprises Limited','RC1001','TIN1001','admin@medessy.local','08010000000','Lagos, Nigeria','active'),
('Nigerian Bottling Company','RC2001','TIN2001','ops@nbc.local','08020000000','Agbara, Ogun','active'),
('International Breweries','RC2002','TIN2002','ops@ib.local','08030000000','Onitsha, Anambra','active');

INSERT INTO roles (name) VALUES
('super_admin'),('ops_manager'),('finance_officer'),('dispatcher'),('company_admin'),('company_ops'),('company_finance'),('driver'),('auditor');

INSERT INTO users (company_id, role_id, full_name, email, password_hash, status) VALUES
(1,1,'System Admin','admin@medessy.local','$2y$12$cI4hzvA5.kSx3FG2B6Aa8OzbyP5xLpvW.8fDClvXhU7zJDt0gNgfu','active'),
(2,5,'NBC Admin','admin@nbc.local','$2y$12$cI4hzvA5.kSx3FG2B6Aa8OzbyP5xLpvW.8fDClvXhU7zJDt0gNgfu','active'),
(3,5,'IB Admin','admin@ib.local','$2y$12$cI4hzvA5.kSx3FG2B6Aa8OzbyP5xLpvW.8fDClvXhU7zJDt0gNgfu','active');

INSERT INTO vehicles (plate_no, type, capacity_tonnes, cbm, status, assigned_company_id, last_lat, last_lng) VALUES
('KJA-112AA','40FT TRUCK',30,70,'active',2,6.5244,3.3792),
('KAN-404BB','40FT TRUCK',30,72,'active',3,12.0022,8.5920);

INSERT INTO vehicle_lease_schedules (vehicle_id, monthly_fixed_cost, cost_per_km, fuel_economy_kmpl, diesel_price_per_litre, dispatch_allowance, overhead_pct) VALUES
(1,7164536.68,1194.09,2.8,990,25000,25),
(2,7164536.68,1194.09,2.8,990,25000,25);

INSERT INTO drivers (full_name, phone, license_no, status, kpi_star_rating) VALUES
('Ibrahim Musa','08030000001','LIC-1001','active',4.5),
('Chinedu Okafor','08030000002','LIC-1002','active',4.2);

INSERT INTO tracker_devices (vehicle_id, imei, status) VALUES
(1,'22108788888884','active'),
(2,'22108788888885','active');

INSERT INTO shipment_requests (company_id, reference_no, cargo_type, direction, origin_route_id, destination_route_id, cargo_weight_tonnes, requested_date, status, notes) VALUES
(2,'SHP-0001','finished_goods','southbound',1,2,18,'2026-02-10','in_trip','Coca-cola finished goods'),
(3,'SHP-0002','raw_materials','northbound',2,1,12,'2026-02-11','in_trip','PET preforms pickup');

INSERT INTO trips (trip_no, route_id, vehicle_id, driver_id, qr_token, status, estimated_arrival, backhaul_efficiency_pct) VALUES
('TRP-1001',1,1,1,'demo-trip-token-1001','in_transit','2026-02-12 18:00:00',60.00);

INSERT INTO trip_shipments (trip_id, shipment_id, leg, distance_km, tkms) VALUES
(1,1,'outbound',1020,18360),
(1,2,'backhaul',1020,12240);

INSERT INTO trip_checkins (trip_id, driver_id, checkin_type, lat, lng, geofence_pass, override_reason, created_at) VALUES
(1,1,'pickup',6.5012,3.2052,1,NULL,NOW());

INSERT INTO pod_otps (trip_id, code, expires_at, verified_at, created_at) VALUES
(1,'123456',DATE_ADD(NOW(), INTERVAL 1 HOUR),NULL,NOW());

INSERT INTO invoices (company_id, trip_id, invoice_no, subtotal, platform_fee, vat_amount, total_amount, status, due_date) VALUES
(2,1,'INV-2026-001',1200000,144000,100800,1444800,'sent','2026-03-05');

INSERT INTO notifications (user_id, title, body, is_read) VALUES
(1,'Tracker Alert','Vehicle KJA-112AA has entered destination geofence.',0),
(1,'Billing Reminder','Bi-monthly billing run scheduled for next cycle.',0);

INSERT INTO audit_logs (user_id, action, entity, entity_id, payload_json, created_at) VALUES
(1,'seed:init','system',1,'{"source":"seed_demo.sql"}', NOW());

INSERT INTO billing_runs (run_no, period_start, period_end, status, total_tkms, total_amount, created_by, created_at, approved_at, issued_at) VALUES
('BR-2026-02A','2026-02-01','2026-02-15','approved',30600,1444800,1,NOW(),NOW(),NULL);

INSERT INTO billing_run_lines (billing_run_id, company_id, tkms, subtotal, platform_fee, vat_amount, total_amount, approved) VALUES
(1,2,18360,900000,108000,75600,1083600,1),
(1,3,12240,600000,72000,50400,722400,1);
