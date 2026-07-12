<?php
session_start(); // Ye line sabse upar honi chahiye
include 'dp.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>QuickSlot</title>
  <link rel="icon" type="image/x-icon" href="s/69408-removebg-preview.png">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styl1.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<!-- NAVBAR -->
<header class="navbar">
  <div class="nav-inner">
    <a href="index.php">
    <div class="photozone">
  <img src="69408-removebg-preview.png" alt="photozone">
  </div></a>
<div class="nav-center">
    <ul class="nav-left">
      <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
    </ul>
   
    <ul class="nav-right">
      <li><a href="#works">Our Works</a></li>
      <li><a href="#footer">Contact</a></li>
    </ul>
    </div>
<!-- <div class="nav-actions">
    <a href="appointment.html" class="nav-cta">Book Now 📸</a> -->
    
    <a href="tel:+919054564525" class="nav-phone">
        <i class="fa fa-phone"></i> +91 9054564525
    </a>
</div>

  <!-- Login Button -->
  <div class="top-right">
    <?php if(isset($_SESSION['user_name'])): ?>
        <a href="user_logout.php" class="login-btn">Logout</a>
    <?php else: ?>
        <a href="user_login.php" class="login-btn">Login</a>
    <?php endif; ?>
</div>

</div>
  </div>
</header>

<section class="hero">
  <div class="hero-inner">
    <!-- LEFT CONTENT -->
    <div class="hero-text">
     <h4>WELCOME TO QuickSlot</h4>

<?php if(isset($_SESSION['user_name'])): ?>
    <span style="font-size: 24px; color: #525f29; font-weight: 500; display: block; margin-top: 10px;">
        Hi, <?php echo $_SESSION['user_name']; ?>! 
    </span>
<?php endif; ?>

      <h1>
        Wedding And Portrait<br>
        Studio Based in Surat<br>
      </h1>

      <p>
        QuickSlot makes booking professional <br> photography simple and hassle-free. <br>Schedule your appointment and let us <br> take care of the rest.
      </p>

      <div class="hero-buttons">
      <?php if(isset($_SESSION['user_name'])): ?>
    <a href="appointment.php" class="btn">Book Now!</a>
<?php else: ?>
    <a href="user_login.php" class="btn">Book Now!</a>
<?php endif; ?>

        <div class="play" id="playBtn">
          <div class="play-icon">▶
            <span class="pulse"></span>
            <span class="pulse pulse2"></span>
          </div>
          <span>Play Video</span>
        </div>
        <div class="video-modal" id="videoModal">
          <span class="close">X</span>
          <video controls>
            <source src="video.mp4.mp4" type="video/mp4">
          </video>
        </div>
      </div>
    </div>

    <!-- RIGHT IMAGES -->
    <div class="hero-images">
      <div class="img img-main">
        <img src="77c71c9de9bf1b0452b503fbe72a01a3.jpg.jpeg" alt="">
      </div>

      <div class="img img-top">
        <img src="Untitleddesign32-893ed020-1500.png" alt="">
      </div>

      <div class="img img-right">
        <img src="1742032989_472012405_988177673334568_1276696129724664866_n.jpg.jpeg" alt="">
      </div>

      <div class="img img-bottom">
        <img src="WhatsApp Image 2026-02-19 at 12.52.02 PM.jpeg" alt="">
      </div>
    </div>

  </div>
</section>

