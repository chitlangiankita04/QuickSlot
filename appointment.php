<?php
session_start();

if(!isset($_SESSION['user_name'])){
    header("Location: user_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/x-icon" href="69408-removebg-preview.png">
    <script src="https://cdn.jsdelivr.net/npm/emailjs-com@3/dist/email.min.js"></script>

<script>
(function(){
emailjs.init("yCfblrU6RbN0uxX9x");
})();
</script>
<meta charset="UTF-8">
<title>QuickSlot Appointment Booking</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{
background:#a5b37c;
}

/* HEADER */
.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 60px;
background:#a5b37c;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logo img{
height:150px;
}

/* PROGRESS */
.progress{
display:flex;
justify-content:center;
gap:20px;
margin:20px;
}

.step{
padding:8px 16px;
border-radius:20px;
background:#e0e0e0;
font-size:14px;
}

.step.active{
background:#2e5e4e;
color:white;
}

/* LAYOUT */
.container{
display:flex;
gap:30px;
padding:20px 60px;
}

.left{
width:60%;
background:#aabb77;
padding:30px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.right{
width:35%;
background:#aabb77;
padding:20px;
border-radius:12px;
height:fit-content;
box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

/* SERVICE */
.service{
padding:15px;
border:1px solid #ddd;
margin-bottom:10px;
border-radius:8px;
cursor:pointer;
}

.service.active{
background:#2e5e4e;
color:white;
}

/* SELECT */
select{
width:100%;
padding:10px;
margin-bottom:10px;
border-radius:6px;
border:1px solid #ccc;
}

/* CALENDAR */
.calendar{
display:grid;
grid-template-columns:repeat(7,1fr);
gap:10px;
}

.day{
padding:10px;
background:#f0f0f0;
text-align:center;
border-radius:6px;
cursor:pointer;
}

.day.active{
background:#2e5e4e;
color:white;
}

/* TIME */
.times{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:10px;
margin-top:15px;
}

.time{
padding:10px;
border:1px solid #ccc;
text-align:center;
border-radius:6px;
cursor:pointer;
}

.time.active{
background:#2e5e4e;
color:white;
}

/* INPUT */
input{
width:100%;
padding:10px;
margin-top:10px;
border:1px solid #ccc;
border-radius:6px;
}

/* BUTTON */
.btn{
margin-top:20px;
padding:12px;
width:100%;
border:none;
background:#2e5e4e;
color:white;
border-radius:8px;
cursor:pointer;
}

/* HIDE */
.hidden{
display:none;
}
/* CUSTOM TIME INPUT */
#customTime{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
text-align:center;
font-size:14px;
cursor:pointer;
background:#aabb77;
margin-top:10px;
}

/* focus pe same highlight jaisa */
#customTime:focus{
outline:none;
background:#2e5e4e;
color:white;
}

.custom-box{
border:1px solid #ccc;
border-radius:6px;
padding:8px;
transition:0.2s;
}

.custom-box:hover{
box-shadow:0 0 5px rgba(0,0,0,0.1);
}
/* active highlight */
.custom-box.active{
background:#2e5e4e;
color:white;
}

.custom-box.active #customTime{
color:white;
}

/* remove ugly default icon spacing */
#customTime::-webkit-calendar-picker-indicator{
cursor:pointer;
filter: invert(30%);
}
/* ========================================= */
/* 📱 BOOKING PAGE RESPONSIVE CODE */
/* ========================================= */

@media (max-width: 992px) {
    .container {
        flex-direction: column; /* Left aur Right ko ek ke niche ek karo */
        padding: 20px;
    }
    .left, .right {
        width: 100%; /* Full width screen par */
    }
    .right {
        margin-top: 20px;
    }
}

