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
    }, 6000); 
});
