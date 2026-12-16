@once
    <style>
        .legal-page { color-scheme: dark; }
        [data-theme='light'] .legal-page { color-scheme: light; }
        .legal-anchor { scroll-margin-top: 7rem; }
        .legal-document p, .legal-document li { text-wrap: pretty; }
        .legal-toc a:focus-visible,
        .legal-page a:focus-visible {
            outline: 2px solid rgba(247, 166, 0, .8);
            outline-offset: 3px;
        }

        @media (prefers-reduced-motion: reduce) {
            .legal-page .animate-pulse { animation: none !important; }
            .legal-page * { scroll-behavior: auto !important; }
        }

        @media print {
            .legal-page {
                background: #fff !important;
                color: #111 !important;
                padding: 0 !important;
            }
            .legal-page .legal-decoration,
            .legal-page .legal-toc,
            .legal-page .legal-cta {
                display: none !important;
            }
            .legal-page .legal-document {
                max-width: none !important;
                border: 0 !important;
                box-shadow: none !important;
                background: transparent !important;
                padding: 0 !important;
            }
            .legal-page h1,
            .legal-page h2,
            .legal-page h3,
            .legal-page p,
            .legal-page li,
            .legal-page span {
                color: #111 !important;
                text-shadow: none !important;
            }
            .legal-page a { color: #111 !important; text-decoration: underline; }
        }
    </style>
@endonce