@media (max-width: 600px) {
    /* 1. Header & Logo */
    .header {
        padding: 10px;
        justify-content: center;
    }
    .logo img {
        height: 80px; /* Mobile par bada logo space khata hai */
    }

    /* 2. Progress Steps */
    .progress {
        overflow-x: auto; /* Agar steps zyada hain toh scroll ho sakein */
        justify-content: flex-start;
        padding-bottom: 10px;
        gap: 10px;
    }
    .step {
        font-size: 12px;
        white-space: nowrap; /* Text break na ho */
        padding: 6px 12px;
    }

    /* 3. Calendar & Time Slots */
    .calendar {
        gap: 5px; /* Mobile par gap kam */
    }
    .day {
        padding: 8px 0;
        font-size: 13px;
    }
    .times {
        grid-template-columns: repeat(2, 1fr); /* 3 column ki jagah 2 column */
    }

    /* 4. Inputs & Buttons */
    input, select, .btn {
        font-size: 16px; /* Zoom prevent karne ke liye */
        padding: 12px;
    }

    /* 5. Payment Modal Fix */
    #paymentModal > div {
        width: 95% !important;
        padding: 20px !important;
    }
    #paymentModal img {
        width: 100% !important; /* QR code responsive */
        max-width: 250px;
    }

    /* 6. Summary Box */
    .right h3 {
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        padding-bottom: 10px;
    }
    .right p {
        font-size: 14px;
        margin-bottom: 8px;
    }
}

/* Landscape view ke liye safety */
@media (max-height: 450px) {
    .header { display: none; } /* Choti height par logo hata do */
    .progress { margin: 5px; }
}

</style>

</head>

<body>

<div class="header">
<div class="logo">
<img src="69408-removebg-preview.png">

</div>
</div>

<div class="progress">
    <div class="step active" id="step1" onclick="goToStep(1)" style="cursor:pointer">Location</div>
    <div class="step" id="step2" onclick="goToStep(2)" style="cursor:pointer">Service</div>
    <div class="step" id="step3" onclick="goToStep(3)" style="cursor:pointer">Date</div>
    <div class="step" id="step4" onclick="goToStep(4)" style="cursor:pointer">Time</div>
    <div class="step" id="step5" onclick="goToStep(5)" style="cursor:pointer">Details</div>
</div>

<div class="container">

<div class="left">

<!-- LOCATION -->
<div id="s1">
<h2>Select Location</h2>

<select id="city" onchange="updateLocations()">
<option value="">Select City</option>
<option>Ahmedabad</option>
<option>Surat</option>
<option>Vadodara</option>
<option>Rajkot</option>
<option>Gandhinagar</option>
<option>Bhavnagar</option>
<option>Jamnagar</option>
<option>Junagadh</option>
<option>Anand</option>
<option>Nadiad</option>
<option>Mehsana</option>
<option>Morbi</option>
<option>Surendranagar</option>
<option>Bharuch</option>
<option>Vapi</option>
<option>Valsad</option>
<option>Porbandar</option>
<option>Palanpur</option>
<option>Bhuj</option>
<option>Godhra</option>
</select>

<select id="location">
<option value="">Select Location</option>
</select>
<button class="btn" style="background:#2e5e4e;" onclick="goToStep(1)">Back</button>
<button class="btn" onclick="nextStep(2)">Next</button>
</div>

<!-- SERVICE -->
<div id="s2" class="hidden">
<h2>Select Photography Service</h2>

<div class="service" onclick="selectService(this)">Wedding Photography - ₹50K (basic to premium)</div>
<div class="service" onclick="selectService(this)">Pre-Wedding Shoot - ₹15K</div>
<div class="service" onclick="selectService(this)">Event Photography - ₹8K</div>
<div class="service" onclick="selectService(this)">Birthday Shoot - ₹5K</div>
<div class="service" onclick="selectService(this)">Product Photography - ₹2K</div>
<div class="service" onclick="selectService(this)">Portfolio Shoot - ₹7K</div>
<button class="btn" style="background:#2e5e4e;" onclick="goToStep(1)">Back</button>

<button class="btn" onclick="nextStep(3)">Next</button>
</div>

