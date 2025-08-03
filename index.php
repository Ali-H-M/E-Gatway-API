<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/navbar.css">
    <link rel="stylesheet" href="styles/footer.css">

    <title>Bab AlBahrain</title>
</head>

<body>

    <!-- Navbar Start -->
    <?php require 'element/navbar.php'; ?>
    <!-- Navbar End -->

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-container">
            <!-- Payment Form Section -->
            <section class="payment-section">
                <div class="section-header">
                    <h2 class="section-title">Process Payment</h2>
                    <p class="section-description">Complete your purchase securely</p>
                </div>

                <form action="create_payment.php" method="POST" class="payment-form">
                    <div class="form-group">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" class="form-input" placeholder="Enter your name"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" class="form-input" placeholder="mail@example.com"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="mobile" class="form-label">Mobile Number</label>
                        <input type="text" id="mobile" name="mobile" class="form-input" placeholder="+973 012345678"
                            required pattern="+[0-9]*" inputmode="numeric">
                    </div>

                    <button type="submit" class="submit-btn">Buy Now</button>
                </form>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <?php require 'element/footer.php'; ?>
    <!-- Footer End -->

</body>
</body>

</html>