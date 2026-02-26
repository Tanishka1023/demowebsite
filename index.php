<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Indian Essence | Smart Restaurant</title>
    <link rel="stylesheet" href="style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"
    />
  </head>
  <body>
    <div class="app-container">
      <!-- Navigation -->
      <nav>
        <div class="logo">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQnMzQLenKmVTiAGAQhlW0jdbw89as_1bvOaQ&s" alt="" />
          <div class="lgs">
            <h1>Indian Essence<br> Restaurant</h1>
            <div class="tagline">Where Flavors Meet Technology</div>
          </div>
          
        </div>
        <ul class="nav-links">
          <li><a href="#home" class="active">Home</a></li>
          <li><a href="#menu">Menu</a></li>
          <li><a href="#booking">Book Table</a></li>
          <li>
            <a href="#cart" id="cart-link">
              <i class="fas fa-shopping-cart"></i>
              <span id="cart-count">0</span>
            </a>
          </li>
          <li>
            <button id="theme-toggle" class="theme-toggle">
              <i class="fas fa-sun"></i>
              <span class="sr-only">Toggle theme</span>
            </button>
          </li>
        </ul>
        <div class="hamburger">
          <div class="line"></div>
          <div class="line"></div>
          <div class="line"></div>
        </div>
      </nav>

      <!-- Main Content Area -->
      <main>
        <!-- Home Section -->
        <section id="home" class="section active">
          <div class="hero">
            <div class="hero-content">
              <h1 class="animate-text">Welcome to Our Restaurant..!</h1>
              <p class="animate-text delay-1">
                Experience dining reimagined with our smart restaurant system
              </p>
              <div class="cta-buttons">
                <button
                  class="btn primary animate-text delay-2"
                  id="view-menu-btn"
                >
                  View Menu
                </button>
                <button
                  class="btn secondary animate-text delay-3"
                  id="book-table-btn"
                >
                  Book a Table
                </button>
              </div>
            </div>
            <div class="hero-image animate-fade-in">
              <img
                src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
                alt="Restaurant interior"
              />
            </div>
          </div>

          <div class="features">
            <div class="feature-card animate-slide-up">
              <i class="fas fa-utensils"></i>
              <h3>Dynamic Menu</h3>
              <p>
                Our menu prices change throughout the day. Visit during
                different hours for special deals!
              </p>
            </div>
            <div class="feature-card animate-slide-up delay-1">
              <i class="fas fa-chair"></i>
              <h3>Smart Booking</h3>
              <p>
                Reserve your table in advance to ensure the best dining
                experience.
              </p>
            </div>
            <div class="feature-card animate-slide-up delay-2">
              <i class="fas fa-star"></i>
              <h3>VIP Experience</h3>
              <p>
                Loyal customers unlock exclusive menu items and special offers.
              </p>
            </div>
          </div>


          <div class="pics">
            <div class="pic animate-slide-up">
                 <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQzJfzFjVVumyxfxiNZNAF6NmTKPm5IgOOQgA&s" height="100%" width="100%">
          </div>
          <div class="pic animate-slide-up delay-1">
                <img src="https://img.freepik.com/free-photo/happy-waiter-serving-food-group-cheerful-friends-pub_637285-12525.jpg?w=360" height="100%" width="100%" > 
          </div>
          <div class="pic animate-slide-up delay-2">
            <img src="https://images.travelandleisureasia.com/wp-content/uploads/sites/7/2025/05/02165503/aesthetic-rest-hero.jpeg?tr=w-1200,q-60" height="100%" width="100%" >
          </div>
        </div>
        <h2>Our Members</h2>
        <!-- <button class="nav left" onclick="scrollLeft()">&#8592;</button> -->
        <div class="Members">
           <div class="member animate-slide-up delay-3">
            <div class="im">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQOk9XglseuBEYNAC5ebFNJfZaMjyJxB0MABg&s" height="100%" width="100%">
            </div>
           <div class="small">
             <h3>Owner</h3>
            <p>Contact No:1978325603</p>
           </div>
          </div>
          <div class="member animate-slide-up delay-2">
            <div class="im">
              <img src="https://business.yelp.com/wp-content/uploads/2022/04/man-in-suit.jpeg" height="100%" width="100%">
            </div>
            <div class="small">
              <h3>Manager</h3>
            <p>Contact No:4720947581</p>
            </div>
          </div>
          <div class="member animate-slide-up delay-3">
            <div class="im">
              <img src="https://www.shutterstock.com/image-photo/smiling-busy-mature-middle-aged-600nw-2353012815.jpg" height="100%" width="100%">
            </div>
            <div class="small">
              <h3>Receptionist</h3>
            <p>Contact No:1020334455</p>
            </div>
          </div>
          <div class="member animate-slide-up delay-3">
            <div class="im">
              <img src="https://img.freepik.com/premium-photo/team-restaurant-professionals_236854-9003.jpg" height="100%" width="100%">
            </div>
           <div class="small">
            <h3>Waiters</h3>
            <p>Contact No:1122450927</p>
           </div>
          </div>
          <div class="member animate-slide-up delay-3">
           <div class="im">
              <img src="https://media.istockphoto.com/id/611175238/photo/happy-cleaners-stacking-hands.jpg?s=612x612&w=0&k=20&c=_bVpj-MfaUrLTWGg6O8dCWWJrFOU0IvFa2ejMDKVwSs=" height="100%" width="100%">
            </div>
            <div class="small">
              <h3>Housekeepers</h3>
            <p>Contact No:5566228809</p>
            </div>
          </div>
          <div class="member animate-slide-up delay-3">
            <div class="im">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQk8mlwwK2G8rU_R9IwnTNC01eoTTlIXNjyFQ&s" height="100%" width="100%">
            </div>
           <div class="small">
             <h3> Technician</h3>
            <p>Contact No:9082134581</p>
           </div>
          </div>
        </div>

          <div class="current-time">
            <p>Current Time: <span id="current-time-display"></span></p>
            <p id="time-based-message"></p>  
          </div>
        </section>

        <!-- Menu Section -->
        <section id="menu" class="section">
          <h2 class="section-title">Our Menu</h2>
          <p class="section-description">
            Prices update based on time of day. Current time:
            <span id="menu-time-display"></span>
          </p>

          <div class="menu-filters">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="starters">Starters</button>
            <button class="filter-btn" data-filter="mains">Main Course</button>
            <button class="filter-btn" data-filter="desserts">Desserts</button>
            <button class="filter-btn" data-filter="beverages">Beverages</button>
          </div>

          <div class="menu-container" id="menu-items-container">
            <!-- Menu items will be dynamically added here -->
          </div>

          <div id="vip-menu-teaser" class="hidden">
            <h3>Spend ₹1000 or more to unlock our exclusive VIP menu!</h3>
          </div>

          <div id="vip-menu" class="hidden">
            <h3 class="vip-title">VIP Exclusive Menu</h3>
            <div class="vip-menu-items">
              <!-- VIP menu items will be added here -->
            </div>
          </div>
        </section>

        <!-- Table Booking Section -->
        <section id="booking" class="section">
          <h2 class="section-title">Book Your Table</h2>
          <p class="section-description">
            Reserve your table before placing an order
          </p>


          <div class="booking-container">
            <div class="restaurant-layout">
              <h3>Restaurant Layout</h3>
              <div class="tables-container">
                <!-- Tables will be dynamically added here -->
              </div>
              <div class="legend">
                <div class="legend-item">
                  <div class="table-status available"></div>
                  <span>Available</span>
                </div>
                <div class="legend-item">
                  <div class="table-status selected"></div>
                  <span>Selected</span>
                </div>
                <div class="legend-item">
                  <div class="table-status occupied"></div>
                  <span>Occupied</span>
                </div>
              </div>
            </div>
            

    <!-- Booking Form -->