<!-- DATE -->
<div id="s3" class="hidden">
    <h2>Select Date</h2>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; background: #2e5e4e; color: white; padding: 10px; border-radius: 8px;">
        <button onclick="changeMonth(-1)" style="background: none; border: none; color: white; cursor: pointer; font-weight: bold;">< Previous</button>
        <h3 id="calendarTitle">Month Year</h3>
        <button onclick="changeMonth(1)" style="background: none; border: none; color: white; cursor: pointer; font-weight: bold;">Next ></button>
    </div>
    <div class="calendar" id="calendar"></div>
    <button class="btn" style="background:#2e5e4e;" onclick="goToStep(1)">Back</button>
    <button class="btn" onclick="nextStep(4)">Next</button>
</div>

<!-- TIME -->
<div id="s4" class="hidden">
<h2>Select Time</h2>
<div class="times">
<div class="time" onclick="selectTime(this)">11:00</div>
<div class="time" onclick="selectTime(this)">01:00</div>
<div class="time" onclick="selectTime(this)">03:00</div>
<div class="time" onclick="selectTime(this)">05:00</div>
<div class="time" onclick="selectTime(this)">07:00</div>
<div class="time" onclick="selectTime(this)">08:00</div>

<!-- ✅ CUSTOM TIME -->
<input type="time" id="customTime" onchange="setCustomTime()">
</div>
<button class="btn" style="background:#2e5e4e;" onclick="goToStep(1)">Back</button>
<button class="btn" onclick="nextStep(5)">Next</button>
</div>

<!-- DETAILS -->
<div id="s5" class="hidden">
<h2>Your Details</h2>
<input id="name" placeholder="Name">
<input id="email" placeholder="Email">
<input id="phone" placeholder="Phone">
<button class="btn" onclick="confirmBooking()">Confirm</button>
</div>

<!-- SUCCESS -->
<div id="success" class="hidden">
<h2>🎉 Booking Confirmed</h2>
<p id="final"></p>
</div>

</div>

<div class="right">
<h3>Summary</h3>
<p id="sumLocation">Location: -</p>
<p id="sumService">Service: -</p>
<p id="sumDate">Date: -</p>
<p id="sumTime">Time: -</p>
</div>

</div>
<!-- CHATBOT BUTTON -->
<!-- <div id="chatbot-btn">💬</div> -->

<!-- CHATBOX -->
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

<script>
//     if(!sessionStorage.getItem("resetDone")){
//     localStorage.clear();
//     sessionStorage.setItem("resetDone", "true");
// }

// ===== CONFIG =====
let MAX_BOOKINGS = 3;

// ===== STORAGE =====
let bookedDates = JSON.parse(localStorage.getItem("bookedDates")) || [];
let bookedTimes = JSON.parse(localStorage.getItem("bookedTimes")) || {};
let allBookings = JSON.parse(localStorage.getItem("allBookings")) || [];

// ===== LOCATION DATA =====
let locations={
Ahmedabad:["Satellite","CG Road","Maninagar","Bopal","Navrangpura"],
Surat:["Vesu","Adajan","Katargam","Varachha"],
Vadodara:["Alkapuri","Gotri","Manjalpur"],
Rajkot:["Kalawad Road","Yagnik Road"],
Gandhinagar:["Sector 21","Infocity"],
Bhavnagar:["Waghawadi","Kaliyabid"],
Jamnagar:["Ranjit Nagar","Patel Colony"],
Junagadh:["Zanzarda","Joshipura"],
Anand:["Vidhyanagar","Karamsad"],
Nadiad:["Piplag","Dabhan"],
Mehsana:["Modhera Road"],
Morbi:["Ravapar"],
Surendranagar:["Wadhwan"],
Bharuch:["Zadeshwar"],
Vapi:["GIDC"],
Valsad:["Tithal Road"],
Porbandar:["MG Road"],
Palanpur:["Abu Highway"],
Bhuj:["Madhapar"],
Godhra:["Station Road"]
};

// ===== LOCATION UPDATE =====
function updateLocations(){
let city=document.getElementById("city").value;
let loc=document.getElementById("location");

loc.innerHTML="<option>Select Location</option>";

locations[city]?.forEach(l=>{
let opt=document.createElement("option");
opt.text=l;
loc.appendChild(opt);
});

document.getElementById("sumLocation").innerText="Location: "+city;
}

