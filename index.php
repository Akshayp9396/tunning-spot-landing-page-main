<?php

require_once 'security-headers.php';

session_start();

// Generate CAPTCHA only once per page load - store in session
$chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
$captcha_text = '';
for ($i = 0; $i < 6; $i++) {
    $captcha_text .= $chars[random_int(0, strlen($chars) - 1)];
}
$_SESSION['captcha_text'] = $captcha_text;

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/png" href="assets/fav.png">

  <title>AI chatbot  </title>
   

  <link rel="stylesheet" href="styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie.min.js" defer> </script>
  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

  

  <script src="script.js" defer></script>

</head>

<body>
  <div class="nav-wrap">
    <div class="navbar" id="navbar">
      <a class="brand" href="#">
        <!-- <div id="lottie-icon" class="brand-icon" aria-hidden="true"></div> -->
         <img id="lottie-icon" class="brand-icon" src="assets/logo2.svg" alt="Brand Icon" aria-hidden="true" />
        <!-- <span class="brand-name">Tunning Spot</span> -->
      </a>

      <!-- Desktop menu -->
      <nav class="menu" aria-label="Primary">
        <a href="#about"> Product</a>
        <a href="#features">Features</a>
        <a href="#usecase">UseCase</a>
        <a href="#faq">FAQ</a>
      </nav>

      <!-- Desktop CTA -->
      <a class="btn" href="#contact">Get Quote</a>

      <!-- Hamburger (shown on small screens via CSS) -->
      <button class="hamburger" id="hamburger"
              aria-label="Toggle menu"
              aria-controls="mobile-drawer"
              aria-expanded="false">
              <img src="assets/menu-bar.png" alt="" class="icon menu">
              <img src="assets/close.png" alt="" class="icon close">
     
      </button>
    </div>

    <!-- Mobile drawer -->
    <div class="drawer" id="mobile-drawer" hidden>
      <nav class="menu mobile" aria-label="Mobile">
        <a href="#about"> Product</a>
        <a href="#features">Features</a>
        <a href="#usecase">Benefits</a>
        <a href="#faq">FAQ</a>
        <a class="btn full" href="#contact">Get Quote</a>
      </nav>
    </div>
  </div>

<!-- 2nd  -->
  <section class="hero" id="Home">
  <div class="hero__bg">
    <svg class="hero__waves" viewBox="0 0 1440 600" aria-hidden="true">
      <g class="waves-lines" fill="none" stroke="url(#waveStroke)" stroke-width="2">
        <defs>
          <linearGradient id="waveStroke" x1="0" x2="1" y1="0" y2="0">
            <stop offset="0" stop-color="#9b5cff" stop-opacity=".15"/>
            <stop offset="1" stop-color="#4f46e5" stop-opacity=".15"/>
          </linearGradient>
        </defs>
        <path d="M-100,520 C200,400 400,400 720,520 S1240,640 1540,520"/>
        <path d="M-100,470 C200,350 400,350 720,470 S1240,590 1540,470"/>
        <path d="M-100,420 C200,300 400,300 720,420 S1240,540 1540,420"/>
        <path d="M-100,370 C200,250 400,250 720,370 S1240,490 1540,370"/>
        <path d="M-100,320 C200,200 400,200 720,320 S1240,440 1540,320"/>
      </g>
    </svg>
  </div>

  <div class="hero__inner">
    <!-- badge -->
    <div class="hero__badge">
      <span class="pill anim-up" style="--d:80ms;">New</span>
      <a href="#" class="badge-link anim-up" style="--d:160ms;">Check out the new Resources</a>
    </div>

    <!-- title -->
    <h1 class="hero__title">
      <span class="anim-left" style="--d:220ms;">Supercharge Your</span>
      <span class="grad grad-shimmer anim-right" style="--d:320ms;">Business</span>
      <span class="anim-up" style="--d:420ms;">with</span>
      <span class="grad grad-shimmer anim-down" id="animate-smartai" style="--d:520ms;">Smart AI</span>
    </h1>

    <!-- subtitle -->
    <p class="hero__subtitle anim-up" style="--d:620ms;">
      Leverage AI automation to power your chatbot, delivering instant support, enhancing user experience, providing accurate answers,
      and driving business growth.
    </p>

    <!-- ctas -->
    <div class="hero__actions">
      <a href="#contact" class="btn btn-primary anim-left" style="--d:720ms;">Get a Free Quote <span aria-hidden="true">↗</span></a>
      <a href="https://www.tunningspot.com/" target="_blank" rel="noopener noreferrer" class="btn btn-ghost anim-right" style="--d:780ms;">Watch Demo</a>
    </div>

    <!-- footer / promo -->
    <div class="hero__footer anim-pop" style="--d:840ms;">
      <div class="stats"><!-- (your stats can live here) --></div>
    </div>

    <aside class="promo anim-right" style="--d:920ms;">
      <div class="promo__icon" aria-hidden="true">★</div>
      <div class="promo__content">
        <div class="promo__title">BEST AI CHATBOT</div>
        <p class="promo__text">Enhance engagement, automate support, and grow your business with our AI chatbot.</p>
      </div>
    </aside>
  </div>

 
