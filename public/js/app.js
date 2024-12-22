/* Navbar -> fixed on top */
document.addEventListener("DOMContentLoaded", function () {
  const navbar = document.querySelector(".header");
  const content = document.querySelector("#content");
  const footer = document.querySelector(".footer");

  const hamburgerMenu = document.getElementById('hamburger-menu');
  const headerContent = document.getElementById('header-content');
  const footerContent = document.getElementById('footer-content');

  function adjustLayout() {
      if (navbar && content && footer) {
          const navbarHeight = navbar.offsetHeight;
          const footerHeight = footer.offsetHeight;

          if (navbarHeight < 155 && navbarHeight != 0) {
            content.style.paddingTop = navbarHeight - 5 + "px";
            content.style.paddingBottom = footerHeight - 10 + "px";
          } else if (headerContent.classList.contains('active')) {
            content.style.paddingTop = 300 + "px";
            content.style.paddingBottom = 40 + "px";
          } else {
            content.style.paddingTop = 5 + "px";
            content.style.paddingBottom = 5 + "px";
          }
      } else {
          console.error("Navbar or Content not found.");
      }
  }

  adjustLayout();
  window.addEventListener('resize', adjustLayout);

  hamburgerMenu.addEventListener('click', () => {
    headerContent.classList.toggle('active');
    footerContent.classList.toggle('active');
    adjustLayout();
  });
});

/* Notifications */
function encodeForAjax(data) {
    if (data == null) return null;
    return Object.keys(data).map(function(k){
      return encodeURIComponent(k) + '=' + encodeURIComponent(data[k])
    }).join('&');
}

function sendAjaxRequest(method, url, data) {
    let request = new XMLHttpRequest();
    request.open(method, url, true);
    request.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
    request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    request.send(encodeForAjax(data));
}
function notification(id, data) {
    const button = document.querySelector("#post" + id + " button");
    if (button.className === "not-clicked") {
        button.className = "clicked";
        button.innerHTML = "Liked";
        sendAjaxRequest('post', '../notification/event', {data: data});
    }
}

Pusher.logToConsole = true;
const pusher = new Pusher(pusherAppKey, {
    cluster: pusherCluster,
    encrypted: true
});

const channel = pusher.subscribe('user.' + userId);
channel.bind('notification-event', function(data) {
    const notification = document.getElementById('notification');
    const closeButton = document.getElementById('closeButton');
    const notificationText = document.getElementById('notificationText');
    notificationText.textContent = data.message;
    notification.classList.add('show');
    closeButton.addEventListener('click', function() {
        notification.classList.remove('show');
    });
    setTimeout(function() {
        notification.classList.remove('show');
    }, 12000); 
});