document.getElementById("location").onchange=()=>{
let city=document.getElementById("city").value;
let loc=document.getElementById("location").value;
document.getElementById("sumLocation").innerText="Location: "+city+" - "+loc;
};

// ===== ADMIN PANEL =====
function openAdmin(){
let win = window.open("", "_blank");

let html = `
<h2>Admin Dashboard 📊</h2>
<table border="1" cellpadding="10">
<tr>
<th>Name</th><th>Email</th><th>Phone</th>
<th>Location</th><th>Service</th>
<th>Date</th><th>Time</th>
</tr>
`;

allBookings.forEach(b=>{
html += `<tr>
<td>${b.name}</td>
<td>${b.email}</td>
<td>${b.phone}</td>
<td>${b.location}</td>
<td>${b.service}</td>
<td>${b.date}</td>
<td>${b.time}</td>
</tr>`;
});

html += "</table>";
win.document.write(html);
}

// ===== DATE =====
// ===== CALENDAR GLOBAL STATE =====
let displayDate = new Date(); // Aaj ki date se start karenge

function renderCalendar() {
    let cal = document.getElementById("calendar");
    cal.innerHTML = ""; // Purana calendar saaf karo

    let month = displayDate.getMonth();
    let year = displayDate.getFullYear();

    // Header update karo
    let monthName = displayDate.toLocaleString('default', { month: 'long' });
    document.getElementById("calendarTitle").innerText = monthName + " " + year;

    // Is month mein kitne din hain
    let daysInMonth = new Date(year, month + 1, 0).getDate();
    
    // Month ka pehla din kab shuru ho raha hai (Gap ke liye)
    let firstDayIndex = new Date(year, month, 1).getDay();

    // Blank spaces pehle din se pehle
    for (let x = 0; x < firstDayIndex; x++) {
        let emptyDiv = document.createElement("div");
        cal.appendChild(emptyDiv);
    }

    // Din render karo
    for (let i = 1; i <= daysInMonth; i++) {
        let d = document.createElement("div");
        d.className = "day";
        d.innerText = i;

        // Aaj se purani date ko disable karne ke liye
        let dateToCheck = new Date(year, month, i);
        let realToday = new Date();
        realToday.setHours(0,0,0,0);

        if (dateToCheck < realToday) {
            d.style.opacity = "0.3";
            d.style.cursor = "not-allowed";
        } else {
            // Check if fully booked (Using unique key: YYYY-MM-DD)
            let dateKey = year + "-" + (month + 1) + "-" + i;
            if (bookedDates.includes(dateKey)) {
                d.style.background = "green";
                d.style.color = "white";
                d.style.opacity = "0.5";
            }

            d.onclick = function() {
                document.querySelectorAll(".day").forEach(x => x.classList.remove("active"));
                d.classList.add("active");
                
                // Summary update
                document.getElementById("sumDate").innerText = "Date: " + i + " " + monthName + " " + year;
                // Important: Store globally for booking
                window.selectedFullDate = dateKey; 
                
                updateTimeSlots(dateKey);
            }
        }
        cal.appendChild(d);
    }
}

// Month change function
function changeMonth(dir) {
    displayDate.setMonth(displayDate.getMonth() + dir);
    renderCalendar();
}

// Initial Call
renderCalendar();

// ===== TIME UPDATE =====
function updateTimeSlots(date){

document.querySelectorAll(".time").forEach(t=>{

let timeText=t.innerText;

t.style.background="";
t.style.color="";
t.style.opacity="1";
t.style.cursor="pointer";

let count = bookedTimes[date]?.filter(x=>x===timeText).length || 0;

if(count >= MAX_BOOKINGS){
t.style.background="red";
t.style.color="white";
t.style.opacity="0.5";
t.style.cursor="not-allowed";
}
else if(count > 0){
t.style.background="orange";
t.style.color="white";
}

});
}

