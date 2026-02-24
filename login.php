<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - Kopi Nusantara</title>
  <style>
    /* CSS Styling seperti yang Anda berikan sebelumnya */
    body {
      background-color: #fffaf2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-family: sans-serif;
    }

    .login-container {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      width: 350px;
      text-align: center;
    }

    .login-container h2 {
      color: #7a3e02;
      margin-bottom: 25px;
    }

    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 16px;
    }

    .login-container button {
      background-color: #ce6305;
      color: white;
      border: none;
      padding: 12px;
      width: 100%;
      border-radius: 10px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 10px;
      transition: 0.3s;
    }

    .login-container button:hover {
      background-color: #7a3e02;
    }

    .error {
      color: red;
      margin-bottom: 10px;
    }

    /* CSS BARU untuk Petunjuk (Hint) */
    .hint {
        font-size: 14px;
        color: #7a3e02; /* Warna cokelat yang sama dengan judul */
        margin-top: 15px;
        margin-bottom: 15px;
        padding: 5px;
        border: 1px dashed #ce6305;
        border-radius: 5px;
        text-align: center;
    }
  </style>       
</head>
<body>
  <div class="login-container">
    <h2>Login Kopi Nusantara</h2>
    <?php
    // Menampilkan pesan dari proses_login.php
    if (isset($_GET['pesan'])) {
        if ($_GET['pesan'] == "gagal") {
            echo "<p class='error'>Username atau password salah!</p>";
        } elseif ($_GET['pesan'] == "logout") {
            echo "<p style='color:green;'>Anda telah logout.</p>";
        }
    }
    ?>
    <form action="proses_login.php" method="post">
      <input type="text" name="username" placeholder="Username" required />
      <input type="password" name="password" placeholder="Password" required />
      
      <p class="hint">
        🔑 **Coba Login:**<br>
        Username: **user1**<br>
        Password: **user123**
      </p>
      
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>