</section>



<!-- about section -->

<section class="about-chatbot-section reveal" id="about">
  <div class="about-chatbot-wrap">
    <div class="about-chatbot-image from-left" data-stagger="1">
      <img src="assets/about.png" alt="AI Chatbot Illustration">
    </div>
    <div class="about-chatbot-content from-right">
      <h2 class="about-chatbot-title" data-stagger="2">
        Meet the Chatbot That <br>
        <span class="about-chatbot-gradient">Speaks Your Business</span>
      </h2>
      <p class="about-chatbot-desc" data-stagger="3">
        Your Autonomous AI Agent for Customer Interaction and Workflow Automation
        <br><br>
        Stop just answering questions. start solving problems. Our platform transforms customer support and internal operations with an AI agent that understands context, reasons intelligently, 
        and takes meaningful action. It’s designed to automate complex workflows, enhance efficiency, and deliver smarter customer engagement. With multi-modal understanding, the AI can interpret
        text, voice, and even scanned documents using advanced RAG and OCR technologies. It connects seamlessly with your business tools through powerful n8n integrations to automate lead capture, 
        streamline support, enable self-service, and enhance team collaboration ,all while ensuring accuracy and real-time responsiveness.
        <br><br>
        More than a chatbot, this is your AI-powered workforce. Easily integrate it into any website, application, or internal system to reduce operational costs, provide exceptional 24/7 support, and build a smarter, 
        more connected business ecosystem.
      </p>
      <!-- <a href="#learn-more" class="about-chatbot-btn" data-stagger="4">Learn More</a> -->
    </div>
  </div>
</section>

<!-- -------features-------- -->
<section id="features" class="ai-solutions-section">
  <div class="ai-solutions-inner" >
    <h2 class="ai-solutions-title fade-in">  
      Transform Customer Experience<br>
      with Intelligent  <span class="ai-gradient">AI Chatbot Features</span>
    </h2>

    <p class="ai-solutions-desc fade-in">
      Our AI chatbot empowers businesses to handle customer queries instantly, automate responses, deliver real-time insights, and boost engagement across marketing, sales, and operations."
    </p>

    <div class="ai-solutions-grid">
      <div class="ai-solution-card fade-in" data-fade="1">
        <img src="assets/instant chat.png" alt="star icon" style="width:60px; height:60px; vertical-align: middle;">
        <h3>Intelligent Chat Responses</h3>
        <p>Delivers fast, AI-powered responses using a hybrid semantic and keyword search, ensuring accurate context and smooth, uninterrupted conversations.</p>
      </div>

      <div class="ai-solution-card fade-in" data-fade="2">
        <img src="assets/live-chat.png" alt="star icon" style="width:60px; height:60px; vertical-align: middle;">
        <h3>Live Chat (Speech-to-Speech)</h3>
        <p>Engage in real-time voice conversations with the chatbot, enabling smooth, human-like communication for faster query resolution.</p>
      </div>

      <div class="ai-solution-card fade-in" data-fade="3">
        <img src="assets/album.png" alt="star icon" style="width:60px; height:60px; vertical-align: middle;">
        <h3>Multi-Format Document Upload</h3>
        <p>Users can upload scanned documents, PDFs, or images, and our multi-stage OCR engine extracts and structures the text, giving the chatbot the context to answer complex questions accurately.</p>
      </div>

      <div class="ai-solution-card fade-in" data-fade="1">
        <img src="assets/knowledge.png" alt="star icon" style="width:60px; height:60px; vertical-align: middle;">
        <h3>Dynamic Knowledge Base</h3>
        <p>The chatbot’s knowledge stays up-to-date, automatically detecting changes in your knowledge base and updating in near real-time to provide accurate, current answers.</p>
      </div>

      <div class="ai-solution-card fade-in" data-fade="2">
        <img src="assets/voice-chat.png" alt="star icon" style="width:60px; height:60px; vertical-align: middle;">
        <h3>Voice-to-Text</h3>
        <p>Convert spoken words into accurate text, letting users interact with the chatbot hands-free and communicate naturally.</p>
      </div>

      <div class="ai-solution-card fade-in" data-fade="3">
        <img src="assets/automation.png" alt="star icon" style="width:60px; height:60px; vertical-align: middle;">
        <h3>Agentic Workflow Automation</h3>
        <p>Our chatbot goes beyond answers, triggering n8n workflows to create tickets, schedule demos, and manage tasks—turning conversations into actions.</p>
      </div>
    </div>
  </div>
