function toggleSidebar() {
  const sidebar = document.querySelector(".sidebar");
  sidebar.classList.toggle("active");
}

// Add this to your existing script.js
document.addEventListener("DOMContentLoaded", function () {
  // Initialize scrolling text
  function createScrollingText() {
    const container = document.querySelector(".scrolling-text-container");
    const text = document.querySelector(".scrolling-text span");

    // Clone the text for seamless looping
    text.parentNode.appendChild(text.cloneNode(true));

    // Animation logic
    let position = 0;
    const speed = 1; // Pixels per frame (adjust for speed)

    function animate() {
      position -= speed;
      if (position <= -text.offsetWidth) {
        position = 0;
      }
      text.style.transform = `translateX(${position}px)`;
      requestAnimationFrame(animate);
    }

    // Start animation
    animate();

    // Pause on hover
    container.addEventListener("mouseenter", () => {
      speed = 0;
    });

    container.addEventListener("mouseleave", () => {
      speed = 1;
    });
  }

  // Run only if element exists
  if (document.querySelector(".scrolling-text-container")) {
    createScrollingText();
  }
});

// slider

document.addEventListener("DOMContentLoaded", function () {
  const slides = document.querySelectorAll(".slide");
  const dotsContainer = document.querySelector(".dots-container");
  let currentSlide = 0;
  let autoSlideInterval;

  // Create dots
  slides.forEach((_, index) => {
    const dot = document.createElement("div");
    dot.classList.add("dot");
    if (index === 0) dot.classList.add("active");
    dot.addEventListener("click", () => goToSlide(index));
    dotsContainer.appendChild(dot);
  });

  // Navigation functions
  function goToSlide(n) {
    slides[currentSlide].classList.remove("active");
    dotsContainer.children[currentSlide].classList.remove("active");
    currentSlide = (n + slides.length) % slides.length;
    slides[currentSlide].classList.add("active");
    dotsContainer.children[currentSlide].classList.add("active");
  }

  function nextSlide() {
    goToSlide(currentSlide + 1);
  }

  function prevSlide() {
    goToSlide(currentSlide - 1);
  }

  // Auto-slide
  function startAutoSlide() {
    autoSlideInterval = setInterval(nextSlide, 5000);
  }

  function stopAutoSlide() {
    clearInterval(autoSlideInterval);
  }

  // Event listeners
  document.querySelector(".next").addEventListener("click", nextSlide);
  document.querySelector(".prev").addEventListener("click", prevSlide);

  // Pause on hover
  document
    .querySelector(".slider-container")
    .addEventListener("mouseenter", stopAutoSlide);
  document
    .querySelector(".slider-container")
    .addEventListener("mouseleave", startAutoSlide);

  // Initialize
  startAutoSlide();
});

// JavaScript for Edit Functionality
function editRecord(id) {
  const row = document.querySelector(`tr[data-id="${id}"]`);
  document.getElementById("recordId").value = id;
  document.getElementById("first_name").value = row.cells[1].innerText;
  document.getElementById("last_name").value = row.cells[2].innerText;
  document.getElementById("email").value = row.cells[3].innerText;
  document.getElementById("department").value = row.cells[4].innerText;
  document.getElementById("position").value = row.cells[5].innerText;
  document.getElementById("salary").value = row.cells[6].innerText.replace(
    /,/g,
    ""
  );
  document.getElementById("hire_date").value = row.cells[7].innerText;
}

// Clear Form Functionality
function clearForm() {
  document.getElementById("recordForm").reset();
  document.getElementById("recordId").value = "";
}