<div class="booking-form">
  <h3>Reservation Details</h3>
  <form id="table-booking-form" action="book_table.php" method="POST">
    <div class="form-group">
      <label for="customer-name">Your Name</label>
      <input type="text" id="customer-name" name="name" required />
    </div>
    <div class="form-group">
      <label for="customer-email">Email</label>
      <input type="email" id="customer-email" name="email" required />
    </div>
    <div class="form-group">
      <label for="customer-phone">Phone</label>
      <input type="tel" id="customer-phone" name="phone" required />
    </div>
    <div class="form-group">
      <label for="guests">Number of Guests</label>
      <select id="guests" name="guests" required>
        <option value="1">1 Person</option>
        <option value="2" selected>2 People</option>
        <option value="3">3 People</option>
        <option value="4">4 People</option>
        <option value="5">5 People</option>
        <option value="6">6 People</option>
      </select>
    </div>
    <div class="form-group">
      <label for="booking-date">Date</label>
      <input type="date" id="booking-date" name="date" required />
    </div>
    <div class="form-group">
      <label for="booking-time">Time</label>
      <input type="time" id="booking-time" name="time" required />
    </div>
    <div class="form-group">
      <label>Selected Table:
        <span id="selected-table-display">None</span>
        <input type="hidden" name="table_number" id="selected-table-hidden" />
      </label>
    </div>
    <button type="submit" class="btn primary" id="confirm-booking-btn">
      Confirm Booking
    </button>
  </form>
