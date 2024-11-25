/* Navbar -> fixed on top */
document.addEventListener("DOMContentLoaded", function () {
  const navbar = document.querySelector(".header");
  const content = document.querySelector("#content");
  const footer = document.querySelector(".footer");

  if (navbar && content && footer) {
      const navbarHeight = navbar.offsetHeight;
      content.style.paddingTop = navbarHeight + 20 + "px";

      const footerHeight = footer.offsetHeight;
      content.style.paddingBottom = footerHeight + "px";
  } else {
      console.error("Navbar or Content not found.");
  }
});