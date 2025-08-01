<?php
// Include configuration file
include '../config.php';

// Fetch blog posts
$sql = "SELECT * FROM blogs ORDER BY date_created DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inspire Blog</title>
  <link rel="stylesheet" href="styles.css" />
  <link rel="stylesheet" href="../materialize/css/materialize.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet" />
</head>
<body>
  <style>
    .blog-post {
      margin-bottom: 40px;
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }
    .blog-post img {
      max-width: 100%;
      height: 180px;
      object-fit: cover;
      margin-bottom: 10px;
    }
    .blog-post-title {
      font-size: 1.5rem;
      font-weight: bold;
      color: #004d40;
      margin-bottom: 5px;
    }
    .blog-post-meta {
      font-size: 0.9rem;
      color: #757575;
      margin-bottom: 10px;
    }
    .read-more-btn {
      margin-top: 10px;
      display: inline-block;
    }
  </style>
  <!-- Navigation -->
  <nav>
    <a href="#">Home</a>
    <a href="#">About</a>
    <a href="#">Categories</a>
    <a href="#">Contact</a>
  </nav>

  <!-- Login and Signup Buttons -->
  <div class="auth-buttons"> 
  <a href="../form/login.php" class="login-btn">Login</a> 
  <a href="../form/signup.php" class="signup-btn">Sign Up</a>
  </div> 

  <!-- Header -->
  <header>
    <h1>Inspire Blog</h1>
    <p>Your daily dose of ideas, insights, and inspiration</p>
  </header>

  <!-- Main Content -->
  <main class="main">
    <!-- Featured Posts -->
    <section class="posts">
      <article class="post">
        <img src="https://source.unsplash.com/600x400/?nature,forest" alt="Nature Post" />
        <div class="post-content">
          <h2>Exploring the Wild</h2>
          <p>Discover the hidden beauty of forests and wildlife in this in-depth feature.</p>
          <a href="#" class="read-more">Read More</a>
        </div>
      </article>
      <article class="post">
        <img src="https://source.unsplash.com/600x400/?tech,innovation" alt="Tech Post" />
        <div class="post-content">
          <h2>Latest in Tech</h2>
          <p>Stay updated with trends shaping the future of technology and innovation.</p>
          <a href="#" class="read-more">Read More</a>
        </div>
      </article>
      <article class="post">
        <img src="https://source.unsplash.com/600x400/?travel,adventure" alt="Travel Post" />
        <div class="post-content">
          <h2>Adventures Abroad</h2>
          <p>Travel stories and guides to inspire your next big adventure around the world.</p>
          <a href="#" class="read-more">Read More</a>
        </div>
      </article>
    </section>

    <!-- Real-Time Blog Updates -->
    <section style="margin-left: 8%; margin-right: 8%">
      <h2>Latest Blog Updates</h2>
      <?php if ($result->num_rows > 0): ?>
        <div class="row">
          <?php 
          $count = 0;
          while ($row = $result->fetch_assoc()): 
            if ($count > 0 && $count % 4 == 0) {
              echo '</div><div class="row">';
            }
          ?>
          <div class="col l4 m6 s12">
            <div class="blog-post">
              <?php if (!empty($row['image_url'])): ?>
                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Blog Image">
              <?php endif; ?>
                <div class="blog-post-title"><?php echo htmlspecialchars($row['title']); ?></div>
                <div class="blog-post-meta">
                  By <?php echo htmlspecialchars($row['author']); ?> | 
                  <?php echo date('F j, Y', strtotime($row['date_created'])); ?>
                </div>
                <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 150))) . '...'; ?></p>
                <a href="viewmore.php?id=<?php echo $row['id']; ?>" class="btn-small teal read-more-btn">Read More</a>
            </div>
          </div>
          <?php 
          $count++;
          endwhile; 
          ?>
        </div>
      <?php else: ?>
        <p class="center-align">No blog posts found.</p>
      <?php endif; ?>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter">
      <h2>Subscribe to our Newsletter</h2>
      <p>Get the latest posts delivered straight to your inbox every week.</p>
      <input type="email" placeholder="Enter your email" />
      <button>Subscribe</button>
    </section>

    <!-- About Section -->
    <section class="about">
      <h2>About Inspire Blog</h2>
      <p>Inspire Blog is a place to share stories, ideas, and resources that motivate and empower readers. Join our community and stay inspired!</p>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
      <h2>What Our Readers Say</h2>
      <p class="testimonial-item">"Inspire Blog has changed the way I see the world. It's my daily source of motivation!" – Alex T.</p>
      <p class="testimonial-item">"The articles are always fresh, insightful, and beautifully written." – Jamie R.</p>
    </section>

    <!-- Team Section -->
    <section class="team">
      <h2>Meet the Team</h2>
      <div class="team-members">
        <div class="team-member">
          <img src="https://source.unsplash.com/200x200/?person,writer" alt="Team Member" />
          <h3>Jane Doe</h3>
          <p>Chief Editor</p>
        </div>
        <div class="team-member">
          <img src="https://source.unsplash.com/200x200/?person,developer" alt="Team Member" />
          <h3>John Smith</h3>
          <p>Content Manager</p>
        </div>
        <div class="team-member">
          <img src="https://source.unsplash.com/200x200/?person,photographer" alt="Team Member" />
          <h3>Emily White</h3>
          <p>Visual Designer</p>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section class="contact">
      <h2>Contact Us</h2>
      <p>We'd love to hear from you! Send us a message and we'll get back to you soon.</p>
      <input type="text" placeholder="Your Name" /><br />
      <input type="email" placeholder="Your Email" /><br />
      <textarea placeholder="Your Message" rows="4"></textarea><br />
      <button>Send Message</button>
    </section>
  </main>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Inspire Blog. All rights reserved.</p>
    <p>Follow us on <a href="#" class="social-link">Social Media</a></p>
  </footer>

  <script type="module" src="https://unpkg.com/@splinetool/viewer@1.10.32/build/spline-viewer.js"></script>
  <spline-viewer url="undefined"></spline-viewer>
</body>
</html>