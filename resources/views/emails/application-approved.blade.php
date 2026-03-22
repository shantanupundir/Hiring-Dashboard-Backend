<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; padding: 20px;">
    <h2>Congratulations, {{ $application->candidate_name }}! 🎉</h2>
    <p>We are pleased to inform you that your application for <strong>{{ $application->job->title }}</strong> has been <strong style="color: green;">approved</strong>.</p>
    <p>Our team will contact you shortly with the next steps.</p>
    <br>
    <p>Best regards,</p>
    <p><strong>ColoredCow HR Team</strong></p>
</body>
</html>