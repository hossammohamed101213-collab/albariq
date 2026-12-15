# Al Bariq online store

This is the sales application: bilingual storefront, shopping bag, AED checkout, PostgreSQL catalog and order database, basic-auth protected admin, stock threshold alerts, sales/COGS reporting, Paymennt hosted checkout, and Quiqup delivery API hooks. It is not a static preview.

## Local shopping and payment preview

Run `node preview-server.js` and open `http://127.0.0.1:8765` to try adding products to the bag and completing the checkout form. Product buttons add directly to the bag; product cards do not send the customer to WhatsApp. The local preview uses invented in-memory product prices and stock. Checkout leads to `demo-payment.html`, where the payment step can be previewed without taking payment or creating an order. This is only for reviewing the customer journey; it is not a substitute for an enabled payment provider or production server. Set `PORT` to use another local port.

## Before taking real orders

The catalogue is seeded with the product names present in the reconstructed storefront. Prices and available stock are intentionally unset (stock starts at zero). A store manager must enter verified price, unit cost and stock in `/admin`; enable products only after that. Set and activate the correct shipping rate for each UAE emirate in `shipping_rates` before checkout will accept orders. Enter provider credentials and pickup details in the admin integration panels. Never commit `.env` or payment/shipping credentials.

## Run on Hostinger

Use a Hostinger VPS or another Node.js host that supports a persistent Node server and PostgreSQL; ordinary static hosting cannot run the API. Put the project on the server, create a PostgreSQL database, configure the environment variables from `.env.example` in the hosting control panel, install production packages with `npm install --omit=dev`, then run `npm run db:init`, `npm run db:seed`, and `npm start`. Put HTTPS in front of port 3000 (Hostinger reverse proxy or a managed proxy) and set `STORE_URL` to the public HTTPS origin. Configure backups and process restart at the host.

For local server deployment with Docker, set `POSTGRES_PASSWORD`, update `DATABASE_URL` in `.env` to `postgresql://albariq:<password>@db:5432/albariq`, start `docker compose up -d --build`, then run the schema and seed commands inside the application container.

## Paymennt

Open `/admin` → Payment and delivery integrations. Select Test first, enter API key, API secret, and webhook signing secret, save, then use Test connection. The test makes a read-only request and does not create a charge. Switch to Live only after Paymennt activates production credentials; save and test again. Register `https://YOUR_DOMAIN/api/paymennt/webhook` in Paymennt. Only a verified paid webhook marks an order paid and starts shipping.

## Quiqup

Open `/admin` → Payment and delivery integrations. Enter the Quiqup token, webhook signing secret, enabled service type and the pickup contact/address exactly as confirmed by Quiqup. Save, then Test connection. This is a read-only request to list at most one order and does not create a shipment. Use Staging until Quiqup activates live access. Register `https://YOUR_DOMAIN/api/quiqup/webhook`. Customer orders are sent to Quiqup only after payment verification; the server requests collection readiness. Delivery fees are maintained by the merchant in the admin panel because Quiqup's custom API does not supply the storefront a live checkout quote.

Provider secrets are encrypted using AES-256-GCM before being stored in PostgreSQL. The encryption key is generated automatically in the private server home directory at `~/.albariq/integration.key`; it is never returned to the browser or stored in the database. Keep this file private and include its directory in server backups. For Docker Compose it is persisted in the `albariq-secrets` named volume. If that key is lost, saved provider credentials must be entered again.

## Admin and accounting

Open `/admin` and authenticate using `ADMIN_USER` and a long unique `ADMIN_PASSWORD`. The panel edits sale price, cost of goods, on-hand units, reorder threshold (1–9), and sale availability. It displays orders, low-stock alerts, sales, COGS and gross profit. Net profit is currently gross profit less recorded expenses; record actual delivery/payment operating expenses for the accounting period before treating it as a final figure. Payables and receivables can be stored in `payables`; overdue balances are summarized by the admin endpoint. The first version does not yet include an accounting-entry form, refunds, tax invoices, customer login, or automated cancellation timeout.

## Operational limits

The app source cannot activate merchant accounts, obtain secrets, configure DNS/HTTPS, verify product prices or quantities, or publish to the user's Hostinger account. Until these items are completed, the project is prepared for merchant setup but is not a live operating store. Keep order status controlled by verified provider webhooks and reconcile failed/expired payment sessions and delivery exceptions with the provider dashboard.

