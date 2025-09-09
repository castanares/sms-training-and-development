<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Page</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'teal': {
              300: '#6B9BB8',
              600: '#4B7794',
              700: '#3A5E77'
            }
          }
        }
      }
    }
  </script>
  <!-- Flowbite CSS -->
  <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
  <!-- Boxicons -->
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="bg-gray-100">
  <div class="h-screen flex justify-center items-center p-6">
    <div class="relative w-full max-w-md h-full flex items-center">
      <!-- Gradient background with skew -->
      <div class="absolute inset-0 bg-gradient-to-r from-teal-300 to-teal-600 -skew-y-6 sm:skew-y-0 sm:-rotate-6 rounded-3xl shadow-lg"></div>
      <div class="relative bg-white shadow-lg p-8 rounded-3xl sm:p-10 w-full">
        <!-- Logo and System Name -->
        <div class="flex flex-col items-center mb-6">
          <img class="rounded-md shadow-lg w-24 h-24 mb-4" src="./images/logo.png" alt="CORE 1 System Logo">
          <h2 class="text-3xl font-bold text-gray-900">CORE 1</h2>
        </div>
        <h1 class="text-2xl font-bold text-center mb-6 text-gray-900">Register</h1>

        <!-- Register Form -->
        <form class="space-y-6" id="registerForm">
          <!-- First Name -->
          <div class="relative">
            <input type="text" id="first_name" name="first_name" required 
              class="w-full peer border-b-2 border-gray-300 text-gray-900 focus:outline-none focus:border-teal-600 placeholder-transparent h-10"
              placeholder="First Name">
            <label for="first_name"
              class="absolute left-0 -top-3 text-gray-600 text-sm peer-placeholder-shown:top-2 transition-all peer-focus:-top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:text-sm peer-focus:text-teal-600">
              First Name</label>
          </div>

          <!-- Last Name -->
          <div class="relative">
            <input type="text" id="last_name" name="last_name" required 
              class="w-full peer border-b-2 border-gray-300 text-gray-900 focus:outline-none focus:border-teal-600 placeholder-transparent h-10"
              placeholder="Last Name">
            <label for="last_name"
              class="absolute left-0 -top-3 text-gray-600 text-sm peer-placeholder-shown:top-2 transition-all peer-focus:-top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:text-sm peer-focus:text-teal-600">
              Last Name</label>
          </div>

          <!-- Email -->
          <div class="relative">
            <input type="email" id="email" name="email" required 
              class="w-full peer border-b-2 border-gray-300 text-gray-900 focus:outline-none focus:border-teal-600 placeholder-transparent h-10"
              placeholder="Email">
            <label for="email"
              class="absolute left-0 -top-3 text-gray-600 text-sm peer-placeholder-shown:top-2 transition-all peer-focus:-top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:text-sm peer-focus:text-teal-600">
              Email</label>
          </div>

          <!-- Password -->
          <div class="relative">
            <input type="password" id="password" name="password" required 
              class="w-full peer border-b-2 border-gray-300 text-gray-900 focus:outline-none focus:border-teal-600 placeholder-transparent h-10 pr-10"
              placeholder="Password">
            <label for="password"
              class="absolute left-0 -top-3 text-gray-600 text-sm peer-placeholder-shown:top-2 transition-all peer-focus:-top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:text-sm peer-focus:text-teal-600">
              Password</label>
            <i id="togglePassword"
              class='bx bx-show absolute right-1 top-6 transform -translate-y-1/2 text-gray-400 cursor-pointer'></i>
          </div>

          <!-- Confirm Password -->
          <div class="relative">
            <input type="password" id="confirm_password" name="confirm_password" required 
              class="w-full peer border-b-2 border-gray-300 text-gray-900 focus:outline-none focus:border-teal-600 placeholder-transparent h-10 pr-10"
              placeholder="Confirm Password">
            <label for="confirm_password"
              class="absolute left-0 -top-3 text-gray-600 text-sm peer-placeholder-shown:top-2 transition-all peer-focus:-top-3 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-400 peer-focus:text-sm peer-focus:text-teal-600">
              Confirm Password</label>
            <i id="toggleConfirmPassword"
              class='bx bx-show absolute right-1 top-6 transform -translate-y-1/2 text-gray-400 cursor-pointer'></i>
          </div>
          <small id="pwError" class="text-red-600 hidden">Passwords do not match.</small>

          <!-- Register Button -->
          <button type="submit"
            class="w-full bg-teal-600 text-white rounded-md py-2 text-center hover:bg-teal-700 transition">
            Register
          </button>
        </form>

        <!-- Back to Login -->
        <div class="mt-4 text-center">
          <a href="index.php"
            class="block w-full bg-transparent border border-teal-600 text-teal-600 rounded-md py-2 text-center hover:bg-teal-600 hover:text-white transition">
            Already have an account? Login</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Centered Toast Container -->
  <div id="toast-container" class="fixed top-5 inset-x-0 flex justify-center z-50"></div>

  <!-- Password toggle scripts -->
  <script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', () => {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      togglePassword.classList.toggle('bx-show');
      togglePassword.classList.toggle('bx-hide');
    });

    const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
    const confirmPassword = document.querySelector('#confirm_password');
    toggleConfirmPassword.addEventListener('click', () => {
      const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
      confirmPassword.setAttribute('type', type);
      toggleConfirmPassword.classList.toggle('bx-show');
      toggleConfirmPassword.classList.toggle('bx-hide');
    });
  </script>

  <!-- Form handling with Toasts -->
  <script>
    const form = document.getElementById("registerForm");
    const pw = document.getElementById("password");
    const cpw = document.getElementById("confirm_password");
    const pwError = document.getElementById("pwError");

    function showToast(message, type = "success") {
      const container = document.getElementById("toast-container");
      const toast = document.createElement("div");

      toast.className = `flex items-center px-4 py-3 rounded-lg shadow-lg text-white text-sm font-medium transition transform opacity-0 -translate-y-4 
                         ${type === "success" ? "bg-green-500" : "bg-red-500"}`;
      toast.innerHTML = `<i class='bx ${type === "success" ? "bx-check-circle" : "bx-error-circle"} mr-2 text-lg'></i> ${message}`;

      container.appendChild(toast);

      // Animate in
      setTimeout(() => {
        toast.classList.remove("opacity-0", "-translate-y-4");
        toast.classList.add("opacity-100", "translate-y-0");
      }, 50);

      // Animate out
      setTimeout(() => {
        toast.classList.remove("opacity-100", "translate-y-0");
        toast.classList.add("opacity-0", "-translate-y-4");
        setTimeout(() => toast.remove(), 500);
      }, 3000);
    }

form.addEventListener("submit", async (e) => {
  e.preventDefault();

  // Password match check
  if (pw.value !== cpw.value) {
    pwError.classList.remove("hidden");
    showToast("Passwords do not match!", "error");
    return;
  } else {
    pwError.classList.add("hidden");
  }

  const body = {
    first_name: document.getElementById("first_name").value.trim(),
    last_name: document.getElementById("last_name").value.trim(),
    email: document.getElementById("email").value.trim(),
    password: pw.value,
    confirm_password: cpw.value   // ✅ added
  };

  try {
    const res = await fetch("http://localhost/sms-training-and-development/api/register.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(body)
    });

    const data = await res.json();

    if (res.status === 201) {
      showToast("Registration successful! Redirecting...", "success");
      setTimeout(() => window.location.href = "index.php", 2000);
    } else {
      showToast(data.message || "Something went wrong.", "error");
    }
  } catch (err) {
    showToast("Network error. Please try again.", "error");
  }
});

  </script>
</body>
</html>
