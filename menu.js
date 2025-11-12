  let openMenuBtn = document.querySelector(".openMenu");
  let closeMenuBtn = document.querySelector(".closeMenu");
  let mobileMenu = document.querySelector(".mobileMenu");
  let overlay = document.querySelector(".overlay");

  openMenuBtn.addEventListener("click", () => {
    mobileMenu.classList.add("active");
    overlay.classList.add("active");
    document.body.style.overflow = "hidden";
  });

  closeMenuBtn.addEventListener("click", () => {
    mobileMenu.classList.remove("active");
    overlay.classList.remove("active");
    document.body.style.overflow = "auto";
  });

  overlay.addEventListener("click", () => {
    mobileMenu.classList.remove("active");
    overlay.classList.remove("active");
    document.body.style.overflow = "auto";
  });