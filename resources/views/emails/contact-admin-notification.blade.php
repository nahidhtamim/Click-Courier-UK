@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">New Contact Form Submission</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">A new contact form submission has been received. Please find the details below.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 8px 0; color: #475569; font-size: 14px; font-weight: 600; vertical-align: top; width: 120px;">Name</td>
                <td style="padding: 8px 0; color: #0f172a; font-size: 14px;">{{ $submission->first_name }} {{ $submission->last_name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #475569; font-size: 14px; font-weight: 600; vertical-align: top; border-top: 1px solid #e2e8f0;">Email</td>
                <td style="padding: 8px 0; color: #0f172a; font-size: 14px; border-top: 1px solid #e2e8f0;">
                    <a href="mailto:{{ $submission->email }}" style="color: #10b981; text-decoration: underline;">{{ $submission->email }}</a>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #475569; font-size: 14px; font-weight: 600; vertical-align: top; border-top: 1px solid #e2e8f0;">Phone</td>
                <td style="padding: 8px 0; color: #0f172a; font-size: 14px; border-top: 1px solid #e2e8f0;">{{ $submission->phone ?? 'Not provided' }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #475569; font-size: 14px; font-weight: 600; vertical-align: top; border-top: 1px solid #e2e8f0;">Submitted</td>
                <td style="padding: 8px 0; color: #0f172a; font-size: 14px; border-top: 1px solid #e2e8f0;">{{ $submission->created_at->format('d M Y, H:i') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #475569; font-size: 14px; font-weight: 600; vertical-align: top; border-top: 1px solid #e2e8f0;">Message</td>
                <td style="padding: 8px 0; color: #0f172a; font-size: 14px; border-top: 1px solid #e2e8f0;">{{ $submission->message }}</td>
            </tr>
        </table>
    </div>

    <a href="{{ url('/admin/contact-submissions') }}" style="display: inline-block; padding: 10px 24px; background-color: #10b981; color: #ffffff; font-size: 14px; font-weight: 600; text-decoration: none; border-radius: 4px;">View in Admin Panel</a>
@endsection