</section>



<!-- ------------use case 2----------- -->
<section class="usecase-section" id="usecase">
  <div class="usecase-header">
    <span class="usecase-badge fade-in" data-fade="1">Use Cases</span>
    <p class="usecase-desc fade-in" data-fade="2">
      Our AI chatbot automates responses and boosts customer engagement.
    </p>
  </div>

  <div class="usecase-grid">
    <!-- Row 1 -->
    <div class="usecase-step-row">
      <div class="usecase-card left fade-in" data-fade="1">
        <img src="assets/bank.jpg" class="usecase-img" alt="bank chatbot">
      </div>
      <div class="usecase-card right fade-in" data-fade="2">
        <span class="usecase-step">UseCase 1</span>
        <h3 class="usecase-card-title">AI Chatbot for Banking Assistance</h3>
        <p class="usecase-card-desc">
          An AI chatbot for the banking sector provides instant, accurate, and personalized support to customers, handling queries related to accounts, transactions, cards, loans, and other banking services. It offers 24/7 assistance, managing multiple inquiries simultaneously, reducing customer wait times, ensuring consistent information, freeing staff for complex tasks, and lowering operational costs.
          <br><br>By delivering clear, user-friendly guidance for routine account management, fund transfers, and understanding banking policies, it enhances customer satisfaction and builds trust. Its ability to provide quick and accessible support makes it an essential tool for improving efficiency and streamlining banking services for both local and international customers.
        </p>
      </div>
    </div>

    <!-- Row 2 -->
    <div class="usecase-step-row">
      <div class="usecase-card left fade-in" data-fade="1">
        <span class="usecase-step">Usecase 2</span>
        <h3 class="usecase-card-title">AI Chatbot for Public Service Websites</h3>
        <p class="usecase-card-desc">
          An AI chatbot for public-facing websites and applications enables users to access important information quickly and easily. Many public websites rely on uploaded documents, notifications, or circulars that can be difficult to navigate or extract details from. 
          Our chatbot leverages OCR and natural language processing to accurately read and interpret text from such documents, providing users with clear, concise, and understandable responses.
          <br><br> It can handle high volumes of queries simultaneously, guide users through procedures, and deliver information in a user-friendly manner. By making official information more accessible, the chatbot improves transparency, reduces confusion, and enhances engagement for citizens interacting with government, educational, or other public service platforms.
        </p>
      </div>
      <div class="usecase-card right fade-in" data-fade="2">
        <img src="assets/usecase2.png" class="usecase-img" alt="public sector chatbot">  
      </div>
    </div>

    <!-- Row 3 -->
    <div class="usecase-step-row">
      <div class="usecase-card left fade-in" data-fade="1">
        <img src="assets/usecase3.png" class="usecase-img" alt="business chatbot">
      </div>
      <div class="usecase-card right fade-in" data-fade="2">
        <span class="usecase-step">Usecase 3</span>
        <h3 class="usecase-card-title">AI Chat Support for Business Applications</h3>
        <p class="usecase-card-desc">
          In modern business applications, having an intelligent chatbot integrated within both the admin and user interfaces can significantly improve efficiency and user experience. For new administrators or team members unfamiliar with the system, the chatbot can act as a virtual guide, assisting with navigation, explaining features, and providing step-by-step help for performing key tasks. 
          <br><br>For end users, it can offer instant support, answer queries, and clarify business-related information without the need for manual intervention. This dual-purpose functionality ensures smoother onboarding, faster task execution, and enhanced engagement, making the chatbot a valuable addition to any web or mobile application environment.
        </p>
      </div>
    </div>

    <!-- Row 4 -->
    <div class="usecase-step-row">
      <div class="usecase-card left fade-in" data-fade="1">
        <span class="usecase-step">Usecase 4</span>
        <h3 class="usecase-card-title">AI Chatbot for Large-Scale Operations</h3>
        <p class="usecase-card-desc">
          An AI chatbot can support businesses with wide-reaching networks and multiple stakeholders by providing instant, accurate, and consistent information. It streamlines communication, automates routine queries, and delivers real-time guidance to employees, clients, or partners, ensuring smooth and efficient workflows across the organization.
          <br><br>By handling a high volume of interactions simultaneously, the chatbot reduces delays, minimizes human error, and ensures everyone has access to the information they need. Its ability to provide timely, user-friendly support makes it an invaluable tool for improving operational efficiency, enhancing collaboration, and maintaining seamless processes across complex business environments.
        </p>
      </div>
      <div class="usecase-card right fade-in" data-fade="2">
        <img src="assets/usecase4.png" class="usecase-img" alt="Increase Sales">
      </div>
    </div>
  </div>
