<?php
session_start();

if(!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true){
    echo "<script>
            alert('Please login to contact support');
            window.location.href='user_login.php';
          </script>";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Support | QuickSlot</title>

    <style>
        body{
            margin:0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,#a5b37c,#d2dcb6);
        }

        .container{
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .card{
            background:white;
            width:350px;
            padding:30px;
            border-radius:15px;
            box-shadow:0 15px 40px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn{
            from{opacity:0; transform:translateY(20px);}
            to{opacity:1; transform:translateY(0);}
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#333;
        }

        .input-group{
            margin-bottom:15px;
        }

        input, textarea{
            width:100%;
            padding:6px;
            border-radius:8px;
            border:1px solid #ccc;
            outline:none;
            transition:0.3s;
        }

        input:focus, textarea:focus{
            border-color:#a5b37c;
            box-shadow:0 0 5px rgba(165,179,124,0.5);
        }

        textarea{
            resize:none;
            height:100px;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#a5b37c;
            color:white;
            font-size:16px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#8c9c63;
        }

        .back{
            text-align:center;
            margin-top:15px;
        }

        .back a{
            text-decoration:none;
            color:#666;
            font-size:14px;
        }

        .back a:hover{
            color:#000;
        }
        /* ========================================= */
/* 📱 SUPPORT PAGE RESPONSIVE CODE */
/* ========================================= */

@media (max-width: 480px) {
    .container {
        height: auto; /* Fixed height hatao taki scroll ho sake */
        padding: 40px 20px;
        align-items: flex-start; /* Keyboard khulne par top se dikhe */
    }

    .card {
        width: 100%; /* Fixed 350px ki jagah poori width */
        max-width: 100%;
        padding: 20px; /* Thoda padding kam karo */
        box-sizing: border-box; /* Padding ko width ke andar rakhega */
    }

    h2 {
        font-size: 22px; /* Heading thodi choti */
    }

    input, textarea {
        padding: 12px; /* Mobile par touch dhang se ho isliye bada padding */
        font-size: 16px; /* Taki mobile zoom na kare input par */
    }

    button {
        padding: 15px;
        font-size: 18px;
    }
}

/* Landscape mode ke liye fix */
@media (max-height: 500px) {
    .container {
        height: auto;
        padding: 20px;
    }
}
    </style>
</head>

<body>

<div class="container">
    <div class="card">
        <h2>Contact Support</h2>

        <form method="POST" action="support_submit.php">
            
            <div class="input-group">
              <input type="text" name="name" placeholder="Your Name"
value="<?php echo $_SESSION['user_name'] ?? ''; ?>" required>
            </div>

            <div class="input-group">
                <input type="email" name="email" placeholder="Your Email"
value="<?php echo $_SESSION['user_email'] ?? ''; ?>" required>
            </div>

            <div class="input-group">
                <input type="text" name="subject" placeholder="Subject" required>
            </div>

            <div class="input-group">
                <textarea name="message" placeholder="Your Message" required></textarea>
            </div>

            <button type="submit">Send Message</button>
        </form>

        <div class="back">
            <a href="index.php">← Back to Home</a>
        </div>
    </div>
</div>

</body>
</html>