</div>

        </section>

        <!-- Cart Section -->
        <section id="cart" class="section">
          <h2 class="section-title">Your Order</h2>

          <div class="cart-container">
            <div id="table-warning" class="warning hidden">
              Please book a table before placing your order.
            </div>

            <div id="cart-items-container">
              <!-- Cart items will be dynamically added here -->
            </div>

            <div class="cart-summary">
              <div class="summary-row">
                <span>Subtotal:</span>
                <span id="cart-subtotal">₹0.00</span>
              </div>
              <div class="summary-row">
                <span>Tax (5%):</span>
                <span id="cart-tax">₹0.00</span>
              </div>
              <div class="summary-row total">
                <span>Total:</span>
                <span id="cart-total">₹0.00</span>
              </div>

              <div class="discount-section">
                <div class="form-group">
                  <label for="discount-code">Discount Code</label>
                  <div class="discount-input">
                    <input type="text" id="discount-code" />
                    <button id="apply-discount-btn" class="btn secondary">
                      Apply
                    </button>
                  </div>
                </div>
                <div id="discount-message" class="message hidden"></div>
              </div>

              <button id="proceed-to-payment-btn" class="btn primary">
                Proceed to Payment
              </button>
            </div>
          </div>

          <div id="empty-cart-message" class="empty-message">
            <i class="fas fa-shopping-cart"></i>
            <p>Your cart is empty</p>
            <button class="btn secondary" id="empty-cart-menu-btn">
              Browse Menu
            </button>
          </div>
        </section>

        <!-- Payment Section -->
        <section id="payment" class="section">
          <h2 class="section-title">Payment</h2>

          <div class="payment-container">
            <div class="order-summary">
              <h3>Order Summary</h3>
              <div id="payment-items-container">
                <!-- Order items will be dynamically added here -->
              </div>
              <div class="summary-total">
                <span>Total Amount:</span>
                <span id="payment-total">₹0.00</span>
              </div>
            </div>

            <div class="payment-form">
              <h3>Payment Details</h3>
              <div id="payment-timer">
                <p>
                  Session expires in: <span id="payment-countdown">2:00</span>
                </p>
              </div>

              <form id="payment-form">
                <div class="form-group">
                  <label for="card-name">Name on Card</label>
                  <input type="text" id="card-name" required />
                </div>
                <div class="form-group">
                  <label for="card-number">Card Number</label>
                  <input
                    type="text"
                    id="card-number"
                    placeholder="1234 5678 9012 3456"
                    maxlength="19"
                    required
                  />
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label for="card-expiry">Expiry Date</label>
                    <input
                      type="text"
                      id="card-expiry"
                      placeholder="MM/YY"
                      maxlength="5"
                      required
                    />
                  </div>
                  <div class="form-group">
                    <label for="card-cvv">CVV</label>
                    <input
                      type="text"
                      id="card-cvv"
                      placeholder="123"
                      maxlength="3"
                      required
                    />
                  </div>
                </div>
                <button
                  type="submit"
                  class="btn primary"
                  id="complete-payment-btn"
                >
                  Complete Payment
                </button>
              </form>
              <div id="payment-message" class="message hidden"></div>
            </div>
          </div>
        </section>

        <!-- Order Confirmation Section -->
        <section id="confirmation" class="section">
          <div class="confirmation-container">
            <div class="success-animation">
              <i class="fas fa-check-circle"></i>
            </div>
            <h2>Order Confirmed!</h2>
            <p>Thank you for your order. Your food will be prepared shortly.</p>
            <div class="order-details">
              <h3>Order Details</h3>
              <p>Order #: <span id="order-number"></span></p>
              <p>Table #: <span id="order-table"></span></p>
              <p>Total Amount: <span id="order-amount"></span></p>
            </div>
            <button class="btn primary" id="back-to-home-btn">
              Back to Home
            </button>
          </div>
        </section>
      </main>

      <!-- Footer -->
      <footer>
        <div class="footer-content">
          <div class="footer-logo">
            <h2>Indian Essence</h2>
            <p>Where Flavors Meet Technology</p>

            <div class="footer-img">
              <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQZCuemaV3NI89qBkreuBYWlhFZ1741IQ1o-Q&s" alt="" />
            </div>
          </div>
          <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
              <li><a href="#home">Home</a></li>
              <li><a href="#menu">Menu</a></li>
              <li><a href="#booking">Book Table</a></li>
              <li><a href="#" id="mystery-link">About Us</a></li>
            </ul>
          </div>
          <div class="footer-contact">
            <h3>Contact Us</h3>
            <p>
              <i class="fas fa-map-marker-alt"></i> 123 Tech Street, Digital
              City
            </p>
            <p><i class="fas fa-phone"></i> +1 (555) 123-4567</p>
            <p><i class="fas fa-envelope"></i> info@IndianEssence.com</p>
          </div>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2025 IndianEssence. All rights reserved.</p>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
          </div>
        </div>
      </footer>

      <!-- Notifications -->
      <div id="notification" class="notification hidden">
        <div class="notification-content">
          <i class="notification-icon"></i>
          <p id="notification-message"></p>
        </div>
        <button id="notification-close"><i class="fas fa-times"></i></button>
      </div>
    </div>

    <script src="script.js"></script>
  </body>
</html>