</section>

<!-- ---------------qa section --------- -->

<section class="faq-section" id="faq">
  <div class="faq-left">
    <h2 class="faq-title fade-in" data-fade="1" style="margin-left:10px; margin-right:10px;">
      Frequently<br><span>asked questions</span>
    </h2>
    <p class="faq-desc fade-in" data-fade="2" style="margin-left:10px; margin-right:10px;">
      See how YourBrand’s AI chatbot delivers instant support, automates responses, and boosts customer engagement.
    </p>
    <a href="#contact" class="faq-btn fade-in" data-fade="3" style="margin-left:10px; margin-right:10px;">Get Started &#8594;</a>
  </div>

  <div class="faq-right">
    <div class="faq-item fade-in" data-fade="1">
      <button class="faq-question">What kind of queries can the AI chatbot handle?<span class="faq-toggle">+</span></button>
      <div class="faq-answer">The chatbot can manage a wide range of queries from multiple sources. It can answer questions about product details, support requests, and business inquiries using its knowledge base. More powerfully, it can also process and answer specific questions about the content of documents, PDFs (including scanned copies), and images that you upload during the conversation.</div>
    </div>

    <div class="faq-item fade-in" data-fade="2">
      <button class="faq-question">Is the chatbot available 24/7?<span class="faq-toggle">+</span></button>
      <div class="faq-answer">Yes! The AI chatbot operates round-the-clock, ensuring your customers and users get immediate assistance anytime. This eliminates wait times and improves satisfaction.</div>
    </div>

    <div class="faq-item fade-in" data-fade="3">
      <button class="faq-question">Does the chatbot support file uploads like images or PDFs?<span class="faq-toggle">+</span></button>
      <div class="faq-answer">Absolutely. Our chatbot is equipped with a powerful, multi-stage OCR engine. It can process and analyze various documents, including digital PDFs, scanned documents, and even images containing text. It intelligently extracts the information to provide clear, accurate answers based on the content you provide.</div>
    </div>

    <div class="faq-item fade-in" data-fade="1">
      <button class="faq-question">Can the chatbot be integrated with our website or application?<span class="faq-toggle">+</span></button>
      <div class="faq-answer">Yes, the chatbot is designed for easy integration. It can be embedded into your websites, mobile applications, or internal platforms like Slack or Microsoft Teams. Our flexible API ensures a seamless connection to your existing digital ecosystem.</div>
    </div>

    <div class="faq-item fade-in" data-fade="2">
      <button class="faq-question">What do you mean by an "agentic system"? Can it do more than just chat?<span class="faq-toggle">+</span></button>
      <div class="faq-answer">Yes, "agentic" means our chatbot can do more than just talk—it can take action. After understanding a user's request, it can independently decide to trigger automated tasks. This transforms it from a simple Q&A bot into an active participant in your business processes.</div>
    </div>

    <div class="faq-item fade-in" data-fade="3">
      <button class="faq-question">What kinds of tasks can the chatbot automate?<span class="faq-toggle">+</span></button>
      <div class="faq-answer">Through its integration with automation platforms like n8n, the chatbot can perform a wide variety of tasks. For example, after a conversation, it can automatically create a support ticket in your helpdesk, add a new lead to your CRM, schedule a meeting on a calendar, or even send a summary email to your team. It connects conversation to action.</div>
    </div>
  </div>
