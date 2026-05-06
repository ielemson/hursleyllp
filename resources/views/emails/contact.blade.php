<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>New Contact Enquiry</title>
</head>

<body style="margin:0;padding:0;background:#eef2f7;font-family:Arial,Helvetica,sans-serif;color:#2c3e50;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 15px;background:#eef2f7;">
        <tr>
            <td align="center">

                <!-- Container -->
                <table width="650" cellpadding="0" cellspacing="0"
                    style="background:#ffffff;border-radius:10px;overflow:hidden;box-shadow:0 6px 20px rgba(0,0,0,0.08);">

                    <!-- Header -->
                    <tr>
                        <td style="background:#0b1f36;padding:35px 40px;text-align:center;">

                            <h1 style="margin:0;color:#ffffff;font-size:28px;font-weight:700;letter-spacing:1px;">
                                GNG FINANCE
                            </h1>

                            <p style="margin:10px 0 0;color:#b8c7d9;font-size:14px;line-height:1.6;">
                                Renewable Energy • Infrastructure • Structured Finance Advisory
                            </p>

                        </td>
                    </tr>

                    <!-- Intro -->
                    <tr>
                        <td style="padding:40px 40px 20px;">

                            <h2 style="margin:0 0 10px;color:#0b1f36;font-size:22px;font-weight:700;">
                                New Website Enquiry
                            </h2>

                            <p style="margin:0;color:#6c757d;font-size:15px;line-height:1.7;">
                                A new enquiry has been submitted through the GNG Finance website.
                                The details of the prospective client are outlined below for review and follow-up.
                            </p>

                        </td>
                    </tr>

                    <!-- Contact Information -->
                    <tr>
                        <td style="padding:10px 40px 0;">

                            <table width="100%" cellpadding="0" cellspacing="0"
                                style="border-collapse:collapse;border:1px solid #e9ecef;">

                                <tr>
                                    <td colspan="2"
                                        style="background:#f8fafc;padding:15px 20px;font-size:16px;font-weight:700;color:#0b1f36;border-bottom:1px solid #e9ecef;">
                                        Contact Information
                                    </td>
                                </tr>

                                <tr>
                                    <td width="180"
                                        style="padding:14px 20px;background:#f9fbfd;font-weight:600;border-bottom:1px solid #eef2f7;">
                                        Full Name
                                    </td>
                                    <td style="padding:14px 20px;border-bottom:1px solid #eef2f7;">
                                        {{ $data['name'] }}
                                    </td>
                                </tr>

                                <tr>
                                    <td
                                        style="padding:14px 20px;background:#f9fbfd;font-weight:600;border-bottom:1px solid #eef2f7;">
                                        Email Address
                                    </td>
                                    <td style="padding:14px 20px;border-bottom:1px solid #eef2f7;">
                                        {{ $data['email'] }}
                                    </td>
                                </tr>

                                <tr>
                                    <td
                                        style="padding:14px 20px;background:#f9fbfd;font-weight:600;border-bottom:1px solid #eef2f7;">
                                        Phone Number
                                    </td>
                                    <td style="padding:14px 20px;border-bottom:1px solid #eef2f7;">
                                        {{ $data['phone'] }}
                                    </td>
                                </tr>

                                @if (!empty($data['company']))
                                <tr>
                                    <td
                                        style="padding:14px 20px;background:#f9fbfd;font-weight:600;border-bottom:1px solid #eef2f7;">
                                        Company
                                    </td>
                                    <td style="padding:14px 20px;border-bottom:1px solid #eef2f7;">
                                        {{ $data['company'] }}
                                    </td>
                                </tr>
                                @endif

                                <tr>
                                    <td
                                        style="padding:14px 20px;background:#f9fbfd;font-weight:600;border-bottom:1px solid #eef2f7;">
                                        Subject
                                    </td>
                                    <td style="padding:14px 20px;border-bottom:1px solid #eef2f7;">
                                        {{ $data['subject'] }}
                                    </td>
                                </tr>

                                @if (!empty($data['location']))
                                <tr>
                                    <td
                                        style="padding:14px 20px;background:#f9fbfd;font-weight:600;">
                                        Location
                                    </td>
                                    <td style="padding:14px 20px;">
                                        {{ $data['location'] }}
                                    </td>
                                </tr>
                                @endif

                            </table>

                        </td>
                    </tr>

                    <!-- Message -->
                    <tr>
                        <td style="padding:30px 40px 40px;">

                            <h3 style="margin:0 0 15px;color:#0b1f36;font-size:18px;">
                                Project Summary / Enquiry Details
                            </h3>

                            <div
                                style="background:#f8fafc;border-left:4px solid #0b1f36;padding:20px;border-radius:6px;color:#495057;font-size:15px;line-height:1.8;">

                                {!! nl2br(e($data['message_body'])) !!}

                            </div>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f7f9fc;padding:30px 40px;text-align:center;">

                            <p style="margin:0;color:#0b1f36;font-size:15px;font-weight:700;">
                                Green Energy Finance (UK) Ltd
                            </p>

                            <p style="margin:10px 0 0;color:#6c757d;font-size:13px;line-height:1.7;">
                                Renewable Energy & Structured Finance Advisory
                            </p>

                            <p style="margin:10px 0 0;color:#6c757d;font-size:12px;line-height:1.8;">
                                Registered in Northern Ireland • Company No. NI620514<br>
                                Unit 1 Abbey Building, Mallusk Enterprise Park,<br>
                                BT36 4GN, United Kingdom
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>