<footer class="content-footer footer erp-admin-footer" style="margin-top: auto;">
    <style>
        .erp-admin-footer {
            background: #ffffff;
            border-top: 1px solid #E2E8F0;
            padding: 0.65rem 1.25rem;
            font-size: 0.8rem;
            color: #64748B;
        }
        .erp-footer-brand {
            font-weight: 700;
            color: #062E39;
        }
        .erp-footer-dev {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .erp-footer-dev-name {
            font-weight: 700;
            color: #062E39;
        }
        .erp-footer-phone {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            background: rgba(253, 85, 35, 0.1);
            border: 1px solid rgba(253, 85, 35, 0.24);
            color: #FD5523 !important;
            font-weight: 700;
            font-size: 0.77rem;
            text-decoration: none !important;
            transition: all 0.15s ease;
        }
        .erp-footer-phone:hover {
            background: #FD5523;
            border-color: #FD5523;
            color: #FFFFFF !important;
        }
    </style>
    <div class="container-fluid d-flex flex-wrap justify-content-between align-items-center gap-2 px-0">
        <div>
            &copy; {{ date('Y') }} <span class="erp-footer-brand">Bhadrecha</span>. All rights reserved.
        </div>
        <div class="erp-footer-dev">
            <span>Developed &amp; Designed by <span class="erp-footer-dev-name">GSG Web Soft</span></span>
            <a href="tel:+919829507344" class="erp-footer-phone" title="Call GSG Web Soft">
                <i class="bx bx-phone-call"></i>
                <span>9829507344</span>
            </a>
        </div>
    </div>
</footer>
