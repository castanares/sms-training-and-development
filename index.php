<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'teal': { 300: '#6B9BB8', 600: '#4B7794', 700: '#3A5E77' }
          }
        }
      }
    }
  </script>
  <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
  <div class="h-screen flex justify-center items-center p-6 bg-gray-100">
    <div class="relative w-full max-w-md">
      <div class="absolute inset-0 bg-gradient-to-r from-teal-300 to-teal-600 -skew-y-6 sm:skew-y-0 sm:-rotate-6 rounded-3xl shadow-lg"></div>
      <div class="relative bg-white shadow-lg p-8 rounded-3xl sm:p-10">
        <div class="flex flex-col items-center mb-6">
          <img class="rounded-md shadow-lg w-24 h-24 mb-4" src="./images/logo.png" alt="CORE 1 System Logo">
          <h2 class="text-3xl font-bold text-gray-900">CORE 1</h2>
        </div>
        <h1 class="text-2xl font-bold text-center mb-6 text-gray-900">Login</h1>
        
        <!-- Login Form -->
        <form class="space-y-6" id="loginForm">
          <div class="relative">
            <input type="email" id="email" name="email" required
              class="w-full peer border-b-2 border-gray-300 text-gray-900 focus:outline-none focus:border-teal-600 placeholder-transparent h-10"
              placeholder="Email">
            <label for="email"
              class="absolute left-0 -top-3 text-gray-600 text-sm peer-placeholder-shown:top-2 transition-all peer-focus:-top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:text-sm peer-focus:text-teal-600">
              Email</label>
          </div>

          <div class="relative">
            <input type="password" id="password" name="password" required
              class="w-full peer border-b-2 border-gray-300 text-gray-900 focus:outline-none focus:border-teal-600 placeholder-transparent h-10 pr-10"
              placeholder="Password">
            <label for="password"
              class="absolute left-0 -top-3 text-gray-600 text-sm peer-placeholder-shown:top-2 transition-all peer-focus:-top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:text-sm peer-focus:text-teal-600">
              Password</label>
            <i id="togglePassword" class='bx bx-show absolute right-2 top-7 transform -translate-y-1/2 text-gray-400 cursor-pointer'></i>
          </div>

          <button type="submit"
            class="w-full bg-teal-600 text-white rounded-md py-2 text-center hover:bg-teal-700 transition">
            Login</button>
        </form>

        <div class="mt-4 text-center">
          <a href="register.php"
            class="block w-full bg-transparent border border-teal-600 text-teal-600 rounded-md py-2 text-center hover:bg-teal-600 hover:text-white transition">
            Don’t have an account? Register</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div id="toast-container" class="fixed top-5 right-5 z-50 space-y-2"></div>

  <script>
    // Toggle Password
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', () => {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      togglePassword.classList.toggle('bx-show');
      togglePassword.classList.toggle('bx-hide');
    });

    // Toast
    function showToast(message, type = "success") {
      const container = document.getElementById("toast-container");
      const toast = document.createElement("div");
      toast.className = `p-4 rounded-lg shadow-lg text-white ${type === "success" ? "bg-green-500" : "bg-red-500"}`;
      toast.innerText = message;
      container.appendChild(toast);
      setTimeout(() => {
        toast.classList.add("opacity-0", "transition", "duration-500");
        setTimeout(() => toast.remove(), 500);
      }, 3000);
    }

    // Login Logic
    const form = document.getElementById("loginForm");
    form.addEventListener("submit", async (e) => {
      e.preventDefault();

      const body = {
        email: document.getElementById("email").value.trim(),
        password: document.getElementById("password").value
      };

      try {
        const res = await fetch("http://localhost/sms-training-and-development/api/index.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(body)
        });

        const data = await res.json();

        if (res.status === 200) {
          showToast("Login successful! Redirecting...", "success");

          setTimeout(() => {
            if (data.user.role === "Admin") {
              window.location.href = "pages/admin/dashboard.php";
            } else if (data.user.role === "Employee") {
              window.location.href = "pages/employee/dashboard.php";
            } else {
              window.location.href = "index.php"; // fallback
            }
          }, 2000);

        } else {
          showToast(data.message || "Invalid credentials.", "error");
        }
      } catch (err) {
        showToast("Network error. Please try again.", "error");
      }
    });
  </script>
</body>
</html>
