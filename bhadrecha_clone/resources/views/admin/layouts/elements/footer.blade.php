<footer class="content-footer footer erp-admin-footer" style="margin-top: auto;">
    <style>
        .erp-admin-footer {
            background: linear-gradient(180deg, rgba(248, 250, 251, 0) 0%, rgba(248, 250, 251, 0.92) 35%, #F8FAFB 100%) !important;
            border-top: none !important;
            padding: 0.45rem 1.5rem 0.6rem !important;
            position: sticky;
            bottom: 0;
            z-index: 95;
            margin-top: auto !important;
            width: 100%;
        }
        .erp-footer-bar {
            background:
                radial-gradient(circle at 92% 50%, rgba(253, 85, 35, 0.18) 0%, transparent 35%),
                linear-gradient(90deg, #041E25 0%, #062E39 52%, #0A4150 100%);
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 10px;
            padding: 0.65rem 1.15rem;
            box-shadow: 0 4px 16px rgba(4, 30, 37, 0.14);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            font-size: 0.8rem;
            color: #94A3B8;
            position: relative;
            overflow: hidden;
        }
        .erp-footer-bar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 16px;
            right: 16px;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, rgba(253, 85, 35, 0.7) 50%, transparent 100%);
            pointer-events: none;
        }
        .erp-footer-copy {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: #CBD5E1;
        }
        .erp-footer-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #FD5523;
            flex-shrink: 0;
        }
        .erp-footer-brand {
            font-weight: 700;
            color: #FFFFFF;
        }
        .erp-footer-dev {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.6rem;
            color: #CBD5E1;
        }
        .erp-footer-dev-name {
            font-weight: 700;
            color: #FFFFFF;
        }
        .erp-footer-phone {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #FD5523 0%, #FF7043 100%);
            color: #FFFFFF !important;
            font-weight: 700;
            font-size: 0.76rem;
            text-decoration: none !important;
            box-shadow: 0 3px 10px rgba(253, 85, 35, 0.3);
            transition: all 0.16s ease;
        }
        .erp-footer-phone:hover {
            box-shadow: 0 4px 14px rgba(253, 85, 35, 0.45);
            transform: translateY(-1px);
            color: #FFFFFF !important;
        }
        @media (max-width: 767.98px) {
            .erp-admin-footer {
                padding: 0.5rem 0.75rem 0.75rem !important;
            }
            .erp-footer-bar {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
    <div class="erp-footer-bar">
        <div class="erp-footer-copy">
            <span class="erp-footer-dot"></span>
            <span>&copy; {{ date('Y') }} <span class="erp-footer-brand">Bhadrecha</span>. All rights reserved.</span>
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