<section class="about" id="about">
  <div class="about-inner">

    <!-- LEFT IMAGES -->
    <div class="about-images">
      <div class="shape"></div>
      <div class="about-img img-left">
        <img src="Best-wedding-photographers-India-Top-5-destination-wedding-photographers-Indian-weddings-2.jpg.jpeg" alt="">
      </div>

      <div class="about-img img-right">
        <img src="confident-cheerful-young-businesswoman_1262-20881.avif" alt="">
      </div>
    </div>

    <!-- RIGHT CONTENT -->
    <div class="about-content">
      <span class="about-tag">ABOUT US</span>

      <h1>
        We Are Creative And<br>
        Professional Photographer
      </h1>

      <p>
        We are a professional appointment 
        booking platform connecting clients with
        trusted creative experts.
      </p>

      <p>
       Our goal is to 
      make booking photographers, videographers, 
      and editors simple, fast, and reliable.
      With Years of experience and a strong focus
      on quality, we ensure a smooth and stress-
      free experience from start to finish.
      </p>

      <div class="about-list">
        <ul>
          <li>✔ Quality Professionals</li>
          <li>✔ Online Booking</li>
        </ul>
        <ul>
          <li>✔ Custom Services</li>
          <li>✔ On-Time Delivery</li>
        </ul>
      </div>
    </div>

  </div>
</section>

<section class="services" id="services">
  <span class="services-tag">OUR SERVICES</span>

  <h2>
    We Provide Best<br>
    Professional Services
  </h2>

  <div class="services-grid">

    <div class="service-card">
 
      <div class="service-img">
        <img src="Temple-Serenity-rayd5dxawx9qsp19419ig4bmn08v5uy5qtmzzi0su8.jpg.jpeg" alt="">
        
      </div>
      <h3>Weddings</h3>
      
    </div>

    <div class="service-card active">
  <a href="User_Registeration.php">
      <div class="service-img">
        <img src="WhatsApp Image 2026-02-19 at 3.55.51 PM.jpeg" alt="">
        
      </div>
      <h3>Portraits</h3>
      </a>
    </div>

    <div class="service-card">
  <a href="User_Registeration.php">
      <div class="service-img">
        <img src="WhatsApp Image 2026-02-19 at 3.57.09 PM.jpeg" alt="">
      </div>
      <h3>Fashion</h3>
      </a>
    </div>

    <div class="service-card active">
  <a href="User_Registeration.php">
      <div class="service-img">
        <img src="WhatsApp Image 2026-02-19 at 4.30.36 PM.jpeg" alt="">
      </div>
      <h3>Editorial</h3>
      </a>
    </div>

  </div>
</section>
<section class="works" id="works">
  <span class="works-tag">OUR WORKS</span>

  <h2>
    Discover Our Unique And<br>
    Creative Photoshoot
  </h2>

  <div class="works-grid">

    <div class="work-item">
      <img src="WhatsApp Image 2026-02-19 at 5.07.20 PM.jpeg">
      <span class="work-label">Memory</span>
    </div>

    <div class="work-item tall">
      <img src="WhatsApp Image 2026-02-19 at 4.46.16 PM.jpeg">
      <span class="work-label">Portrait</span>
    </div>

    <div class="work-item">
      <img src="unnamed-2.jpg.jpeg">
      <span class="work-label">Wedding</span>
    </div>

    <div class="work-item tall">
      <img src="WhatsApp Image 2026-02-19 at 4.49.38 PM.jpeg">
      <span class="work-label">Fashion</span>
    </div>

    <div class="work-item tall">
      <img src="dbc0e9ec5b5268777a153d27a24f14e9.jpg.jpeg">
      <span class="work-label">Wedding</span>
    </div>

    <div class="work-item tall">
      <img src="ZX2uSh7J8GVTgZa6H4xdRTzm8s.png">
      <span class="work-label">Memory</span>
    </div>

    <div class="work-item">
      <img src="WhatsApp Image 2026-02-19 at 5.17.59 PM.jpeg">
      <span class="work-label">Travel</span>
    </div>

    <div class="work-item">
      <img src="WhatsApp Image 2026-02-19 at 4.47.17 PM.jpeg">
      <span class="work-label">Portrait</span>
    </div>

  </div>

</section>

