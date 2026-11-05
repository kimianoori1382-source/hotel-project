<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
</head>

<body style="font-family: Arial, sans-serif;">

  <div style="text-align: center; margin-bottom: 30px;">
    <img src="{{ $message->embed(public_path('images/logo.png')) }}" alt="Espinas Palace Hotel"
      style="height: 80px; width: auto; border-radius: 50px">
  </div>

  <h2>{{ $details['greeting'] }}</h2>
  <p>{{ $details['body'] }}</p>

  <p>
    <a href="{{ $details['action_url'] }}"
      style="background-color: #198754; color: white; padding: 10px 20px; text-decoration: none;">
      {{ $details['action_text'] }}
    </a>
  </p>

  <p>{{ $details['endline'] }}</p>

</body>

</html>