/* Navbar -> fixed on top */
document.addEventListener("DOMContentLoaded", function () {
  const navbar = document.querySelector(".header");
  const content = document.querySelector("#content");
  const footer = document.querySelector(".footer");

  function adjustLayout() {
      if (navbar && content && footer) {
          const navbarHeight = navbar.offsetHeight;
          const footerHeight = footer.offsetHeight;

          content.style.paddingTop = navbarHeight + 10 + "px";
          content.style.paddingBottom = footerHeight + "px";
      } else {
          console.error("Navbar or Content not found.");
      }
  }

  adjustLayout();
  window.addEventListener('resize', adjustLayout);
});


/* Tags */
document.addEventListener('DOMContentLoaded', () => {
    const tags = document.querySelectorAll('.tag');

    tags.forEach(tag => {
        const checkbox = tag.querySelector('input[type="checkbox"]');
        
        if (checkbox.checked) {
            tag.classList.add('selected');
        }

        tag.addEventListener('click', () => {
            checkbox.checked = !checkbox.checked;
            tag.classList.toggle('selected', checkbox.checked);
        });
    });
});