</div>
<section class="team">
  <div class="team-title">
    <span>OUR TEAM</span>
    <h2>Creative Photographer And<br>Videographer</h2>
  </div>

  <div class="team-wrapper">

    <!-- 1 -->
    <div class="team-item left">
      <div class="team-img">
        <img src="WhatsApp Image 2026-03-14 at 12.29.53 PM.jpeg">
      </div>
      <div class="team-info">
        <h3>Ankita Chitlangi</h3>
        <p class="role">Photographer</p>
        <p class="desc">
         Captures high-quality images with
         attention to detail and creativity.
         Focuses on lighting, composition, And
         perfect moments.
        </p>
        <div class="social">
 <a class="fa fa-phone" href="tel:+919382053868"></a>
<a href="https://www.instagram.com/_ankita_chitlangi?igsh=MXR2b3R6MWZhaDh3dw==" class="fa fa-instagram"></a>

        </div>
      </div>
    </div>

    <!-- 2 -->
    <div class="team-item right">
      <div class="team-info">
        <h3>Disha Yadav</h3>
        <p class="role">Videographer</p>
        <p class="desc">
         Creates engaging videos with smooth
         visuals and storytelling. Handles shooting,
         framing, and motion with precision.
        </p>
        <div class="social">
           <a class="fa fa-phone" href="tel:+919054564525"></a>
<a href="https://www.instagram.com/__disha318?igsh=MWNlYTd1MGVqYnlkYg==" class="fa fa-instagram"></a>

        </div>
      </div>
      <div class="team-img">
        <img src="49448.jpg.jpeg">
      </div>
    </div>

    <!-- 3 -->
    <div class="team-item left">
      <div class="team-img">
        <img src="WhatsApp Image 2026-03-14 at 12.58.15 PM.jpeg">
      </div>
      <div class="team-info">
        <h3>Drishti Tulshyan</h3>
        <p class="role">Editor</p>
        <p class="desc">
         Edits photos and videos for a clean And
          impactful final output. Maintains
          consistency, flow, and visual quality.
        </p>
        <div class="social">
           <a class="fa fa-phone" href="tel:+919586830986"></a>
<a href="https://www.instagram.com/drishtitulshyan?igsh=bHptc2JycHE5aGth" class="fa fa-instagram"></a>

        </div>
      </div>
    </div>

    <!-- 4 -->
    <div class="team-item right">
      <div class="team-info">
        <h3>Harshita Songire</h3>
        <p class="role">Retoucher</p>
        <p class="desc">
           Enchances photos through professional
          color correction and detailing. Ensures
          every image looks polished and natural.
        </p>
        <div class="social">
          <a class="fa fa-phone" href="tel:+919588609515"></a>
<a href="https://www.instagram.com/harshita__.ss?igsh=MTJ1dGYzbGg2ZTZ4OA==" class="fa fa-instagram"></a>

        </div>
      </div>
      <div class="team-img">
        <img src="WhatsApp Image 2026-03-14 at 12.26.23 PM.jpeg">
      </div>
    </div>

  </div>
</section>
<!-- <section class="review-section">
  <p class="small-title">CLIENT'S REVIEW</p>
  <h2>
    More Than 20+ <br>
    Customers Trusted Us
  </h2>

  <div class="review-wrapper"> -->

    <!-- LEFT CARD -->
    <!-- <div class="review-card side-card">
      <div class="client">
        <img src="images/WhatsApp Image 2026-02-19 at 4.34.13 PM (1).jpeg" alt="">
        <div>
          <h4>Aarav Sharma</h4>
          <span>Software Engineer</span>
        </div>
      </div>
      <p>
       Appointment booking process was smooth and quick. Everything was clearly explained and easy to use.
      </p>
    </div> -->

    <!-- CENTER CARD -->
    <!-- <div class="review-card active-card">
      <div class="client">
        <img src="images/WhatsApp Image 2026-02-19 at 4.34.13 PM.jpeg" alt="">
        <div>
          <h4>Neha Verma</h4>
          <span>Fashion Designer</span>
        </div>
      </div>
      <p>
       Website is clean and very user-friendly. Booking appointment took only a few minutes.
      </p>
    </div> -->

    <!-- RIGHT CARD -->
    <!-- <div class="review-card side-card">
      <div class="client">
        <img src="images/WhatsApp Image 2026-02-19 at 4.34.14 PM.jpeg" alt="">
        <div>
          <h4>Ruhani Mehta</h4>
          <span>Enterpreneur</span>
        </div>
      </div>
      <p>
        Makes scheduling appointments very easy. No need for calls or follow-ups. Efficient and Reliable Service
      </p>
    </div>

  </div> -->

  <!-- ARROWS -->
  <!-- <div class="review-arrows">
    <button><</button>
    <button>></button>
  </div>
