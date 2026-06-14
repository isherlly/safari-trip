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

<div class="nav-buttons">
  <a href="index.html" class="btn btn-light">⬅ Home</a>
  <a href="about us.html" class="btn btn-light">➡ Next</a>
</div>

<div class="overlay">
<div class="container">

<div class="card shadow-lg">
<div class="card-body">

<form action="save_booking.php" method="POST">

<h3 class="text-center mb-4">Safari Booking</h3>

<!-- NAME -->
<div class="mb-3">
  <label class="form-label">Your Name</label>
  <input type="text" name="name" class="form-control" required>
</div>

<!-- EMAIL -->
<div class="mb-3">
  <label class="form-label">Email</label>
  <input type="email" name="email" class="form-control" required>
</div>

<!-- PHONE -->
<div class="mb-3">
  <label class="form-label">Phone</label>
  <input type="text" name="phone" class="form-control" required>
</div>

<!-- DESTINATION -->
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
  <select name="place[]" id="place" class="form-select" multiple required></select>
</div>

<!-- DATE -->
<div class="mb-3">
  <label class="form-label">Travel Date</label>
  <input type="date" name="date" class="form-control" required>
</div>

<!-- PEOPLE -->
<div class="mb-3">
  <label class="form-label">Number of People</label>
  <input type="number" name="people" class="form-control" required>
</div>

<!-- CONFIRM -->
<div class="mb-3 form-check">
  <input type="checkbox" class="form-check-input" required>
  <label class="form-check-label">I confirm that I want to travel</label>
</div>

<!-- BUTTON -->
<div class="d-grid">
  <button type="submit" class="btn btn-success btn-lg">
    Book Now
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
    placeSelect.innerHTML = "<option disabled>-- Select destination first --</option>";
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