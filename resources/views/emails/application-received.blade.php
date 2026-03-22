<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
</head>

<body style="font-family: Arial, sans-serif; padding: 20px;">
  <h2>Thank you for applying, {{ $application->candidate_name }}!</h2>
  <p>We have received your application for the position of <strong>{{ $application->job->title }}</strong>.</p>
  <p>Our HR team will review your application and get back to you soon.</p>
  <br>
  <p>Best regards,</p>
  <p><strong>ColoredCow HR Team</strong></p>
</body>

</html>