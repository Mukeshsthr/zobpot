<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ strtoupper($type) }} Certificate - {{ $student_name }}</title>
    <style>
        /*
         * SINGLE SOURCE OF TRUTH: same HTML as Admin Preview (certificate-body).
         * This CSS mirrors certificate-styles.blade.php with DomPDF-safe rules only.
         * Dimensions match Admin Preview: 297mm x 210mm A4 landscape.
         */
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * { margin: 0; padding: 0; }

        html, body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            background: #fff;
            font-family: DejaVu Serif, Georgia, Times New Roman, serif;
            color: #212529;
        }

        .zp-certificate {
            width: 297mm;
            height: 210mm;
            background: #fff;
            position: relative;
            box-sizing: border-box;
            padding: 18mm 16mm 14mm;
            overflow: hidden;
        }

        .zp-certificate .corner {
            position: absolute;
            width: 48px;
            height: 48px;
            z-index: 2;
        }
        .zp-certificate .corner.tl { top: 8mm; left: 8mm; border-top: 4px solid #242a62; border-left: 4px solid #242a62; }
        .zp-certificate .corner.tr { top: 8mm; right: 8mm; border-top: 4px solid #f26e2c; border-right: 4px solid #f26e2c; }
        .zp-certificate .corner.bl { bottom: 8mm; left: 8mm; border-bottom: 4px solid #f26e2c; border-left: 4px solid #f26e2c; }
        .zp-certificate .corner.br { bottom: 8mm; right: 8mm; border-bottom: 4px solid #242a62; border-right: 4px solid #242a62; }

        .zp-certificate .inner-border {
            position: absolute;
            top: 12mm;
            right: 12mm;
            bottom: 12mm;
            left: 12mm;
            border: 1.5px solid #242a62;
            z-index: 1;
        }

        .zp-certificate .accent-line {
            position: absolute;
            left: 50%;
            margin-left: -70px;
            width: 140px;
            height: 3px;
            background-color: #242a62;
            z-index: 2;
        }
        .zp-certificate .accent-line.top { top: 14mm; }
        .zp-certificate .accent-line.bottom { bottom: 14mm; background-color: #f26e2c; }

        .zp-cert-top {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 3;
            margin-bottom: 8px;
        }

        .zp-cert-top .cert-logo-left,
        .zp-cert-top .cert-logo-right {
            width: 22%;
            height: 80px;
        }

        .zp-cert-top .cert-logo-left img,
        .zp-cert-top .cert-logo-right img {
            max-width: 130px;
            max-height: 80px;
        }

        .zp-cert-top .logo-fallback {
            font-size: 11px;
            font-weight: bold;
            color: #242a62;
            text-align: center;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .zp-cert-header {
            text-align: center;
            width: 56%;
            position: relative;
            z-index: 3;
        }

        .zp-cert-header .brand {
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #f26e2c;
            font-weight: bold;
            font-family: DejaVu Sans, Arial, sans-serif;
            margin-bottom: 2px;
        }

        .zp-cert-header h1 {
            margin: 0;
            font-size: 32px;
            letter-spacing: 4px;
            color: #242a62;
            text-transform: uppercase;
            font-weight: bold;
            font-family: DejaVu Serif, Georgia, serif;
            line-height: 1.05;
        }

        .zp-cert-header .subtitle {
            margin: 4px 0 0;
            font-size: 12px;
            color: #495057;
            letter-spacing: 0.8px;
            font-family: DejaVu Sans, Arial, sans-serif;
            text-transform: uppercase;
            font-weight: bold;
        }

        .zp-cert-type-badge {
            display: inline-block;
            margin-top: 6px;
            background-color: {{ $type === 'company' ? '#242a62' : '#f26e2c' }};
            color: #fff;
            font-size: 9px;
            font-family: DejaVu Sans, Arial, sans-serif;
            font-weight: bold;
            padding: 4px 12px;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .zp-cert-body {
            text-align: center;
            position: relative;
            z-index: 3;
            padding: 4px 18px 0;
        }

        .zp-cert-body .awarded {
            font-size: 13px;
            color: #6c757d;
            font-style: italic;
            margin: 6px 0 4px;
        }

        .zp-cert-body .student-name {
            font-size: 28px;
            color: #f26e2c;
            font-weight: bold;
            margin: 4px 0;
            padding: 5px 12px;
            border-top: 2.5px double #242a62;
            border-bottom: 2.5px double #242a62;
            letter-spacing: 0.5px;
            display: inline-block;
            min-width: 50%;
            font-family: DejaVu Serif, Georgia, serif;
            line-height: 1.15;
        }

        .zp-cert-body .line-text {
            font-size: 12px;
            color: #495057;
            margin: 5px 0;
            font-family: DejaVu Sans, Arial, sans-serif;
            line-height: 1.45;
        }

        .zp-cert-body .internship-title {
            font-size: 16px;
            color: #242a62;
            font-weight: bold;
            margin: 4px 0;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .zp-cert-body .org-name {
            font-size: 14px;
            color: #212529;
            font-weight: bold;
            margin: 2px 0 6px;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .zp-cert-body .cert-disclaimer {
            font-size: 10px;
            font-style: italic;
            color: #6c757d;
            margin: 4px 0 0;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .zp-cert-meta {
            width: 92%;
            margin: 10px auto 0;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .zp-cert-meta .item {
            background-color: #f4f5fb;
            border: 1px solid #e3e6f0;
            padding: 6px 6px;
            text-align: center;
            vertical-align: top;
            width: 17%;
        }

        .zp-cert-meta .item-gap {
            width: 2%;
            border: none;
            background: transparent;
            padding: 0;
            font-size: 1px;
        }

        .zp-cert-meta .label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #6c757d;
            font-weight: bold;
            margin-bottom: 1px;
        }

        .zp-cert-meta .value {
            font-size: 10px;
            color: #242a62;
            font-weight: bold;
            line-height: 1.25;
        }

        .zp-cert-footer {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
            position: relative;
            z-index: 3;
            font-family: DejaVu Sans, Arial, sans-serif;
        }

        .zp-cert-footer .sign {
            text-align: center;
            vertical-align: bottom;
            padding: 0 12px 2mm;
        }

        .zp-cert-footer .sign img {
            max-width: 140px;
            max-height: 48px;
            display: block;
            margin: 0 auto 3px;
        }

        .zp-cert-footer .sign-line {
            width: 150px;
            border-top: 1.5px solid #242a62;
            margin: 0 auto 4px;
        }

        .zp-cert-footer .sign-name {
            font-size: 11px;
            font-weight: bold;
            color: #242a62;
            margin-bottom: 2px;
        }

        .zp-cert-footer .sign-role {
            font-size: 9px;
            color: #6c757d;
            font-style: italic;
        }

        .zp-cert-seal {
            text-align: center;
            vertical-align: bottom;
            padding-bottom: 2mm;
            font-size: 8px;
            font-weight: bold;
            color: #242a62;
            line-height: 1.2;
        }

        .zp-cert-seal img {
            max-width: 78px;
            max-height: 78px;
            display: inline-block;
        }

        .zp-cert-seal.no-img {
            border: 2.5px solid #f26e2c;
            width: 60px;
            height: 60px;
            margin: 0 auto;
            font-size: 7px;
            padding-top: 12px;
        }

        /* College: slightly tighter — same as Admin Preview college-cert rules */
        .zp-certificate.college-cert .zp-cert-body .line-text {
            margin: 3px 0;
            line-height: 1.35;
            font-size: 11px;
        }
        .zp-certificate.college-cert .zp-cert-body .awarded { margin: 4px 0 2px; }
        .zp-certificate.college-cert .zp-cert-body .student-name {
            margin: 3px 0;
            padding: 4px 10px;
            font-size: 24px;
        }
        .zp-certificate.college-cert .zp-cert-body .internship-title { margin: 3px 0; font-size: 14px; }
        .zp-certificate.college-cert .zp-cert-body .org-name { margin: 1px 0 3px; font-size: 12px; }
        .zp-certificate.college-cert .zp-cert-meta { margin-top: 6px; }
        .zp-certificate.college-cert .zp-cert-meta .item { padding: 4px 4px; }
        .zp-certificate.college-cert .zp-cert-footer { margin-top: 8px; }
        .zp-certificate.college-cert .zp-cert-footer .sign { padding-bottom: 3mm; }
        .zp-certificate.college-cert .zp-cert-seal { padding-bottom: 3mm; }
        .zp-certificate.college-cert .zp-cert-seal img { max-width: 64px; max-height: 64px; }
        .zp-certificate.college-cert .zp-cert-footer .sign img { max-height: 40px; }
        .zp-certificate.college-cert .zp-cert-header h1 { font-size: 28px; }
    </style>
</head>
<body>
@include('admin.internship.partials.certificate-body', ['forPdf' => true])
</body>
</html>