</section>


<!-- --------------------- contact ----------- -->


<section class="contact-section" id="contact">
  <div class="contact-info glass fade-in" data-fade="40">
    <p class="contact-label">CONTACT US</p>
    <h1 class="fade-in" data-fade="80">Get in touch <br>we’re here to help.</h1>
    <p class="contact-desc fade-in" data-fade="120">Our AI chatbot is ready to assist, but you can also reach out to us directly.</p>
    <div class="avatar-row fade-in" data-fade="160">
      <!-- Avatar or emoji can go here -->
    </div>
  </div>

  <form id="contactForm" class="contact-form glass" method="POST" action="email-submit-form.php">
    <input class="fade-in" data-fade="60" type="text" placeholder="Your Name" name="name" required>
    <input
    class="fade-in"
    data-fade="100"
    type="tel"
    id="phone"
    name="phone"
    placeholder="Phone (10 digits)"
    inputmode="numeric"
    pattern="\d{10}"
    minlength="10"
    maxlength="10"
    required
    title="Please enter a valid 10-digit phone number"
    style="flex: 1; padding: 8px; border: 1px solid #4A6CF7; border-radius: 6px;"
  />
    <input class="fade-in" data-fade="140" type="email" placeholder="Email" name="email" required>
    <input class="fade-in" data-fade="180" type="text" placeholder="Subject" name="subject" required>
    <textarea class="fade-in" data-fade="220" name="message" placeholder="Message" required></textarea>
    

    <!-- Manual CAPTCHA -->
  <div class="fade-in" data-fade="260" style="display:flex; flex-direction: row; align-items: center;">
  <canvas id="captchaCanvas" width="200" height="50" style="border: 1px solid #4A6CF7; margin-right: 15px;"></canvas>
  <input type="text" placeholder="Enter CAPTCHA" id="captchaInput" class="input-field" name="captcha" required autocomplete="off" />

</div>

<!--  HONEYPOT + TIMESTAMP (invisible bot trap) -->
<div style="position:absolute; left:-9999px; top:-9999px;">
    <input type="text" name="honeypot" tabindex="-1" autocomplete="off" />
</div>
<input type="hidden" name="form_timestamp" value="<?php echo time(); ?>" />

<!-- Hidden: feeds exact server CAPTCHA to JS canvas -->
<input type="hidden" id="serverCaptcha" value="<?php echo htmlspecialchars($captcha_text); ?>">

<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
    

    <button class="fade-in" data-fade="300" type="submit">Submit</button>
    <div id="formStatus" class="fade-in" data-fade="340" style="margin-top:10px; color: green; font-weight: 600;"></div>
  </form>
</section>




<!-- ----------------- footer ---------- -->
<footer class="footer-section">
  <div class="footer-main">
    <div class="footer-brand">
      <!-- <img src="assets/your-logo.png" alt="YourLogo" class="footer-logo"> -->
      <!-- <h2 class="footer-title">Tunning Spot</h2> -->
       <img class="footer-title" src="assets/logo.svg" alt="Tunning Spot" />
      <p>
        Leverage next-gen AI to streamline operations and empower users with smarter, faster decisions.
      </p>
    </div>
    <div class="footer-nav">
      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#Home"> Home</a></li>
          <li><a href="#about"> Product</a></li>
          <li><a href="#features">Features</a></li>
          <li><a href="#usecase">UseCase</a></a></li>
          <li><a href="#faq">FAQ</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Try Our Chatbot</h4>
        <ul>
          <li><a href="https://www.tunningspot.com/" target="_blank" rel="noopener noreferrer">Watch Demo</a></li>
          <li><a href="#contact">Get a Free quote</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Social</h4>
        <ul>
          <li><a href="https://www.linkedin.com/company/amyntor-tech-solution-pvt-ltd/" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
          <li><a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" >Instagram</a></li>
          <li><a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer">Facebook</a></li>
          <li><a href="https://x.com/" target="_blank" rel="noopener noreferrer">X</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="mailto:sales@amyntortech.com"> sales@amyntortech.com</a></li>
          <li><a href="tel:+911234567890"> +91 9778 609 245 </a></li>
          <li><a href="tel:+911234567890">  +91 9037 931 606</a></li>
        </ul>
      </div>
    </div>
  </div>
  <!-- <div class="footer-watermark">Tunning Spot</div> -->
  <div class="footer-meta">
    <span>&copy;2025 Amyntor Tech Solutions . All rights reserved</span>
  </div>
