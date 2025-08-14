<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Booking System - Home</title>
  <!-- Tailwind CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <!-- Font Awesome for Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- AOS for Animations -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <style>
  body {
  margin: 0;
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('images/pexels-francesco-ungaro-673648.jpg') no-repeat center center fixed;
  background-size: cover;
  font-family: 'Inter', sans-serif;
  overflow: hidden;
}

    .container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(12px);
      padding: 2.5rem;
      border-radius: 1.5rem;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
      text-align: center;
      width: 100%;
      max-width: 450px;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .logo {
      width: 80px;
      height: 80px;
      margin: 0 auto 1.5rem;
      fill: #fff;
      transition: transform 0.3s ease;
    }

    .logo:hover {
      transform: scale(1.1);
    }

    h1 {
      font-size: 2.25rem;
      font-weight: 700;
      color: #ffffff;
      margin-bottom: 2rem;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .btn {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.75rem;
      width: 100%;
      padding: 0.9rem;
      margin: 0.75rem 0;
      background: linear-gradient(45deg, #6366f1, #a855f7);
      color: white;
      text-decoration: none;
      border-radius: 0.75rem;
      font-size: 1.1rem;
      font-weight: 600;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .btn:hover {
      background: linear-gradient(45deg, #4f46e5, #9333ea);
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
    }

    .btn i {
      font-size: 1.3rem;
      transition: transform 0.3s ease;
    }

    .btn:hover i {
      transform: scale(1.2);
    }

    .btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: width 0.4s ease, height 0.4s ease;
    }

    .btn:hover::before {
      width: 300px;
      height: 300px;
    }

    .footer {
      margin-top: 2rem;
      font-size: 0.9rem;
      color: #d1d5db;
    }

    .social-links a {
      color: #d1d5db;
      margin: 0 0.5rem;
      font-size: 1.2rem;
      transition: color 0.3s ease, transform 0.3s ease;
    }

 undivided-social-links a:hover {
      color: #a855f7;
      transform: scale(1.2);
    }

    .loader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #111827;
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      opacity: 1;
      transition: opacity 0.5s ease;
    }

    .loader.hidden {
      opacity: 0;
      pointer-events: none;
    }

    .spinner {
      width: 50px;
      height: 50px;
      border: 5px solid #6366f1;
      border-top: 5px solid transparent;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    @media (max-width: 640px) {
      .container {
        margin: 1.5rem;
        padding: 2rem;
      }

      h1 {
        font-size: 1.75rem;
      }

      .btn {
        font-size: 1rem;
        padding: 0.75rem;
      }

      .logo {
        width: 60px;
        height: 60px;
      }
    }
  </style>
</head>
<body>
  <!-- Loader -->
  <div class="loader">
    <div class="spinner"></div>
  </div>

  <div class="container" data-aos="zoom-in" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-perspective="1000">
    <!-- SVG Logo -->
    <svg class="logo" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
      <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm4-8c0 2.21-1.79 4-4 4s-4-1.79-4-4 1.79-4 4-4 4 1.79 4 4zm-4 2c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2z"/>
    </svg>

    <h1>Welcome to EventSphere</h1>

    <a class="btn" href="admin/login.php" data-aos="fade-up" data-aos-delay="100">
      <i class="fas fa-user-shield"></i> Admin Login
    </a>
    <a class="btn" href="user/signin.php" data-aos="fade-up" data-aos-delay="200">
      <i class="fas fa-user"></i> User Login
    </a>
    <a class="btn" href="user/signup.php" data-aos="fade-up" data-aos-delay="300">
      <i class="fas fa-user-plus"></i> New User? Sign Up
    </a>

    <div class="footer">
      © <script>document.write(new Date().getFullYear());</script> EventSphere
      <div class="social-links mt-2">
        <a href="https://www.actechnology.in/events-gallery/" target="_blank"><i class="fas fa-images"></i></a>
        <a href="https://www.actechnology.in/contact-us/" target="_blank"><i class="fas fa-globe"></i></a>
    <a href="https://www.linkedin.com/school/arjun-college-of-technology/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>
  </div>

  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vanilla-tilt@1.7.0/dist/vanilla-tilt.min.js"></script>
  <script>
    // Initialize AOS
    AOS.init({
      duration: 800,
      once: true,
    });

    // Initialize Vanilla Tilt
    VanillaTilt.init(document.querySelector('.container'), {
      max: 10,
      speed: 400,
      perspective: 1000,
    });

    // Hide loader after page load
    window.addEventListener('load', () => {
      const loader = document.querySelector('.loader');
      setTimeout(() => {
        loader.classList.add('hidden');
      }, 500);
    });
  </script>
</body>
</html>