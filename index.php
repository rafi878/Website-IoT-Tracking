<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Landing Page Pendakian UB Forest</title>
  
  <!-- CSS Links -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  
  <style>
    /* Base Styles */
    body {
      background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), 
                  url('dist/img/ub-forest.jpg') no-repeat center center fixed;
      background-size: cover;
      color: white;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
      margin: 0;
      padding: 0;
    }
    
    /* Layout */
    .landing-container {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
      padding: 20px;
      box-sizing: border-box;
    }
    
    /* Typography */
    h1 {
      font-size: 2.8rem;
      margin: 20px 0;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    
    p {
      font-size: 1.3rem;
      max-width: 700px;
      margin: 10px auto;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
      line-height: 1.5;
    }
    
    /* Components */
    .btn-custom {
      margin-top: 30px;
      padding: 12px 30px;
      font-size: 1.1rem;
      border-radius: 50px;
      font-weight: bold;
      letter-spacing: 1px;
      transition: all 0.4s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }
    
    .btn-custom:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.4);
    }
    
    .mountain-icon {
      font-size: 3rem;
      margin: 0 10px;
    }
    
    .scrolling-text {
      position: absolute;
      bottom: 20px;
      width: 100%;
      text-align: center;
      font-size: 0.9rem;
      opacity: 0.8;
    }
    
    /* Animations */
    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }
    
    .floating {
      animation: float 6s ease-in-out infinite;
    }
  </style>
</head>

<body>
  <div class="landing-container">
    <div class="floating">
      <!-- Mountain Icon with Animation -->
      <i class="fas fa-mountain mountain-icon animate_animated animate_fadeInDown"></i>
      
      <!-- Main Heading -->
      <h1 class="animate_animated animate_fadeIn">Selamat Datang di Sistem Pendakian UB Forest</h1>
      
      <!-- Subheading -->
      <p class="animate_animated animatefadeIn animate_delay-1s">
        Sistem informasi monitoring dan tracking pendaki hutan yang aman dan terpercaya.
      </p>
      
      <!-- Login & Register Buttons -->
      <div style="margin-top:30px;">
        <a href="login.php" class="btn btn-primary btn-custom animate_animated animatefadeInUp animate_delay-2s" style="margin-right: 10px;">
          <i class="fas fa-sign-in-alt"></i> Login
        </a>
        <a href="register.php" class="btn btn-success btn-custom animate_animated animatefadeInUp animate_delay-3s">
          <i class="fas fa-user-plus"></i> Register
        </a>
      </div>
    </div>
    
    <!-- Footer Note -->
    <div class="scrolling-text animate_animated animatefadeIn animate_delay-4s">
      <p><i class="fas fa-info-circle"></i> Sistem ini membantu meningkatkan keselamatan pendaki di UB Forest</p>
    </div>
  </div>

  <!-- JavaScript Libraries -->
  <script src="plugins/jquery/jquery.min.js"></script>
  <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  
  <script>
    $(document).ready(function() {
      // Parallax effect
      $(window).scroll(function() {
        var scrollPosition = $(this).scrollTop();
        $('.floating').css('transform', 'translateY(' + scrollPosition * 0.3 + 'px)');
      });
    });
  </script>
</body>
</html>