// ===== TIME SELECT =====
function selectTime(el){
    document.getElementById("customTime").value = "";

let selectedDate=document.querySelector(".day.active")?.innerText;

if(!selectedDate){
alert("Select date first ❗");
return;
}

let timeText = el.innerText;
let count = bookedTimes[selectedDate]?.filter(x=>x===timeText).length || 0;

if(count >= MAX_BOOKINGS){
alert("Slot Full ❌");
return;
}

document.querySelectorAll(".time").forEach(e=>e.classList.remove("active"));
el.classList.add("active");

document.getElementById("sumTime").innerText="Time: "+timeText;
}
function setCustomTime(){

let selectedDate=document.querySelector(".day.active")?.innerText;

if(!selectedDate){
alert("Select date first ❗");
return;
}

let customTime=document.getElementById("customTime").value;

if(!customTime){
return;
}

// check slot count
let count = bookedTimes[selectedDate]?.filter(x=>x===customTime).length || 0;

if(count >= MAX_BOOKINGS){
alert("Slot Full ❌");
return;
}

// remove active from fixed times
document.querySelectorAll(".time").forEach(e=>e.classList.remove("active"));

// update summary
document.getElementById("sumTime").innerText="Time: "+customTime;

// store temp selected time
document.getElementById("customTime").setAttribute("data-selected","true");
}
// ===== SERVICE =====
function selectService(el){
document.querySelectorAll(".service").forEach(e=>e.classList.remove("active"));
el.classList.add("active");
document.getElementById("sumService").innerText="Service: "+el.innerText;
}

// ===== STEP VALIDATION =====
function nextStep(n){

if(n===2){
let city=document.getElementById("city").value;
let loc=document.getElementById("location").value;
if(!city || !loc){ alert("Select location ❗"); return; }
}

if(n===3){
if(!document.querySelector(".service.active")){
alert("Select service ❗"); return;
}
}

if(n===4){
if(!document.querySelector(".day.active")){
alert("Select date ❗"); return;
}
}

if(n===5){

let fixedTime = document.querySelector(".time.active");
let customTime = document.getElementById("customTime").value;

if(!fixedTime && !customTime){
alert("Select time ❗");
return;
}
}

document.querySelectorAll(".left > div").forEach(d=>d.classList.add("hidden"));
document.getElementById("s"+n).classList.remove("hidden");

document.querySelectorAll(".step").forEach(s=>s.classList.remove("active"));
document.getElementById("step"+n).classList.add("active");
}

// ===== CONFIRM BOOKING =====
// Is code ko apne purane <script> wale confirmBooking se replace kar de

// 1. Pehle wala Confirm Button ab ye trigger karega
function confirmBooking() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;

    if(!name || !email || !phone){
        alert("Please fill all details first ❗");
        return;
    }

    // Modal dikhao
    document.getElementById("paymentModal").style.display = "flex";
}

// 2. Modal band karne ke liye
function closePaymentModal() {
    document.getElementById("paymentModal").style.display = "none";
}

// 3. QR Scan ke baad jo button hai, wo asli logic chalayega
function finalizeBookingAfterPayment() {

    let utr = document.getElementById("utr").value;

    if(!utr){
        alert("Please enter UTR number ❗");
        return;
    }

    closePaymentModal();

    executeFinalLogic(utr);
} 


