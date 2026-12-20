import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import { execFileSync } from 'node:child_process';

const ROOT = path.resolve(import.meta.dirname, '..');
const read = (rel) => fs.readFileSync(path.join(ROOT, rel), 'utf8');

const JS_FILES = [
  'app.js',
  'commerce.js',
  'demo-payment.js',
  'payment-return.js',
  'preview-server.js',
  'seed.js',
  'server.js',
  'admin/admin.js',
  'storefront/app.js',
  'scripts/init-db.js',
];

test('All JavaScript files pass node --check syntax verification', () => {
  for (const rel of JS_FILES) {
    const full = path.join(ROOT, rel);
    assert.ok(fs.existsSync(full), `Missing file: ${rel}`);
    execFileSync(process.execPath, ['--check', full], { stdio: 'pipe' });
  }
});

test('panel/api.php: toggle_integration preserves existing API keys (regression)', () => {
  const php = read('panel/api.php');
  assert.match(php, /\$data\['integrations'\]\[\$id\]\s*=\s*array_merge\(\$prev,\s*\[/);
});

test('panel/api.php: public_checkout computes subtotal server-side from WooCommerce (regression)', () => {
  const php = read('panel/api.php');
  assert.match(php, /wc_request\(\$data,\s*'GET',\s*'products',\s*null,\s*\[\s*'include'/);
  assert.doesNotMatch(php, /\$price\s*=\s*max\(0\.0,\s*\(float\)\(\$it\['price'\]/);
  assert.match(php, /if\s*\(\$pid\s*<=\s*0\s*\|\|\s*\$qty\s*<\s*1\s*\|\|\s*\$qty\s*>\s*50\)/);
  assert.match(php, /if\s*\(\$stockStatus\s*===\s*'outofstock'\)/);
});

test('panel/api.php: save_wc_settings enforces public HTTPS URLs (SSRF guard)', () => {
  const php = read('panel/api.php');
  assert.match(php, /function is_safe_public_https_url/);
  assert.match(php, /FILTER_FLAG_NO_PRIV_RANGE\s*\|\s*FILTER_FLAG_NO_RES_RANGE/);
  assert.match(php, /if\s*\(!is_safe_public_https_url\(\$storeUrl\)\)/);
});

test('panel/api.php: change_password regenerates session & CSRF and is rate limited', () => {
  const php = read('panel/api.php');
  const idx = php.indexOf("case 'change_password':");
  assert.ok(idx > -1);
  const block = php.slice(idx, idx + 1400);
  assert.match(block, /is_rate_limited\(\$data\)/);
  assert.match(block, /record_failed_attempt\(\$data\)/);
  assert.match(block, /session_regenerate_id\(true\)/);
  assert.match(block, /\$_SESSION\['csrf_token'\]\s*=\s*bin2hex/);
});

test('panel/api.php: upload_image verifies image dimensions and writes uploads/.htaccess', () => {
  const php = read('panel/api.php');
  assert.match(php, /@getimagesize\(\$file\['tmp_name'\]\)\s*===\s*false/);
  assert.match(php, /\$uploadDir\s*\.\s*'\/\.htaccess'/);
  assert.match(php, /Require all denied/);
});

test('panel/api.php: public endpoints enforce rate limiting and cap data.json growth', () => {
  const php = read('panel/api.php');
  assert.match(php, /is_action_rate_limited\(\$data,\s*'review'/);
  assert.match(php, /is_action_rate_limited\(\$data,\s*'complaint'/);
  assert.match(php, /is_action_rate_limited\(\$data,\s*'order_lookup'/);
  assert.match(php, /is_action_rate_limited\(\$data,\s*'checkout'/);
  assert.match(php, /count\(\$data\['reviews'\]\)\s*>\s*500/);
  assert.match(php, /count\(\$data\['complaints'\]\)\s*>\s*500/);
});

test('panel/api.php: public_checkout creates unpaid orders as pending (regression)', () => {
  const php = read('panel/api.php');
  const idx = php.indexOf("case 'public_checkout':");
  assert.ok(idx > -1);
  const block = php.slice(idx);
  assert.match(block, /'status'\s*=>\s*'pending'/);
  assert.doesNotMatch(block, /'status'\s*=>\s*'processing'/);
});

test('panel/api.php: customer_orders requires both order_number and full UAE phone match (regression)', () => {
  const php = read('panel/api.php');
  const idx = php.indexOf("case 'customer_orders':");
  assert.ok(idx > -1);
  const block = php.slice(idx, idx + 1800);
  assert.match(block, /\$body\['order_number'\]/);
  assert.match(block, /hash_equals\(\$orderNumber,\s*\$num\)/);
  assert.match(block, /hash_equals\(substr\(\$p1,\s*-9\),\s*\$normPhone\)/);
  assert.doesNotMatch(block, /substr\(\$rawPhone,\s*-8\)/);
});

test('server.js: Paymennt webhook checks amount & currency match and bounds authFailures', () => {
  const srv = read('server.js');
  assert.match(srv, /amount_mismatch_review/);
  assert.match(srv, /currencyOk=!paidCur\|\|paidCur==='AED'/);
  assert.match(srv, /authFailures\.size>10000/);
});

test('server.js: admin numeric & string inputs have upper bounds', () => {
  const srv = read('server.js');
  assert.match(srv, /fee>100000/);
  assert.match(srv, /label\.length>200/);
  assert.match(srv, /party\.length>200/);
});

test('panel/.htaccess blocks config.php and data.json direct access', () => {
  const ht = read('panel/.htaccess');
  assert.match(ht, /config\\\.php\|data\\\.json/);
  assert.match(ht, /Options -Indexes/);
  assert.match(ht, /X-Content-Type-Options "nosniff"/);
});

test('Unit logic: UAE mobile validation and free shipping threshold calculation', () => {
  const validUae = (s) => /^(?:9715\d{8}|05\d{8}|5\d{8})$/.test(s.replace(/\D+/g, ''));
  assert.equal(validUae('+971 55 217 6976'), true);
  assert.equal(validUae('0501234567'), true);
  assert.equal(validUae('501234567'), true);
  assert.equal(validUae('+201001234567'), false);
  assert.equal(validUae('041234567'), false);

  const calcShipping = (subtotal, threshold = 500, nextRate = 20) =>
    (threshold > 0 && subtotal >= threshold) ? 0 : nextRate;
  assert.equal(calcShipping(0), 20);
  assert.equal(calcShipping(499.99), 20);
  assert.equal(calcShipping(500), 0);
  assert.equal(calcShipping(750), 0);
});

test('Unit logic: Webhook amount mismatch blocks paid state transition', () => {
  const verifyPaid = (paidAed, paidCur, expectedFils) =>
    Number.isFinite(Number(paidAed)) &&
    Math.round(Number(paidAed) * 100) === expectedFils &&
    (!paidCur || paidCur.toUpperCase() === 'AED');
  assert.equal(verifyPaid(240, 'AED', 24000), true);
  assert.equal(verifyPaid(24, 'AED', 24000), false);
  assert.equal(verifyPaid(240, 'USD', 24000), false);
  assert.equal(verifyPaid(NaN, 'AED', 24000), false);
});

test('No real WooCommerce ck_/cs_ secrets or private keys committed to repo', () => {
  const skip = new Set(['.git', 'node_modules']);
  const secretRe = /\b(?:ck_[0-9a-f]{32,}|cs_[0-9a-f]{32,}|AKIA[0-9A-Z]{16}|-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----)\b/;
  function walk(dir) {
    for (const ent of fs.readdirSync(dir, { withFileTypes: true })) {
      if (skip.has(ent.name)) continue;
      const full = path.join(dir, ent.name);
      if (ent.isDirectory()) walk(full);
      else if (/\.(js|mjs|cjs|php|html|json|md|sql|yml|yaml|env)$/i.test(ent.name)) {
        const content = fs.readFileSync(full, 'utf8');
        assert.doesNotMatch(content, secretRe, `Potential secret found in ${path.relative(ROOT, full)}`);
      }
    }
  }
  walk(ROOT);
});
