let slides = document.querySelectorAll(".slide");

let index = 0;

function showSlides() {
  slides.forEach((slide) => (slide.style.opacity = 0));

  slides[index].style.opacity = 1;

  index++;

  if (index == slides.length) {
    index = 0;
  }
}

setInterval(showSlides, 3000);

showSlides();
