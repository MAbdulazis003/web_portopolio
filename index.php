<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Portfolio - Muchamad Abdul Azis</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
/* GENERAL */
body {
  margin:0;
  padding:0;
  font-family: Arial, sans-serif;
  background-color:#111 !important;
  color:#fff !important;
  scroll-behavior: smooth;
}

/* NAVBAR */
.navbar {
  background-color:#111 !important;
}
.navbar .nav-link {
  color:#fff !important;
}
.navbar .nav-link:hover {
  color:#ad9601 !important;
}

/* HERO */
.hero {
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  position:relative;
  overflow:hidden;
  background:transparent !important;
  color:white !important;
}

#bg-video {
  position:absolute;
  top:0; left:0;
  width:100%; height:100%;
  object-fit:cover;
  z-index:-3;
}

.hero::before {
  content:"";
  position:absolute;
  inset:0;
  background: linear-gradient(-45deg,#20252d,#1e2229,#07121b,#333);
  background-size:400% 400%;
  animation: gradientBG 12s ease infinite;
  z-index:-2;
  opacity:0.85;
}

@keyframes gradientBG {
  0%{background-position:0% 50%;}
  50%{background-position:100% 50%;}
  100%{background-position:0% 50%;}
}

.hero .container {
  position:relative;
  z-index:1;
  text-align:center;
}

/* PARTICLE */
.particle {
  position:absolute;
  width:6px;
  height:6px;
  background:rgba(255,255,255,0.5);
  border-radius:50%;
  animation: float 10s linear infinite;
}
@keyframes float {
  from { transform: translateY(100vh); }
  to { transform: translateY(-10vh); }
}

/* BUTTON */
.btn {
  font-weight:bold;
  box-shadow:0 4px 15px rgba(0,0,0,0.3);
}
.btn-light {
  background-color: #555 !important;
  color:#fff !important;
  border-color:#666 !important;
}
.btn-light:hover {
  background-color:#777 !important;
  color:#fff !important;
}
.btn-outline-light {
  color:#fff !important;
  border-color:#fff !important;
}
.btn-outline-light:hover {
  background-color:#fff !important;
  color:#000 !important;
}

/* SECTIONS */
section {
  padding:5rem 0;
  background:#111 !important;
  color:#fff !important;
}

/* CARDS */
.card {
  border:none;
  border-radius:15px;
  transition:.3s;
  background:#222 !important;
  color:#fff !important;
}
.card:hover {
  transform:translateY(-10px);
  box-shadow:0 10px 25px rgba(0,0,0,.3);
}

/* ANIMATION */
.fade-up {
  opacity:0;
  transform:translateY(40px);
  transition:.8s ease;
}
.fade-up.show {
  opacity:1;
  transform:translateY(0);
}

/* FOOTER */
footer {
  background:#3a3838 !important;
  color:#fff !important;
  text-align:center;
  padding:1.5rem 0;
}

/* BACK TO TOP */
#back-to-top {
  font-weight:bold;
  border-radius:50%;
  padding:0.5rem 0.7rem;
  display:none;
  z-index:10;
  position:fixed;
  bottom:1rem;
  right:1rem;
}
a {
  color:#fff !important;
}
a:hover {
  color:#ad9601 !important;
  text-decoration:none;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand" href="https://www.instagram.com/mbdlazis" target="_blank">Muchamad Abdul Azis</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
        <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section id="home" class="hero">
  <video autoplay muted loop id="bg-video">
    <source src="" type="video/mp4">
  </video>
  <div class="particle" style="left:10%;animation-duration:12s;"></div>
  <div class="particle" style="left:30%;animation-duration:9s;"></div>
  <div class="particle" style="left:50%;animation-duration:14s;"></div>
  <div class="particle" style="left:70%;animation-duration:11s;"></div>
  <div class="particle" style="left:90%;animation-duration:13s;"></div>

  <div class="container fade-up">
    <h1 class="display-4 fw-bold">Muchamad Abdul Azis</h1>
    <p class="lead">Web Developer | Networking | Student</p>
    <a href="#portfolio" class="btn btn-light mt-3">Lihat Karya</a>
    <a href="#contact" class="btn btn-outline-light mt-3">Hubungi</a>
  </div>
</section>

<!-- ABOUT -->
<section id="about" class="fade-up">
  <div class="container text-center">
    <h2 class="mb-4">About Me</h2>
    <p>Saya adalah mahasiswa yang tertarik pada pengembangan web, jaringan, dan robotik.</p>
  </div>
</section>

<!-- SKILLS -->
<section id="skills" class="fade-up">
  <div class="container text-center">
    <h2 class="mb-4">Skills</h2>
    <div class="row">
      <div class="col-md-3 mb-2">HTML</div>
      <div class="col-md-3 mb-2">CSS</div>
      <div class="col-md-3 mb-2">Basic Network</div>
      <div class="col-md-3 mb-2">Python</div>
    </div>
  </div>
</section>

<!-- PORTFOLIO -->
<section id="portfolio" class="fade-up">
  <div class="container">
    <h2 class="text-center mb-4">Portfolio</h2>
    <div class="row g-4">
      <div class="col-md-4 fade-up">
        <div class="card">
          <img src="kamus_ai_c244c55db3c03f5c5db463d92e81c0a1.png" class="card-img-top">
          <div class="card-body">
            <h5>Project 1</h5>
            <p>Pemasangan & konfigurasi jaringan villa</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 fade-up">
        <div class="card">
          <img src="bahaya.png" class="card-img-top">
          <div class="card-body">
            <h5>Project 2</h5>
            <p>Full stack di perusahaan coffeshop</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 fade-up">
        <div class="card">
          <img src="robot.jpg" class="card-img-top">
          <div class="card-body">
            <h5>Project 3</h5>
            <p>Projek semi robot mandiri (masih tahap pembelajaran)</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT -->
<!-- CONTACT -->
<section id="contact" class="fade-up">
  <div class="container">
    <h2 class="text-center mb-5">Contact Me</h2>

    <div class="row justify-content-center text-center g-4">
      <!-- Nama -->
      <div class="col-6 col-md-3">
        <div class="card p-3 shadow-lg" style="background-color: rgba(34,34,34,0.85); border-radius:15px;">
          <i class="bi bi-person-circle fs-2"></i>
          <p class="mt-2 mb-0"><strong>campus</strong></p>
          <p class="mb-0">Universitas islam nusantara</p>
        </div>
      </div>

      <!-- Email -->
      <div class="col-6 col-md-3">
        <div class="card p-3 shadow-lg" style="background-color: rgba(34,34,34,0.85); border-radius:15px;">
          <i class="bi bi-envelope fs-2"></i>
          <p class="mt-2 mb-0"><strong>Email</strong></p>
          <p class="mb-0">mbdlazis03@email.com</p>
        </div>
      </div>

      <!-- WhatsApp -->
      <div class="col-6 col-md-3">
        <div class="card p-3 shadow-lg" style="background-color: rgba(34,34,34,0.85); border-radius:15px;">
          <i class="bi bi-whatsapp fs-2"></i>
          <p class="mt-2 mb-0"><strong>WhatsApp</strong></p>
          <p class="mb-0"><a href="https://wa.me/089656090295" target="_blank">089656090295</a></p>
        </div>
      </div>

      <!-- Instagram -->
      <div class="col-6 col-md-3">
        <div class="card p-3 shadow-lg" style="background-color: rgba(34,34,34,0.85); border-radius:15px;">
          <i class="bi bi-instagram fs-2"></i>
          <p class="mt-2 mb-0"><strong>Instagram</strong></p>
          <p class="mb-0"><a href="https://www.instagram.com/mbdlazis" target="_blank">@mbdlazis</a></p>
        </div>
      </div>

    </div>
  </div>

  <!-- FORM MASUKAN -->
  <div class="mt-4">
  <input type="email" id="email" 
  class="form-control mb-2" 
  placeholder="Email">

  <textarea id="message" 
  class="form-control mb-2" 
  placeholder="Tulis pesan..."></textarea>

  <button class="btn btn-warning w-100" 
  onclick="saveDB()">Kirim</button>
</div>



<!-- DAFTAR PESAN -->
<div class="mt-5">
  <h4>📩 Daftar Pesan Masuk</h4>
  <div id="messageList"></div>
</div>

</section>



<!-- FOOTER -->
<footer>
  &copy; 2026 | saya adalah orang yang anda cari selama ini!!!
  <div class="mt-2">
    <a href="https://www.instagram.com/mbdlazis" target="_blank" style="color:white;margin:0 10px;"><i class="bi bi-instagram"></i> Instagram</a>
    <a href="https://wa.me/089656090295" target="_blank" style="color:white;margin:0 10px;"><i class="bi bi-whatsapp"></i> WhatsApp</a>
  </div>
</footer>

<!-- BACK TO TOP -->
<a href="#home" id="back-to-top" class="btn btn-dark">↑</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- ANIMATION SCRIPT -->
<script>
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if(e.isIntersecting) e.target.classList.add("show");
  });
});
document.querySelectorAll(".fade-up").forEach(el => observer.observe(el));

const backTop = document.getElementById("back-to-top");
window.addEventListener("scroll", () => {
    backTop.style.display = window.scrollY > 300 ? "block" : "none";
});
</script>

<script>
function saveDB(){
 let e=document.getElementById("email").value;
 let m=document.getElementById("message").value;

 if(e=="" || m==""){
  alert("Lengkapi data!");
  return;
 }

 fetch("save.php",{
  method:"POST",
  headers:{'Content-Type':'application/x-www-form-urlencoded'},
  body:`email=${e}&message=${m}`
 })
 .then(()=>{
  loadData();
  document.getElementById("email").value="";
  document.getElementById("message").value="";
 });
}

function loadData(){
 fetch("get.php")
 .then(r=>r.json())
 .then(d=>{
  let h="";
  d.forEach(x=>{
   h+=`
   <div class="card p-3 mb-2">
    <small>${x.created_at}</small>
    <p><b>${x.email}</b></p>
    <p>${x.message}</p>
   </div>`;
  });
  document.getElementById("messageList").innerHTML=h;

 });
}

loadData();
</script>


</body>
</html>