</footer>


<!-- NEW: tiny inline script to draw the CAPTCHA onto the canvas -->

<script>
(() => {
  const canvas = document.getElementById('captchaCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  // Get the real server CAPTCHA text (safe, since canvas draws it visually)
  const hidden = document.getElementById('serverCaptcha');
  const text = hidden ? hidden.value : '';

  function rand(min, max) { return Math.random() * (max - min) + min; }

  function drawBackground() {
    const g = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
    g.addColorStop(0, '#eef3ff');
    g.addColorStop(1, '#dce7ff');
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // noise lines
    for (let i = 0; i < 5; i++) {
      ctx.strokeStyle = `rgba(0,0,0,${(Math.random()*0.08+0.05).toFixed(2)})`;
      ctx.lineWidth = Math.random() * 1.2 + 0.4;
      ctx.beginPath();
      ctx.moveTo(rand(0, canvas.width), rand(0, canvas.height));
      ctx.bezierCurveTo(rand(0, canvas.width), rand(0, canvas.height),
                        rand(0, canvas.width), rand(0, canvas.height),
                        rand(0, canvas.width), rand(0, canvas.height));
      ctx.stroke();
    }
    // dots
    for (let i = 0; i < 80; i++) {
      ctx.fillStyle = `rgba(0,0,0,${(Math.random()*0.06+0.03).toFixed(2)})`;
      ctx.beginPath();
      ctx.arc(rand(0, canvas.width), rand(0, canvas.height), rand(0.4, 1.2), 0, Math.PI * 2);
      ctx.fill();
    }
  }

  function drawText(t) {
    const chars = t.split('');
    const baseX = 12;
    const stepX = Math.max(22, (canvas.width - 24) / Math.max(chars.length, 1));
    chars.forEach((ch, i) => {
      const fontSize = rand(20, 26);
      ctx.save();
      ctx.translate(baseX + i * stepX, rand(30, 40));
      ctx.rotate(rand(-0.25, 0.25));
      ctx.font = `${fontSize}px Inter, ui-sans-serif, Arial`;
      ctx.fillStyle = '#1f2937';
      ctx.shadowColor = 'rgba(0,0,0,0.15)';
      ctx.shadowBlur = 2;
      ctx.fillText(ch, 0, 0);
      ctx.restore();
    });
  }

  ctx.clearRect(0, 0, canvas.width, canvas.height);
  drawBackground();
  drawText(text);
})();
</script>


<script>
document.getElementById('contactForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  const form = e.currentTarget;
  const data = new FormData(form);
  const status = document.getElementById('formStatus');
  status.style.color = 'black';
  status.textContent = 'Sending...';

  try {
    const res = await fetch(form.action, { method: 'POST', body: data });
    const json = await res.json();
    if (json.status === 'success') {
      alert('Mail sent successfully!');
      status.style.color = 'green';
      status.textContent = json.message;
      form.reset();
      // reload for new captcha
      setTimeout(() => location.reload(), 1500);
    } else {
      alert(json.message || 'Message sending failed.');
      status.style.color = 'red';
      status.textContent = json.message;
    }
  } catch (err) {
    console.error(err);
    alert('Message sending failed.');
    status.style.color = 'red';
    status.textContent = 'Message sending failed.';
  }
});
</script>
<!-- <script>
  const phoneInput = form.phone.value.trim();
const digitsOnly = phoneInput.replace(/\D/g, '');

if (!/^\d{10}$/.test(digitsOnly)) {
  status.style.color = 'red';
  status.textContent = 'Please enter a valid 10-digit phone number.';
  return; // stop submission
}
</script> -->

</body>
</html>
