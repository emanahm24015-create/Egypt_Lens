<?php
$base = "";
$page_title = "Contact - Egypt Through Another Lens";
include "includes/header.php";
?>
<main class="block page-top">
  <div class="container narrow">
    <p class="kicker">Contact</p>
    <h1 class="block-title">Say hello</h1>
    <p class="lead-text">Questions or ideas about the project? Send a message. This is a school demo form: it checks your input and shows a thank-you message, but it does not really send an email.</p>

    <div class="contact-cards">
      <div class="contact-card">
        <i class="bi bi-person-fill"></i>
        <h3>Made by</h3>
        <p>Eman Ahmed, Grade 3 Programming</p>
      </div>
      <div class="contact-card">
        <i class="bi bi-mortarboard-fill"></i>
        <h3>Project</h3>
        <p>Discover Egypt, school website project</p>
      </div>
      <div class="contact-card">
        <i class="bi bi-tools"></i>
        <h3>Built with</h3>
        <p>PHP, MySQL, Bootstrap, JavaScript</p>
      </div>
    </div>

    <form id="contactForm" class="desk-card contact-form" novalidate>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="contactName">Your name</label>
          <input type="text" id="contactName" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="contactEmail">Your email</label>
          <input type="email" id="contactEmail" class="form-control" required>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="contactMsg">Your message</label>
        <textarea id="contactMsg" rows="5" class="form-control" required></textarea>
      </div>
      <button type="submit" class="btn-main">Send message <i class="bi bi-send"></i></button>
    </form>
    <div class="alert alert-success mt-3" id="contactDone" style="display:none;">
      Thank you! Your message looks good. Remember: this demo form does not really send it.
    </div>
  </div>
</main>
<?php include "includes/footer.php"; ?>