// 4. Yeh wahi logic hai jo pehle confirmBooking mein tha
function executeFinalLogic(utr) {

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;

    let selectedDate = document.querySelector(".day.active").innerText;
    let d = new Date();
    let year = d.getFullYear();
    let month = d.getMonth() + 1;

    let formattedDate = year + "-" + String(month).padStart(2, '0') + "-" + String(selectedDate).padStart(2, '0');    

    let selectedTime;
    if(document.querySelector(".time.active")){
        selectedTime = document.querySelector(".time.active").innerText;
    } else {
        selectedTime = document.getElementById("customTime").value;
    }

    let service = document.querySelector(".service.active").innerText;
    let location = document.getElementById("sumLocation").innerText.replace("Location: ","");

    let formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('location', location);
    formData.append('service', service);
    formData.append('date', formattedDate);
    formData.append('time', selectedTime);
    formData.append('utr', utr); // ✅ NEW

    fetch('save_booking.php', {
        method: 'POST',
        body: formData
    });

    emailjs.send("service_2oy4qah","template_x2vthqp",{
        name: name,
        email: email,
        location: location,
        service: service,
        date: formattedDate,
        time: selectedTime
    })
    .then(function(response) {
        alert("📧 Payment Submitted! Booking Pending Verification");
        document.querySelectorAll(".left > div").forEach(d=>d.classList.add("hidden"));
        document.getElementById("success").classList.remove("hidden");
        document.getElementById("final").innerText = name + ", your booking is pending verification!";
    }, function(error) {
        alert("❌ Email failed!");
    });
}
fetch("send_whatsapp.php", {
method: "POST",
headers: {
"Content-Type": "application/x-www-form-urlencoded"
},
body: `name=${name}&phone=${phone}&service=${service}&location=${location}&date=${formattedDate}&time=${selectedTime}`})
.then(res => res.text())
.then(data => {
console.log("WhatsApp:", data);
});
</script>
<div id="paymentModal" class="hidden" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); display:none; justify-content:center; align-items:center; z-index:1000;">
    <div style="background:white; padding:30px; border-radius:15px; text-align:center; max-width:400px; width:90%;">
        <h2 style="color:#2e5e4e; margin-bottom:15px;">Scan & Pay</h2>
        <p style="margin-bottom:10px; font-size:14px;">For booking Please Do Advance Payment(50% of the amount mentioned)</p>

        
        <img src="WhatsApp Image 2026-03-20 at 16.29.05.jpeg" alt="QR Code" style="width:200px; margin:15px 0; border:5px solid #f0f0f0;">
        <input id="utr" placeholder="Enter UTR / Transaction ID"
style="width:100%; padding:10px; margin-top:10px;">
        <p><strong>Amount: Check Service Price</strong></p>
        <p style="font-size:12px; color:gray; margin-bottom:20px;">Click below after payment is made.</p>
        
        <button class="btn" onclick="finalizeBookingAfterPayment()">I Have Paid - Confirm Now</button>
        <button onclick="closePaymentModal()" style="margin-top:10px; background:none; border:none; color:red; cursor:pointer;">Cancel</button>
    </div>
</div>

<!-- // if(localStorage.getItem("isLoggedIn") !== "true"){
// alert("Please login first ❗");
// window.location.href = "login.html";
// } -->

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
<script>
    function goToStep(n) {
    // Basic validation: User aage tabhi ja sakega jab pichla data select ho
    // Lekin peeche jane ke liye koi validation nahi chahiye
    
    let currentActive = 0;
    document.querySelectorAll(".step").forEach((s, index) => {
        if(s.classList.contains("active")) currentActive = index + 1;
    });

    // Agar user aage jana chahta hai bina click kiye toh validate karo
    if (n > currentActive) {
        if (!validateStep(currentActive)) return; 
    }

    // Hide all sections
    document.querySelectorAll(".left > div").forEach(d => d.classList.add("hidden"));
    // Show target section
    document.getElementById("s" + n).classList.remove("hidden");

    // Update progress bar
    document.querySelectorAll(".step").forEach(s => s.classList.remove("active"));
    document.getElementById("step" + n).classList.add("active");
}

// Ek helper function validation ke liye (taaki code saaf rahe)
function validateStep(step) {
    if (step === 1) {
        let city = document.getElementById("city").value;
        let loc = document.getElementById("location").value;
        if (!city || loc === "Select Location") { alert("Select location first ❗"); return false; }
    }
    if (step === 2) {
        if (!document.querySelector(".service.active")) { alert("Select service first ❗"); return false; }
    }
    if (step === 3) {
        if (!document.querySelector(".day.active")) { alert("Select date first ❗"); return false; }
    }
    if (step === 4) {
        let fixedTime = document.querySelector(".time.active");
        let customTime = document.getElementById("customTime").value;
        if (!fixedTime && !customTime) { alert("Select time first ❗"); return false; }
    }
    return true;
}

// Ab nextStep function ko update karke sirf validateStep aur goToStep use kar lo
function nextStep(n) {
    if (validateStep(n - 1)) {
        goToStep(n);
    }
}
</script>
</body>
</html>