<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Under Development</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .dev-container {
      text-align: center;
      max-width: 600px;
      padding: 40px;
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .dev-container img {
      width: 180px;
      height: auto;
      margin-bottom: 20px;
    }

    .dev-container h1 {
      color: #2B7BF3;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .dev-container p {
      color: #555;
      font-size: 1.1rem;
    }

    .back-btn {
      margin-top: 25px;
      background-color: #2B7BF3;
      border: none;
      color: #fff;
      padding: 10px 25px;
      border-radius: 10px;
      font-weight: 500;
      transition: 0.3s;
    }

    .back-btn:hover {
      background-color: #1f5ec0;
    }
  </style>
</head>
<body>
  <div class="dev-container">
    <!-- GIF animasi -->
    <img src="{{ asset('/assets/img/underdev.gif') }}" alt="Under Development">

    <h1>We're Still Building!</h1>
    <p>This page is currently under development. Please check back soon for updates!</p>

    <a href="{{ url('/') }}" class="back-btn">Back to Home</a>
  </div>
</body>
</html>
