<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ZedMemes - Home</title>
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="assets/Jquery/jquery-3.7.1.min.js"></script>
  <script src="js/main.js" defer></script>
</head>
<body class="bg-gray-100 text-gray-800">
  <!-- Top Nav Bar -->
  <header class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
      <h1 class="text-2xl font-bold text-blue-600">ZedMemes</h1>
      <div>
        <!-- Buttons dynamically swapped -->
        <button id="btn-login" onclick="$('#loginModal').removeClass('hidden')" class="text-sm bg-blue-600 text-white px-4 py-1 rounded">Login</button>
        <button id="btn-register" onclick="$('#registerModal').removeClass('hidden')" class="text-sm ml-2 bg-green-600 text-white px-4 py-1 rounded">Sign Up</button>
        <span id="user-actions" class="hidden">
          <span class="text-sm font-semibold mr-4" id="user-greeting"></span>
          <a href="auth/logout.php" class="text-sm text-red-600 mr-4">Logout</a>
          <button onclick="$('#uploadModal').removeClass('hidden')" class="text-sm bg-purple-600 text-white px-3 py-1 rounded">Upload</button>
        </span>
      </div>
    </div>
  </header>

  <!-- Section Tabs -->
  <div class="bg-gray-200 py-2 sticky top-14 z-40">
    <div class="max-w-7xl mx-auto px-4 flex space-x-4">
      <button class="tab-btn active-tab" data-tab="trending">🔥 Trending</button>
      <button class="tab-btn" data-tab="fresh">🆕 Fresh</button>
    </div>
  </div>

  <!-- Main Container -->
  <main class="max-w-7xl mx-auto px-4 py-6">
    <!-- Trending Memes Section -->
    <section id="section-trending" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      <!-- Loaded by AJAX -->
    </section>

    <!-- Fresh Memes Section -->
    <section id="section-fresh" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 hidden">
      <!-- Loaded by AJAX -->
    </section>
  </main>

  <!-- Login Modal -->
  <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded w-80 shadow">
      <h2 class="text-lg font-bold mb-4">Login</h2>
      <form id="loginForm">
        <input type="email" name="email" placeholder="Email" required class="w-full mb-2 p-2 border rounded">
        <input type="password" name="password" placeholder="Password" required class="w-full mb-4 p-2 border rounded">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 w-full rounded">Login</button>
      </form>
      <button onclick="$('#loginModal').addClass('hidden')" class="mt-2 text-sm text-gray-500">Cancel</button>
    </div>
  </div>

  <!-- Register Modal -->
  <div id="registerModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded w-80 shadow">
      <h2 class="text-lg font-bold mb-4">Sign Up</h2>
      <form id="registerForm">
        <input type="text" name="username" placeholder="Username" required class="w-full mb-2 p-2 border rounded">
        <input type="email" name="email" placeholder="Email" required class="w-full mb-2 p-2 border rounded">
        <input type="password" name="password" placeholder="Password" required class="w-full mb-4 p-2 border rounded">
        <button type="submit" class="bg-green-600 text-white px-4 py-2 w-full rounded">Sign Up</button>
      </form>
      <button onclick="$('#registerModal').addClass('hidden')" class="mt-2 text-sm text-gray-500">Cancel</button>
    </div>
  </div>

  <!-- Upload Modal -->
  <div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded w-80 shadow">
      <h2 class="text-lg font-bold mb-4">Upload Meme</h2>
      <form id="uploadForm" enctype="multipart/form-data">
        <input type="file" name="meme_image" accept="image/*" required class="w-full mb-4">
        <button type="submit" class="bg-purple-600 text-white px-4 py-2 w-full rounded">Upload</button>
      </form>
      <button onclick="$('#uploadModal').addClass('hidden')" class="mt-2 text-sm text-gray-500">Cancel</button>
    </div>
  </div>
</body>
</html>
