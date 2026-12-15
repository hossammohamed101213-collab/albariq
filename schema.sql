CREATE TABLE IF NOT EXISTS products(
 sku text PRIMARY KEY, name_en text NOT NULL, name_ar text NOT NULL DEFAULT '', category text NOT NULL,
 description_en text NOT NULL DEFAULT '', description_ar text NOT NULL DEFAULT '', image text NOT NULL DEFAULT '',
 price_fils integer CHECK(price_fils IS NULL OR price_fils>=0), cost_fils integer CHECK(cost_fils IS NULL OR cost_fils>=0),
 stock integer NOT NULL DEFAULT 0 CHECK(stock>=0), reorder_level integer NOT NULL DEFAULT 5 CHECK(reorder_level BETWEEN 1 AND 9),
 active boolean NOT NULL DEFAULT true, updated_at timestamptz NOT NULL DEFAULT now());
CREATE TABLE IF NOT EXISTS shipping_rates(emirate text PRIMARY KEY, fee_fils integer NOT NULL CHECK(fee_fils>=0), active boolean NOT NULL DEFAULT false);
CREATE TABLE IF NOT EXISTS orders(
 id bigserial PRIMARY KEY, reference uuid NOT NULL UNIQUE, customer_name text NOT NULL, email text NOT NULL, phone text NOT NULL,
 emirate text NOT NULL, address text NOT NULL, notes text NOT NULL DEFAULT '', items jsonb NOT NULL,
 subtotal_fils integer NOT NULL, shipping_fils integer NOT NULL, total_fils integer NOT NULL,
 cogs_fils integer NOT NULL DEFAULT 0, status text NOT NULL DEFAULT 'pending_payment', payment_id text,
 paid_at timestamptz, quiqup_uuid uuid, quiqup_order_id text, quiqup_payload jsonb, fulfilment_status text,
 created_at timestamptz NOT NULL DEFAULT now());
CREATE INDEX IF NOT EXISTS orders_status_created ON orders(status,created_at DESC);
CREATE TABLE IF NOT EXISTS webhook_events(provider text NOT NULL,event_id text NOT NULL,payload jsonb NOT NULL,received_at timestamptz NOT NULL DEFAULT now(),PRIMARY KEY(provider,event_id));
CREATE TABLE IF NOT EXISTS expenses(id bigserial PRIMARY KEY,label text NOT NULL,amount_fils integer NOT NULL CHECK(amount_fils>=0),paid_at timestamptz NOT NULL DEFAULT now());
CREATE TABLE IF NOT EXISTS payables(id bigserial PRIMARY KEY,kind text NOT NULL CHECK(kind IN ('receivable','payable')),party text NOT NULL,description text NOT NULL DEFAULT '',amount_fils integer NOT NULL CHECK(amount_fils>=0),due_at timestamptz NOT NULL,settled_at timestamptz,created_at timestamptz NOT NULL DEFAULT now());
CREATE TABLE IF NOT EXISTS integration_settings(provider text PRIMARY KEY CHECK(provider IN ('paymennt','quiqup')),encrypted_config text NOT NULL,enabled boolean NOT NULL DEFAULT true,mode text NOT NULL,last_test_at timestamptz,last_test_ok boolean,last_test_message text,updated_at timestamptz NOT NULL DEFAULT now());

INSERT INTO shipping_rates(emirate,fee_fils,active) VALUES
('Abu Dhabi',0,false),('Ajman',0,false),('Dubai',0,false),('Fujairah',0,false),('Ras Al Khaimah',0,false),('Sharjah',0,false),('Umm Al Quwain',0,false)
ON CONFLICT(emirate) DO NOTHING;
