<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
</head>

<body style="font-family: Arial, sans-serif; padding: 20px;">
  <h2>Dear {{ $application->candidate_name }},</h2>
  <p>Thank you for applying for <strong>{{ $application->job->title }}</strong> at ColoredCow.</p>
  <p>After careful consideration, we regret to inform you that we will not be moving forward with your application at
    this time.</p>
  <p>We wish you all the best in your future endeavors.</p>
  <br>
  <p>Best regards,</p>
  <p><strong>ColoredCow HR Team</strong></p>
</body>

</html>