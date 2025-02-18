document.addEventListener("DOMContentLoaded", function() {
    const priceFilter = document.getElementById("price-filter");
    const priceDisplay = document.getElementById("price-display");
    const durationFilter = document.getElementById("duration-filter");
    const destinationsList = document.getElementById("destination");
  
    // Sample destination data (replace with your actual data)
    const destinations = [
      { name: "Dubai", price: 500, duration: 2 },
      { name: "Destination 2", price: 700, duration: 3 },
      { name: "Destination 3", price: 300, duration: 1 },
      // Add more destination objects as needed
    ];
  
    // Function to filter destinations based on price and duration
    function filterDestinations() {
      const minPrice = parseInt(priceFilter.value);
      const maxPrice = 1000; // Assuming max price is $1000
      const selectedDuration = parseInt(durationFilter.value);
  
      const filteredDestinations = destinations.filter(dest => {
        return dest.price >= minPrice && dest.price <= maxPrice && 
               (selectedDuration === 0 || dest.duration === selectedDuration);
      });
  
      renderDestinations(filteredDestinations);
    }
  
    // Function to render destinations
    function renderDestinations(destinations) {
      destinationsList.innerHTML = ""; // Clear previous content
  
      destinations.forEach(dest => {
        const card = document.createElement("div");
        card.classList.add("destination-card");
        card.innerHTML = `
          <h3>${dest.name}</h3>
          <p class="price">Price: $${dest.price}</p>
          <p class="duration">Duration: ${dest.duration} days</p>
        `;
        destinationsList.appendChild(card);
      });
    }
  
    // Event listeners for filter inputs
    priceFilter.addEventListener("input", function() {
      priceDisplay.textContent = `$0 - $${this.value}`;
      filterDestinations();
    });
 
  
    durationFilter.addEventListener("change", filterDestinations);
  
    // Initial rendering
    renderDestinations(destinations);
  });
  