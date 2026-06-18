
const hamburger = document.querySelector(".hamburger");
const navMenu = document.querySelector(".nav-menu");

hamburger.addEventListener("click",() =>{
    hamburger.classList.toggle("active");
    navMenu.classList.toggle("active");
} )

document.querySelectorAll(".nav-link").forEach(n => n.addEventListener("click",() =>{
    hamburger.classList.remove("active");
    navMenu.classList.remove("active");
}))

//let currentIndex = 0;

//function moveSlide(step) {
  //const slides = document.querySelectorAll('.slide');
  //const totalSlides = slides.length;

 // currentIndex += step;

  //if (currentIndex < 0) {
  //  currentIndex = totalSlides - 1;
  //} else if (currentIndex >= totalSlides) {
    //currentIndex = 0;
 // }

  // Move the slider
  //document.querySelector('.slider').style.transform = `translateX(-${currentIndex * 100}%)`;
//}

//optional: Auto-slide functionality
//setInterval(() => {
  //moveSlide(1);
//}, 5000);  // Change slide every 5 seconds


function showDetails(element) {
  const details = element.parentElement.querySelector('.details');
  details.style.display = 'block'; // Show the details section
  element.style.display = 'none'; // Hide the "Click to see more" text
}

// Function to close the image and overlay
function closeImage(element) {
  const galleryItem = element.closest('.gallery-item');
  galleryItem.style.display = 'none'; // Hide the whole image and its overlay
}


function toggleText(content) {
  const text = content.querySelector('.floating-text');
  // Toggle the class to show or hide the floating text
  content.classList.toggle('show-text');
}


//slider

// Auto-slider functionality with captions
const slider = document.querySelector('.slider');
const slides = document.querySelectorAll('.slide');
let currentIndex = 0;
let autoSlideInterval;

// Update slider position
function updateSliderPosition() {
    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
}

// Go to the next slide
function nextSlide() {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSliderPosition();
}

// Go to the previous slide
function prevSlide() {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSliderPosition();
}

// Scroll to the top
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Start the automatic slider
function startAutoSlide() {
    autoSlideInterval = setInterval(nextSlide, 3000); // Change slide every 3 seconds
}

// Pause auto-slide on button hover
function pauseAutoSlide() {
    clearInterval(autoSlideInterval);
}

// Restart auto-slide when hover ends
function resumeAutoSlide() {
    startAutoSlide();
}

// Event listeners for pausing auto-slide on navigation button hover
document.querySelector('.prev').addEventListener('mouseenter', pauseAutoSlide);
document.querySelector('.next').addEventListener('mouseenter', pauseAutoSlide);
document.querySelector('.prev').addEventListener('mouseleave', resumeAutoSlide);
document.querySelector('.next').addEventListener('mouseleave', resumeAutoSlide);

// Start auto-slide on page load
startAutoSlide();