</section> -->
<!-- CHATBOT BUTTON -->
<!-- <div id="chatbot-btn">💬</div>

CHATBOX -->
<!-- <div id="chatbox" class="hidden">
  <div class="chat-header">QuickSlot Bot 🤖</div>

  <div id="chat-messages"></div>

  <div class="chat-input-area">
    <input type="text" id="chat-input" placeholder="Ask something...">
    <button onclick="sendMessage()" class="send-btn">
      <i class="fa fa-paper-plane"></i>
    </button>
  </div>
</div> -->
<footer class="footer" id="footer">
  <div class="footer-container">

    <!-- LEFT -->
    <div class="footer-col brand">
      <h2 class="logo">QuickSlot</h2>
      <p>
       QuickSlot offers professional <br>
       photography with simple appointment <br> 
       booking. <br>
       Schedule your session and let us capture <br>
       moments that matter.
      </p>

      <ul class="contact">
        <li>📍 G-27, VIP Plaza, Vip Road, Vesu, Surat.</li>
        <li>
📞 
<a href="tel:+9193820538668">+91 93820538668</a> /
<a href="tel:+919054564525">+91 9054564525</a>
</li>
        <li>✉️ QuickSlot17@gmail.com</li>
      </ul>

      <div class="social">
  <a href="#" class="fa fa-phone" onclick="openPhonePopup()"></a>
  <a href="#" class="fa fa-instagram" onclick="openInstaPopup()"></a>
</div>

<!-- PHONE POPUP -->
<div id="phonePopup" class="popup">
  <div class="popup-content">
    <span class="close" onclick="closePopup('phonePopup')">&times;</span>
    <h3>Call Us</h3>
    <a href="tel:+919054564525">📞 +91 9054564525</a><br>
    <a href="tel:+919586830986">📞 +91 9586830986</a><br>
    <a href="tel:+919382053868">📞 +91 9382053868</a><br>
    <a href="tel:+919588609515">📞 +91 9588609515</a>
  </div>
</div>

<!-- INSTAGRAM POPUP -->
<div id="instaPopup" class="popup">
  <div class="popup-content">
    <span class="close" onclick="closePopup('instaPopup')">&times;</span>
    <h3>Follow Us</h3>
    <a href="https://www.instagram.com/__disha318?igsh=MWNlYTd1MGVqYnlkYg==" target="_blank" class="fa fa-instagram"> Disha Yadav</a><br>
    <a href="https://www.instagram.com/drishtitulshyan?igsh=bHptc2JycHE5aGth" target="_blank" class="fa fa-instagram"> Drishti Tulshyan</a><br>
    <a href="https://www.instagram.com/_ankita_chitlangi?igsh=MXR2b3R6MWZhaDh3dw==" target="_blank" class="fa fa-instagram"> Ankita Chitlangi</a><br>
    <a href="https://www.instagram.com/harshita__.ss?igsh=MTJ1dGYzbGg2ZTZ4OA==" target="_blank" class="fa fa-instagram"> Harshita Songire</a>
  </div>
