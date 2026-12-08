<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Landing Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">MyWebsite</div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-content">
                <h1>Hubungi Kami</h1>
                <p class="lead">Punya pertanyaan? Kami siap membantu Anda</p>
                
                <div class="contact-grid">
                    <div class="contact-info">
                        <div class="info-box">
                            <div class="icon">📧</div>
                            <h3>Email</h3>
                            <p>info@mywebsite.com</p>
                        </div>
                        <div class="info-box">
                            <div class="icon">📱</div>
                            <h3>Phone</h3>
                            <p>+62 812 3456 7890</p>
                        </div>
                        <div class="info-box">
                            <div class="icon">📍</div>
                            <h3>Address</h3>
                            <p>Jakarta, Indonesia</p>
                        </div>
                    </div>
                    
                    <div class="contact-form">
                        <form action="#" method="POST">
                            <div class="form-group">
                                <label for="name">Nama</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="message">Pesan</label>
                                <textarea id="message" name="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 MyWebsite. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
