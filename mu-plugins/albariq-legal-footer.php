<?php
/**
 * Plugin Name: Al Bariq Legal & Compliance Footer
 * Description: Displays official Sharjah trade license details, payment/shipping badges, and bilingual legal policy links in the footer of albariq.ae.
 */

if (!defined('ABSPATH')) exit;

add_action('wp_footer', function () {
    if (is_admin()) return;
    ?>
    <style>
      .abq-legal-footer {
        background: linear-gradient(180deg, #1d1610 0%, #120d09 100%);
        color: #e6d9c3;
        border-top: 2px solid #c8a25f;
        font-family: 'Cairo', 'Poppins', system-ui, sans-serif;
        padding: 36px 20px 22px;
        direction: rtl;
        text-align: right;
        line-height: 1.7;
        clear: both;
        position: relative;
        z-index: 20;
      }
      .abq-legal-footer * { box-sizing: border-box; }
      .abq-lf-in {
        max-width: 1180px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.3fr 1fr 1fr;
        gap: 28px;
      }
      .abq-lf-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }
      .abq-lf-logo {
        width: 54px; height: 54px; border-radius: 14px; background: #4a1220;
        border: 1.5px solid #c8a25f; padding: 3px; flex-shrink: 0;
      }
      .abq-lf-logo img { width: 100%; height: 100%; object-fit: contain; display: block; border-radius: 10px; }
      .abq-lf-title { color: #f6e7c8; font-size: 18px; font-weight: 800; margin: 0; }
      .abq-lf-sub { color: #c8a25f; font-size: 12.5px; font-weight: 700; margin: 0; }
      .abq-lf-h { color: #f6e7c8; font-size: 15px; font-weight: 800; margin: 0 0 10px; border-bottom: 1px solid rgba(200,162,95,.3); padding-bottom: 6px; }
      .abq-lf-links { list-style: none; margin: 0; padding: 0; }
      .abq-lf-links li { margin-bottom: 6px; }
      .abq-lf-links a { color: #e2d5bf; text-decoration: none; font-size: 13.5px; font-weight: 600; transition: color .15s; }
      .abq-lf-links a:hover { color: #f6e7c8; text-decoration: underline; }
      .abq-lf-badges { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 12px; }
      .abq-lf-pill {
        background: rgba(200,162,95,.14); border: 1px solid rgba(200,162,95,.45);
        color: #f6e7c8; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 700;
      }
      .abq-lf-bottom {
        max-width: 1180px; margin: 24px auto 0; padding-top: 14px;
        border-top: 1px solid rgba(255,255,255,.1);
        text-align: center; font-size: 12.5px; color: #c2b29b;
      }
      @media (max-width: 820px) {
        .abq-lf-in { grid-template-columns: 1fr; gap: 20px; }
      }
    </style>
    <footer class="abq-legal-footer" id="albariq-official-footer">
      <div class="abq-lf-in">
        <div>
          <div class="abq-lf-brand">
            <div class="abq-lf-logo"><img src="https://albariq.ae/favicon.png" alt="Al Bariq"></div>
            <div>
              <p class="abq-lf-title">AL BARIQ OUD &amp; BOKHOUR</p>
              <p class="abq-lf-sub">البارق للعود والبخور ذ.م.م.ش.ش.و</p>
            </div>
          </div>
          <div style="font-size:13px;color:#d6c7b0;">
            <div><strong>رقم الرخصة التجارية (SEDD Sharjah):</strong> 942885 | <strong>رقم السجل:</strong> 926834</div>
            <div><strong>العنوان:</strong> محل رقم 9، بناية اليوسفي، شارع الكورنيش، المجاز 2، الشارقة، الإمارات</div>
            <div><strong>الهاتف / واتساب:</strong> <a href="https://wa.me/971552176976" style="color:#f6e7c8;text-decoration:none" dir="ltr">+971 55 217 6976</a></div>
            <div><strong>البريد:</strong> <a href="mailto:albariq.ae1@gmail.com" style="color:#f6e7c8;text-decoration:none">albariq.ae1@gmail.com</a></div>
          </div>
          <div class="abq-lf-badges">
            <span class="abq-lf-pill">Visa</span>
            <span class="abq-lf-pill">Mastercard</span>
            <span class="abq-lf-pill">Apple Pay</span>
            <span class="abq-lf-pill">Paymennt Secured</span>
            <span class="abq-lf-pill">Quiqup UAE</span>
            <span class="abq-lf-pill">AED</span>
          </div>
        </div>
        <div>
          <p class="abq-lf-h">عن البريق / About Al Bariq</p>
          <ul class="abq-lf-links">
            <li><a href="https://albariq.ae/policies/about.html">من نحن / About Us</a></li>
            <li><a href="https://albariq.ae/policies/contact.html">تواصل معنا / Contact Us</a></li>
            <li><a href="https://albariq.ae/policies/terms.html">الشروط والأحكام / Terms &amp; Conditions</a></li>
            <li><a href="https://albariq.ae/policies/index.html">جميع السياسات / All Policies</a></li>
          </ul>
        </div>
        <div>
          <p class="abq-lf-h">السياسات القانونية / Legal Policies</p>
          <ul class="abq-lf-links">
            <li><a href="https://albariq.ae/policies/payment.html">سياسة الدفع (Paymennt) / Payment Policy</a></li>
            <li><a href="https://albariq.ae/policies/shipping.html">الشحن والتوصيل (Quiqup) / Shipping Policy</a></li>
            <li><a href="https://albariq.ae/policies/returns.html">الاسترجاع والاسترداد / Return &amp; Refund</a></li>
            <li><a href="https://albariq.ae/policies/privacy.html">سياسة الخصوصية / Privacy Policy</a></li>
            <li><a href="https://albariq.ae/policies/cookies.html">سياسة الكوكيز / Cookie Policy</a></li>
          </ul>
        </div>
      </div>
      <div class="abq-lf-bottom">
        © <?php echo date('Y'); ?> <strong>AL BARIQ OUD & BOKHOUR L.L.C.S.P</strong> — البارق للعود والبخور ذ.م.م.ش.ش.و • Sharjah SEDD License #942885 • All Rights Reserved.
      </div>
    </footer>
    <?php
}, 99);
