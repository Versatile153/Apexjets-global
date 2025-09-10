<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  
  
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"> <!-- Font Awesome for icons -->
  <style>
    body {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      background-color: #fff;
    }
    .register-box {
      display: flex;
      max-width: 900px;
      width: 100%;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background: white;
      overflow: hidden;
    }
    .left-section {
      background-image: url('https://img.freepik.com/free-photo/portrait-joyful-smiling-man-white-shirt_171337-17501.jpg');
      background-size: cover;
      background-position: center;
      flex: 1;
    }
    .right-section {
      flex: 1;
      padding: 40px;
    }
    .right-section h2 {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 15px;
    }
    .social-buttons a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
      text-decoration: none;
      color: #000;
      margin-bottom: 10px;
    }
    .social-buttons img {
      width: 20px;
      margin-right: 10px;
    }
    .divider {
      text-align: center;
      margin: 20px 0;
    }
    .form-control {
      margin-bottom: 15px;
    }
    .register-btn {
      width: 100%;
      padding: 10px;
      background-color: #F26A00;
      color: black;
      border: none;
      border-radius: 5px;
    }
    .login-link {
      text-align: center;
      margin-top: 10px;
    }
    @media (max-width: 768px) {
      .left-section {
        display: none;
      }
    }
  </style>
</head>
<body>
    
    
  <div class="register-box my-5 py-5">
    <div class="left-section d-none d-md-block"></div>
    <div class="right-section">
        <div class="container d-flex justify-content-center mt-5  align-items-center" style="height: 30vh;">
      <div class="text-center">
  <h2>Create A Free Account</h2>
  <p>Digital Online Products is an E-commerce platform that connects buyers and sellers, offering items like cassava, stock fish, plantain, rice, beans, honey, cashew nuts, palm oil, and more.</p>
</div>
</div>
      <div class="social-buttons">
        <a href="#">
          <img src="https://img.icons8.com/color/48/000000/google-logo.png" alt="Google">
          Sign up with Google
        </a>
        <a href="#">
          <img src="https://img.icons8.com/color/48/000000/facebook-new.png" alt="Facebook">
          Sign up with Facebook
        </a>
      </div>
      <div class="divider">or</div>
      <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" class="form-control" name="name" placeholder="Name" required>
        <input type="email" class="form-control" name="email" placeholder="Email/Phone number" required>
        <input type="password" class="form-control" name="password" placeholder="Password" required>
        <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm Password" required>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" required>
          <label class="form-check-label">I agree with terms and privacy conditions</label>
        </div>
        <button type="submit" class="register-btn">Register</button>
      </form>
      <div class="login-link">Already have an account? <a href="/login">Login</a></div>
    </div>
  </div>
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  <style>
   

    /* FAB Button Styling */
    .fab-container {
      position: fixed;
      bottom: 30px;
      right: 30px;
      z-index: 1000;
    }

    .fab-btn {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background-color: #ff6f61;
      color: white;
      font-size: 30px;
      border: none;
      display: flex;
      justify-content: center;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .fab-btn:hover {
      transform: scale(1.1);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
    }

    /* Action Buttons */
    .fab-action {
      position: absolute;
      bottom: 80px;
      right: 0;
      display: none;
      flex-direction: column;
      gap: 10px;
    }

    .fab-action .fab-action-btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background-color: blue;
      color:white; /* Set the color of the icons to dark blue */
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 20px;
      transition: transform 0.3s ease;
      text-decoration: none; /* Remove underline */
    }

    .fab-action .fab-action-btn:hover {
      transform: scale(1.1);
    }

    /* Show FAB Actions when FAB button is clicked */
    .fab-action.show {
      display: flex;
    }

    /* Ensuring icons stay centered */
    .fab-action .fab-action-btn i {
      font-size: 24px; /* Adjust size of the icons */
    }

  </style>


  <!-- FAB Button Container -->
  <div class="fab-container">
    <!-- Main FAB button -->
    <button class="fab-btn" id="fab-btn">
      <i class="fas fa-plus"></i>
    </button>

    <!-- Action buttons that appear when FAB is clicked -->
    <div class="fab-action" id="fab-actions">
      <a href="/" class="fab-action-btn">
        <i class="fas fa-home"></i>
      </a>
      <a href="/about/digital" class="fab-action-btn">
        <i class="fas fa-info-circle"></i>
      </a>
      <!-- Conditional FAB action for register/login -->
      <a href="/register" id="register-link" class="fab-action-btn" style="display: none;">
        <i class="fas fa-user-plus"></i>
      </a>
      

    </div>
  </div>

  <!-- Link to Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const fabBtn = document.getElementById('fab-btn');
    const fabActions = document.getElementById('fab-actions');
    const registerLink = document.getElementById('register-link');
    const loginLink = document.getElementById('login-link');

    // Toggle the action buttons visibility
    fabBtn.addEventListener('click', () => {
      fabActions.classList.toggle('show');
    });

    // Conditionally show login/register links
    const currentPage = window.location.pathname;

    if (currentPage === '/login') {
      registerLink.style.display = 'block';  // Show register link
      loginLink.style.display = 'none';     // Hide login link
    } else if (currentPage === '/register') {
      registerLink.style.display = 'none';  // Hide register link
      loginLink.style.display = 'block';    // Show login link
    } else {
      registerLink.style.display = 'none';  // Hide register link
      loginLink.style.display = 'none';     // Hide login link
    }
  </script>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
