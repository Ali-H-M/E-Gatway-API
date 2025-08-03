# E-Gatway API

This project is a PHP-based web application that integrates with the Gate-E payment gateway to handle and display the result of user payments (success or failure) in a structured and styled format.

## Features

- Secure payment verification using Gate-E's API
- Displays transaction receipt with payment details
- Handles both successful and failed payments
- Responsive design using Bootstrap
- Error handling for missing or invalid payment IDs

## Technologies Used

- **PHP** — server-side scripting language.
- **cURL** — to communicate with the Gate-E API.
- **HTML5 / CSS3** — for markup and styling.
- **Bootstrap 5 (via CDN)** — for responsive and clean UI.
- **E-Gatway API**

## How It Works

1. User completes a payment through the Gate-E interface.

2. Gate-E redirects to `callback.php` with a `payment_id`

3. `callback.php` uses `update.php` to:
   - Send a POST request to Gate-E’s `getpayment.php` API
   - Verify the payment using `unique_id`, `hash`, and `payment_id`

4. The app displays a styled receipt based on the payment status

## How to Run: 

1. By using XAMPP and placing the project in htdocs

2. Must name your htdocs folder "E-Gatway-API" sinse it been set in the callback url, (can be change)
