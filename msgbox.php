<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Success</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="success-container">
    <div class="thumb">
      <span>😄</span>
    </div>
    <h1>Registration Successful!</h1>
    <p>Welcome! Your registration has been successfully completed.</p>
    <a href="KONSUL INSTITUT.html" class="redirect-btn">See Page</a>
  </div>


  <style>
    /* Basic reset */
body {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Arial', sans-serif;
  background: linear-gradient(120deg, #4caf50, #8bc34a);
  color: white;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

/* Container styling */
.success-container {
  text-align: center;
  padding: 30px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
  color: #333;
}

/* Thumbs up emoji */
.thumb {
  font-size: 80px;
  animation: bounce 1s infinite;
  margin-bottom: 20px;
  border: none;
}

@keyframes bounce {
  0%, 100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-10px);
  }
}

/* Headline */
h1 {
  font-size: 2em;
  margin-bottom: 10px;
  color: #4caf50;
}

/* Paragraph */
p {
  font-size: 1.2em;
  margin-bottom: 20px;
  color: #555;
}

/* Button styling */
.redirect-btn {
  display: inline-block;
  text-decoration: none;
  background: #4caf50;
  color: white;
  padding: 12px 20px;
  border-radius: 8px;
  font-size: 1em;
  transition: background 0.3s ease;
}

.redirect-btn:hover {
  background: #388e3c;
}

  </style>
</body>
</html>
