<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title> {{ trans('aurora.templates.certificate.title') }} </title>
    <style>

    /**
     * The DomPDF Configuration
     * 
     * No Flexbox or Grid Support;
     * Use tables, floats, and absolute positioning;
     * Fonts must be embedded or use system fonts.
     *
     */

    @page {
        margin: 0;
        size: A4 landscape;
    }

    /* Use System Fonts as Fallback */

    body {
        background-color: #F5F5F5;
        color: #333;
        font-family: 'DejaVu Sans', Arial, sans-serif;
        font-size: 1rem;
        text-align: center;
        width: 100%;
        height: 100vh;
        margin: 0;
        padding: 0;
    }

    /* Main Container */

    .certificate-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
    }

    /* Border Table */

    .certificate-container {
        background-color: #FFFFFF;
        position: absolute;
        top: 1.25%;
        left: 1.5%;
        width: 95%;
        height: 95%;
        border: 10px solid #2E3146;
        border-radius: 8px;
        box-sizing: border-box;
    }

    /* Content Area */

    .certificate-content {
        margin-top: 120px;
        padding: 0 50px;
    }

    /* Typography */

    .certificate-title {
        font-size: 48px;
        font-weight: bold;
        color: #2E3146;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 8px;
    }

    .certificate-subtitle {
        font-size: 20px;
        color: #404040;
        margin-bottom: 40px;
    }

    .student-name {
        font-size: 36px;
        font-weight: bold;
        color: #757DA7;
        margin: 30px 0;
        padding-bottom: 10px;
        border-bottom: 2px solid #DDD;
        display: inline-block;
        min-width: 300px;
    }

    .course-details {
        font-size: 20px;
        line-height: 1.8;
        margin: 30px 50px;
        color: #333;
    }

    .course-details strong {
        font-weight: bold;
        color: #2E3146;
    }

    /* Footer Table */

    .certificate-footer {
        position: absolute;
        bottom: 80px;
        width: 100%;
        left: 0;
    }

    .footer-table {
        width: 80%;
        margin: 0 auto;
        border-collapse: collapse;
    }

    .footer-table td {
        font-size: 16px;
        border-top: 1px solid #BBB;
        padding-top: 10px;
        width: 50%;
        text-align: center;
        color: #555;
    }

    .instructor-signature {
        color: #757DA7;
        font-size: 0.875rem;
    }

    /* Verification Code */

    .certificate-code {
        position: absolute;
        bottom: 20px;
        left: 50%;
        margin-left: -150px; /* Half of Estimated Width */
        font-size: 12px;
        color: #808080;
        text-align: center;
    }

    /* Security Watermark */

    .watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        margin-left: -200px;
        margin-top: -50px;
        font-size: 100px;
        color: rgba(46, 49, 70, 0.03);
        transform: rotate(-45deg);
        font-weight: bold;
        z-index: 0;
    }
    </style>
</head>
<body>

    <div class="certificate-wrapper">
        <div class="certificate-container">

            <div class="watermark" 
                 aria-hidden="true">
                {{ $data['platform_name'] }}
            </div>

            <div class="certificate-content">
                <div class="certificate-title">
                    {{ trans('aurora.templates.certificate.title') }}
                </div>

                <div class="certificate-subtitle">
                    {{ trans('aurora.templates.certificate.subtitle') }}
                </div>

                <div class="student-name">
                    {{ $data['user']->name }}
                </div>

                <div class="course-details">
                    {{ trans('aurora.templates.certificate.completion-text') }}
                    <br>
                    <strong>
                        {{ $data['course']->title }}
                    </strong>
                </div>
            </div>

            <div class="certificate-footer">
                <table class="footer-table">
                    <tr>
                        <td>
                            <div>
                                {{ trans('aurora.templates.certificate.signature') }}
                            </div>
                            <div class="instructor-signature">
                                <strong>
                                    {{ $data['platform_name'] }}
                                </strong>
                            </div>
                        </td>
                        <td>
                            {{ trans('aurora.templates.certificate.issued-on') }}:
                            {{ formatDate($data['date']) }}
                        </td>
                    </tr>
                </table>
            </div>

            <div class="certificate-code">
                {{ trans('aurora.templates.certificate.verification-code') }}:
                <strong>
                    {{ $data['certificate_code'] }}
                </strong>
            </div>

        </div>
    </div>

</body>
</html>