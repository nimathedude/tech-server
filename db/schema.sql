PRAGMA foreign_keys = ON;

CREATE TABLE users (
  user_id INTEGER PRIMARY KEY AUTOINCREMENT,
  first_name TEXT NOT NULL,
  last_name  TEXT NOT NULL,
  phone      TEXT UNIQUE,
  email      TEXT UNIQUE NOT NULL,
  password_hash TEXT NOT NULL,
  registration_date TEXT NOT NULL DEFAULT (datetime('now')),
  rating REAL,
  rank INTEGER,
  user_type TEXT NOT NULL CHECK (user_type IN ('customer','specialist','admin'))
);

CREATE TABLE specialist_profiles (
  specialist_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER UNIQUE NOT NULL,
  certifications TEXT,
  hourly_rate REAL,
  service_area TEXT,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE skills (
  skill_id INTEGER PRIMARY KEY AUTOINCREMENT,
  skill_name TEXT UNIQUE NOT NULL,
  description TEXT
);

CREATE TABLE specialist_skills (
  specialist_id INTEGER NOT NULL,
  skill_id INTEGER NOT NULL,
  PRIMARY KEY (specialist_id, skill_id),
  FOREIGN KEY (specialist_id) REFERENCES specialist_profiles(specialist_id) ON DELETE CASCADE,
  FOREIGN KEY (skill_id) REFERENCES skills(skill_id) ON DELETE RESTRICT
);

CREATE TABLE availability (
  availability_id INTEGER PRIMARY KEY AUTOINCREMENT,
  specialist_id INTEGER NOT NULL,
  available_from TEXT NOT NULL,
  available_to   TEXT NOT NULL,
  status TEXT NOT NULL CHECK (status IN ('free','reserved','unavailable')),
  FOREIGN KEY (specialist_id) REFERENCES specialist_profiles(specialist_id) ON DELETE CASCADE,
  CHECK (available_to > available_from)
);

CREATE TABLE categories (
  category_id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_name TEXT UNIQUE NOT NULL,
  description TEXT
);

CREATE TABLE products (
  product_id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_id INTEGER NOT NULL,
  name TEXT NOT NULL,
  technical_specs TEXT,
  stock_quantity INTEGER NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
  price REAL NOT NULL CHECK (price >= 0),
  warranty_info TEXT,
  warranty_expiry TEXT,
  discount_percentage REAL DEFAULT 0 CHECK (discount_percentage >= 0 AND discount_percentage <= 100),
  images TEXT,
  FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE RESTRICT
);

CREATE TABLE orders (
  order_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  order_date TEXT NOT NULL DEFAULT (datetime('now')),
  total_amount REAL NOT NULL DEFAULT 0 CHECK (total_amount >= 0),
  status TEXT NOT NULL CHECK (status IN ('pending','paid','shipped','delivered','cancelled')),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT
);

CREATE TABLE order_items (
  order_item_id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER NOT NULL,
  product_id INTEGER NOT NULL,
  quantity INTEGER NOT NULL CHECK (quantity > 0),
  unit_price REAL NOT NULL CHECK (unit_price >= 0),
  UNIQUE(order_id, product_id),
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE RESTRICT
);

CREATE TABLE shipments (
  shipment_id INTEGER PRIMARY KEY AUTOINCREMENT,
  order_id INTEGER UNIQUE NOT NULL,
  shipping_method TEXT NOT NULL,
  tracking_code TEXT UNIQUE,
  status TEXT NOT NULL CHECK (status IN ('preparing','shipped','delivered','returned')),
  shipped_date TEXT,
  delivered_date TEXT,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE
);

CREATE TABLE service_requests (
  request_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  specialist_id INTEGER,
  service_type TEXT NOT NULL,
  problem_description TEXT NOT NULL,
  service_address TEXT,
  priority_level TEXT NOT NULL CHECK (priority_level IN ('low','medium','high','urgent')),
  status TEXT NOT NULL CHECK (status IN ('created','accepted','scheduled','in_progress','done','cancelled')),
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT,
  FOREIGN KEY (specialist_id) REFERENCES specialist_profiles(specialist_id) ON DELETE SET NULL
);

CREATE TABLE schedules (
  schedule_id INTEGER PRIMARY KEY AUTOINCREMENT,
  request_id INTEGER UNIQUE NOT NULL,
  proposed_time_1 TEXT,
  proposed_time_2 TEXT,
  proposed_time_3 TEXT,
  final_time TEXT,
  status TEXT NOT NULL CHECK (status IN ('proposed','confirmed','rescheduled','cancelled')),
  FOREIGN KEY (request_id) REFERENCES service_requests(request_id) ON DELETE CASCADE
);

CREATE TABLE technical_reports (
  report_id INTEGER PRIMARY KEY AUTOINCREMENT,
  request_id INTEGER UNIQUE NOT NULL,
  report_content TEXT NOT NULL,
  final_cost REAL NOT NULL CHECK (final_cost >= 0),
  completion_date TEXT,
  FOREIGN KEY (request_id) REFERENCES service_requests(request_id) ON DELETE CASCADE
);

CREATE TABLE wallets (
  wallet_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER UNIQUE NOT NULL,
  balance REAL NOT NULL DEFAULT 0 CHECK (balance >= 0),
  last_updated TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE transactions (
  transaction_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  order_id INTEGER,
  request_id INTEGER,
  payment_type TEXT NOT NULL CHECK (payment_type IN ('card','cash','wallet','gateway')),
  amount REAL NOT NULL CHECK (amount >= 0),
  payment_date TEXT NOT NULL DEFAULT (datetime('now')),
  status TEXT NOT NULL CHECK (status IN ('pending','success','failed','refunded')),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT,
  FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE SET NULL,
  FOREIGN KEY (request_id) REFERENCES service_requests(request_id) ON DELETE SET NULL,
  CHECK (
    (order_id IS NOT NULL) + (request_id IS NOT NULL) <= 1
  )
);

CREATE TABLE reviews (
  review_id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  product_id INTEGER,
  specialist_id INTEGER,
  rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment TEXT,
  review_date TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
  FOREIGN KEY (specialist_id) REFERENCES specialist_profiles(specialist_id) ON DELETE CASCADE,
  CHECK (
    (product_id IS NOT NULL) + (specialist_id IS NOT NULL) = 1
  )
);