</div>
    </div>

    <!-- MIDDLE -->
    <div class="footer-col">
      <h3>Quick Links</h3>
      <ul class="links">
        <li><a href="#about">› About us</a></li>
    <li><a href="#footer">› Contact us</a></li>
    <li><a href="#services">› Our Services</a></li>
    <li><a href="terms.php">› Terms & Condition</a></li>
    <li><a href="support.php">› Support</a></li>
      </ul>
    </div>

    <!-- RIGHT -->
    <!-- <div class="footer-col"><li><a href="#works">Our Works</a></li>
      <li><a href="#footer">Contact</a></li>
      <h3>Popular Links</h3>
      <ul class="links">
        <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
    <li><a href="photo.html">› Our Services</a></li>
    <li><a href="photo.html">› Terms & Condition</a></li>
    <li><a href="photo.html">› Support</a></li>
      </ul> -->

      <!-- <h3 class="newsletter-title">Newsletter</h3>
      <div class="newsletter">
        <input type="email" placeholder="Your Email Address">
        <button>Sign Up</button>
      </div> -->
    <!-- </div> -->
  </div>
   <!-- BOTTOM BAR -->
  <div class="footer-bottom">
    <p>© <span><a href="photo.html">QuickSlot.</a></span> All Rights Reserved.</p>
  <div class="scroll-top"><a href="#">↑</a></div>

  
</footer>
<script>
  let navbar = document.querySelector('.navbar');

  window.addEventListener('scroll', () => {
    if (window.scrollY > 150) {
      navbar.classList.add('active');
    } else {
      navbar.classList.remove('active');
    }
  });
</script>
<script>
  const playBtn = document.getElementById("playBtn");
  const modal = document.getElementById("videoModal");
  const video = modal.querySelector("video");
  const closeBtn = modal.querySelector(".close");

  playBtn.addEventListener("click", () => {
    modal.classList.add("active");
    video.play();
  });

  closeBtn.addEventListener("click", () => {
    modal.classList.remove("active");
    video.pause();
    video.currentTime = 0;
  });
</script>
<script>
function openPhonePopup(){
  document.getElementById("phonePopup").style.display = "flex";
}

function openInstaPopup(){
  document.getElementById("instaPopup").style.display = "flex";
}

function closePopup(id){
  document.getElementById(id).style.display = "none";
}

// click outside to close
window.onclick = function(e){
  let phone = document.getElementById("phonePopup");
  let insta = document.getElementById("instaPopup");

  if(e.target === phone) phone.style.display = "none";
  if(e.target === insta) insta.style.display = "none";
}
</script>

<script src="//code.tidio.co/zgfxnw7de0vwny497zirajiktiajsqm6.js" async></script>
<!-- <script>

let btn = document.getElementById("chatbot-btn");
let box = document.getElementById("chatbox");
let chat = document.getElementById("chat-messages");
let input = document.getElementById("chat-input");

// open/close chatbot
btn.onclick = () => {

  if(box.style.display === "flex"){
    box.style.display = "none";   // close
  } else {
    box.style.display = "flex";   // open
  }

};

// send message
function sendMessage(){

let msg = input.value.trim();

if(msg === "") return;

// user message
let userMsg = document.createElement("div");
userMsg.innerText = "You: " + msg;
chat.appendChild(userMsg);

// bot reply logic
let reply = "";
let m = msg.toLowerCase();

if(m.includes("hi") || m.includes("hello")){
reply = "Hello 😊 How can I help you?";
}
else if(m.includes("booking")){
reply = "You can book from signup/login page 👍";
}
else if(m.includes("time")){
reply = "We are open from 10 AM to 7 PM ⏰";
}
else if(m.includes("contact")){
reply = "Call us at +91 9054564525 📞";
}
else{
reply = "Sorry 😅 I didn't understand.";
}

// bot message
let botMsg = document.createElement("div");
botMsg.innerText = "Bot: " + reply;
chat.appendChild(botMsg);

input.value = "";
chat.scrollTop = chat.scrollHeight;

}
input.addEventListener("keypress", function(e){
if(e.key === "Enter"){
sendMessage();
}
});

</script> -->

</body>
</html>