const navbar = document.querySelector(".site-header");
const topHeader = document.querySelector(".top-header");
const trigger = document.querySelector(".nav-trigger");
const cover = document.querySelector(".cover");
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) {
        navbar.classList.add("fixed-header");
        // topHeader.style.display = "none";
        cover.style.Height = "100vh";

      } else {
        navbar.classList.remove("fixed-header");
        topHeader.style.display = "block";
        cover.style.marginTop = "0";
      }
    });
  },
  { threshold: 0 } // triggers as soon as element leaves the viewport
);

observer.observe(trigger);
