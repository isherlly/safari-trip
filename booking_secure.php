<?php
// Start session and initialize CSRF token
session_start();
include 'security_config.php';

// Generate CSRF token for the form
$csrf_token = generateCSRFToken();
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Safari Booking | Makha Safari</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
  background:url("images/booking-bg.jpg") center/cover fixed no-repeat;
  min-height:100vh;
}
.overlay{
  background:rgba(0,0,0,0.65);
  min-height:100vh;
  display:flex;
  align-items:center;
}
.card{
  max-width:500px;
  margin:auto;
}
.back-btn{
  position:fixed;
  top:20px;
  left:20px;
  z-index:1000;
}
.nav-buttons {
  position: fixed;
  top: 20px;
  left: 20px;
  z-index: 1000;
  display: flex;
  gap: 10px;
}
</style>
</head>

<body>

<!-- NAV BUTTONS -->
<div class="nav-buttons">
  <a href="index.html" class="btn btn-light">⬅ Home</a>
  <a href="about%20us.html" class="btn btn-light">➡ Next</a>
</div>

<div class="overlay">
<div class="container">

<div class="card shadow-lg">
  <div class="card-body">
    <h3 class="text-center mb-4">Safari Booking</h3>

    <form action="saving.php" method="POST" id="bookingForm">
    <!-- CSRF Token -->
    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
    
    <!-- NAME -->
    <div class="mb-3">
      <label class="form-label">Your Name</label>
      <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
    </div>

    <!-- EMAIL -->
    <div class="mb-3">
      <label class="form-label">Your Email</label>
      <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
    </div>

    <!-- PHONE -->
    <div class="mb-3">
      <label class="form-label">Your Phone</label>
      <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter your phone number" required>
    </div>

    <!-- COUNTRY -->
    <div class="mb-3">
      <label class="form-label">Choose Destination</label>
      <select name="country" id="country" class="form-select" onchange="updatePlaces()" required>
        <option value="">-- Select --</option>
        <option value="Tanzania">Tanzania</option>
        <option value="Zanzibar">Zanzibar</option>
      </select>
    </div>

    <!-- PLACES -->
    <div class="mb-3">
      <label class="form-label">Select Attraction(s)</label>
      <select name="place" id="place" class="form-select" multiple size="5" required>
        <option value="" disabled>-- Select destination first --</option>
      </select>
      <small class="text-muted">Hold Ctrl (or Command) to select multiple attractions.</small>
    </div>

    <!-- PEOPLE -->
    <div class="mb-3">
      <label class="form-label">Number of People</label>
      <input type="number" name="people" id="people" class="form-control" min="1" placeholder="Enter number of people" required>
    </div>

    <!-- DATE -->
    <div class="mb-3">
      <label class="form-label">Travel Date</label>
      <input type="date" name="date" id="date" class="form-control" required>
    </div>

    <!-- CONFIRMATION CHECKBOX -->
    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="confirm" />
      <label class="form-check-label" for="confirm">I confirm that I want to travel</label>
    </div>

    <!-- BOOK BUTTON -->
    <div class="d-grid">
      <button type="submit" class="btn btn-success btn-lg">
        Book Safari
      </button>
    </div>

    </form>
  </div>
</div>

</div>
</div>

<script>
const places = {
  Tanzania: [
    "Serengeti National Park",
    "Ngorongoro Crater",
    "Mount Kilimanjaro",
    "Tarangire National Park",
    "Lake Manyara"
  ],
  Zanzibar: [
    "Nungwi Beach",
    "Kendwa Beach",
    "Stone Town",
    "Prison Island",
    "Mnemba Island"
  ]
};

function updatePlaces(){
  const country = document.getElementById("country").value;
  const placeSelect = document.getElementById("place");

  placeSelect.innerHTML = "";

  if(!country){
    placeSelect.innerHTML = "<option value=\"\" disabled>-- Select destination first --</option>";
    return;
  }

  places[country].forEach(place=>{
    const option = document.createElement("option");
    option.value = place;
    option.textContent = place;
    placeSelect.appendChild(option);
  });
}
</script>

</body>
</html>
