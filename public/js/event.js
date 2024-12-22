const is_logged_in = document.querySelector('#is-logged-in').textContent == "true";
const event_id = parseInt(document.querySelector('#event-id').textContent);
const is_admin = document.querySelector('#is-admin').textContent == "true";
const is_attendee = document.querySelector('#is-attendee').textContent == "true";
const is_host = document.querySelector('#is-host').textContent == "true";
const is_private = document.querySelector('#is-private').textContent == "true";
const is_old = document.querySelector('#is-old').textContent == "true";
const is_unlimited = document.querySelector('#is-unlimited').textContent == "true";
const is_free = document.querySelector('#is-free').textContent == "true";
const login_route = document.querySelector('#login-route').textContent;
const invite_send_route = document.querySelector('#invite-send-route').textContent;
const request_send_route = document.querySelector('#request-send-route').textContent;
const polls_answer_route = document.querySelector('#polls-answer-route').textContent;
const new_comment_route = document.querySelector('#new-comment-route').textContent;
const csrf_token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function buttonSwitch(button, message) {
    document.querySelector("#join-leave-event").textContent = button;
    var message_box = document.querySelector("#success-message");
    message_box.innerHTML = message;
    message_box.style.display = "flex";
    message_box.style.flexDirection = "column";
    
    setTimeout(function() {
        message_box.style.display = "none";
    }, 3000); 
}

async function handleInvite(e) {
    e.preventDefault();

    if (!is_logged_in) {
        // Redirect to login if not authenticated
        window.location.href = login_route;
        return;
    }

    const username = usernameField.value.trim();
    if (!username) {
        inviteMessage.textContent = 'Please enter a username.';
        inviteMessage.style.color = 'red';
        return;
    }

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch(invite_send_route, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                username: username,
                event_id: event_id,
            }),
        });

        const responseData = await response.json();
        if (responseData.status === "error") {
            inviteMessage.textContent = responseData.message;
            inviteMessage.style.color = 'red';
        } else if (responseData.status === "success") {
            inviteMessage.textContent = responseData.message;
            inviteMessage.style.color = 'green';
        }
    } catch (error) {
        inviteMessage.textContent = 'An error occurred. Please try again.';
        inviteMessage.style.color = 'red';
        console.error(error);
    }
}


async function handleRequest(e) {
    e.preventDefault();
    if (!is_logged_in) {
        // Redirect to login if not authenticated
        window.location.href = login_route;
        return;
    }

    try {
        const response = await fetch(request_send_route, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf_token,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                event_id: event_id,
            }),
        });

        const responseData = await response.json();
        console.log(responseData); 
        if (responseData.status === "error") {
            requestMessage.textContent = responseData.message;
            requestMessage.style.color = 'red';
        } else if (responseData.status === "success") {
            requestMessage.textContent = responseData.message;
            requestMessage.style.color = 'green';
        }
    } catch (error) {
        console.log(1); 
        requestMessage.textContent = 'An error occurred. Please try again.';
        requestMessage.style.color = 'red';
        console.error(error);
    }
}

async function handlePollAnswer(option) {
    const option_id = option.value;
    const response = await fetch(polls_answer_route, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrf_token,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            option_id: option_id,
        }),
    });

    const responseData = await response.json();
    if (responseData.status === 'success') {
        const poll = option.closest('.poll')
        const pollAnswers = poll.previousElementSibling;

        const optionDiv = pollAnswers.querySelector(`[option-id="${option_id}"]`);
        const progressBar = optionDiv.querySelector('.progress-bar');
        progressBar.style.width = `${responseData.percentage}%`;
        progressBar.setAttribute('aria-valuenow', responseData.percentage);
        progressBar.textContent = `${responseData.percentage}%`;
        const votes = optionDiv.querySelector('.total');
        votes.textContent = `${responseData.count} votes`;

        poll.style.display = 'none';
        pollAnswers.style.display = 'block';
    } else {
        alert('An error occurred. Please try again.');
    }
}

function editPress(id) {
    id = id.split("-");
    id = id[1];

    var edit_form = document.getElementById(('update-').concat(id));
    if (edit_form.style.display != "flex") edit_form.style.display = "flex";
    else edit_form.style.display = "none";

    var content = document.getElementById(('comment-content-').concat(id));
    
    if (content.style.display != "none") content.style.display = "none";
    else content.style.display = "block";

    edit_form.querySelector('textarea').focus();
}

window.onload = function() {
    var inviteSection = document.getElementById("inviteSection");
    const buf = 
        `<h2 class="mt-5"> Want to invite your friends? </h2>
        <div id="inviteField">
            <input type="text" id="usernameField" class="mt-3 mb-2" placeholder="Enter username">
            <p id="inviteMessage" class="mb-1"></p>
            <div class="d-flex justify-content-center mt-1">
                <button id="sendInviteButton" class="button" class="mt-3"> Invite </button>
            </div>
        </div>`;
    if ((is_logged_in && !is_admin) && ((is_attendee && !is_private) || is_host) && !is_old) { 
        inviteSection.innerHTML = buf; 
    }

    // See attendees list
    const list_attendees_container = document.getElementById("event-buttons");

    // Joining and leaving events javascript
    const isLimited = !is_unlimited;
    const button = document.getElementById("join-leave-event");
    if (button) {
        
        button.addEventListener("click", async function(e) {
            e.stopPropagation();
            e.preventDefault();

            let route = document.querySelector('#join-leave-event-form').action;
            let response;

            if (isLimited) {
                window.location.href = route; 
            } else {
                response = await fetch(route, {
                    method: "GET",
                    headers: {},
                });
            }
            
            const new_comment = document.querySelector("#new-comment-container");
            const comments = document.querySelector("#comments-container");
            const polls = document.getElementById("poll-container");
            const list_attendees_button = document.querySelector('#list-attendees-container');

            response = await response.json();

            if (response["error"] == undefined) {
                if (response['joined']) {
                    if (!is_private) {
                        inviteSection.innerHTML = buf; // if statement acts as a failsafe
                        const sendInviteButton = document.getElementById('sendInviteButton');
                        sendInviteButton.addEventListener('click', handleInvite)
                    }
                    list_attendees_button.style.display = 'block';
                    message = "<p style=\"color: green;\">You have successfully joined this event.</p>";
                    if (response['google'] == 'added_to_calendar') message += "<p style=\"color: green;\">We added this event to your Google Calendar.</p>";
                    buttonSwitch("Leave Event", message);
                    new_comment.style.display = "block";
                    comments.style.display = "block";
                    polls.style.display = "block";
                } else {
                    list_attendees_button.style.display = 'none';
                    inviteSection.innerHTML = ``;
                    message = "<p style=\"color: green;\">You have successfully left this event.</p>";
                    if (response['google'] == 'removed_from_calendar') message += "<p style=\"color: green;\">We removed this event from your Google Calendar.</p>";
                    else if (response['google'] == 'failed_to_remove_from_calendar') message += "<p style=\"color: red;\">Sorry. We couldn't remove this event from your Google Calendar. :(</p>";
                    buttonSwitch("Join Event", message);
                    new_comment.style.display = "none";
                    comments.style.display = "none";
                    polls.style.display = "none";

                    if (is_private) {
                        location.reload();
                    }
                }
            } else {
                alert(response["error"]);
                location.reload();
            }
        });
    }

    // Invites javascript
    const sendInviteButton = document.getElementById('sendInviteButton');
    const usernameField = document.getElementById('usernameField');
    const inviteMessage = document.getElementById('inviteMessage');

    // Send invite when clicking the button
    if (sendInviteButton) {
        sendInviteButton.addEventListener('click', handleInvite);
    }

    const sendRequestButton = document.getElementById('sendRequestButton');
    const requestMessage = document.getElementById('requestMessage');
    if (sendRequestButton) {
        sendRequestButton.addEventListener('click', handleRequest);
    }
    
    const pollOptions = document.querySelectorAll('.poll-option-button');
    pollOptions.forEach((option) => {
        option.addEventListener('click', () => {
            handlePollAnswer(option);
        });
    });

    var edits = document.querySelectorAll('.edit-comment-button');
    edits.forEach((edit) => {
        edit.addEventListener('click', () => {
            editPress(edit.id);
        });
    });

    var updates = document.querySelectorAll('.update-comment-button');
    updates.forEach((update) => {
        update.addEventListener('click', async function(e) {
            e.preventDefault();
            var id = update.id;
            id = id.split("-");
            id = id[2];

            var route = document.querySelector(('#update-route-').concat(id)).value;
            var new_comment = document.querySelector(('#new-comment-content-').concat(id)).value;
            var data = new URLSearchParams({ new_comment: new_comment,});
            var response = await fetch(route, {
                method: "PUT",
                headers: {
                    'X-CSRF-TOKEN': csrf_token,
                    'Content-Type':'application/x-www-form-urlencoded',
                },
                body: data,
            });
           
            response = await response.json();
            if (response['success']) {
                var edit_form = document.getElementById(('update-').concat(id));
                edit_form.style.display = "none";

                var content = document.getElementById(('comment-content-').concat(id));
                content.innerHTML = '<p class="comment-content lead ml-[50px]">' + new_comment + '</p>';
                content.style.display = "block";
            }
        });
    });

    var upvote_buttons = document.querySelectorAll('.upvote-button');
    upvote_buttons.forEach((upvote) => {
        upvote.addEventListener('click', async function(e) {
            e.preventDefault();
            var id = upvote.id;
            id = id.split("-");
            id = id[2];

            route = document.querySelector(('#route-').concat(id)).action;

            var response = await fetch(route, {
                method: "GET",
                headers: {},
            });

            response = await response.json();
            if (response['success']) {
                up = document.querySelector(('#upvote-button-').concat(id));
                down = document.querySelector(('#downvote-button-').concat(id));
                count = document.querySelector(('#vote-count-').concat(id));

                up.style.display = "none";
                down.style.display = "block";
                count.textContent = response['count'];
            }
        });
    });

    var downvote_buttons = document.querySelectorAll('.downvote-button');
    downvote_buttons.forEach((downvote) => {
        downvote.addEventListener('click', async function(e) {
            e.preventDefault();
            var id = downvote.id;
            id = id.split("-");
            id = id[2];

            route = document.querySelector(('#route-').concat(id)).action;

            var response = await fetch(route, {
                method: "GET",
                headers: {},
            });

            response = await response.json();
            if (response['success']) {
                up = document.querySelector(('#upvote-button-').concat(id));
                down = document.querySelector(('#downvote-button-').concat(id));
                count = document.querySelector(('#vote-count-').concat(id));

                up.style.display = "block";
                down.style.display = "none";
                count.textContent = response['count'];
            }
        });
    });

    var reply_buttons = document.querySelectorAll('.reply-comment-button');
    reply_buttons.forEach((reply_button) => {
        reply_button.addEventListener('click', () => {
            var id = reply_button.id;
            id = id.split("-");
            id = id[1];

            var route = document.querySelector(('#reply-route-').concat(id)).value;
            var form = document.querySelector('#new-comment-form');
            form.action = route;

            var comment = document.querySelector(('#comment-').concat(id));
            var username = comment.querySelector('.username');
            document.querySelector('#new-comment-title').textContent = ("Replying to ").concat(username.textContent);

            var new_comment_button = document.querySelector('#new-comment-button');
            new_comment_button.style.display = 'block';

            document.querySelector('#comment').focus();
        })
    })

    if (document.getElementById('add-option') != null) {
    document.getElementById('add-option').addEventListener('click', function() {
        const optionsSection = document.getElementById('options-section');
        const inputGroup = document.createElement('div');
        inputGroup.className = 'input-group mb-2';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'options[]';
        input.placeholder = `Add`;
        input.className = 'form-control';
        input.required = true;

        inputGroup.appendChild(input);
        optionsSection.insertBefore(inputGroup, document.getElementById('poll-buttons'));

        if (optionsSection.children.length - 2 > 2) {
            document.getElementById('remove-option').style.display = 'block';
        }
        if (optionsSection.children.length - 2 >= 6) {
            document.getElementById('add-option').style.display = 'none';
        }
    });
    }

    if (document.getElementById('remove-option') != null) {
        document.getElementById('remove-option').addEventListener('click', function() {
            const optionsSection = document.getElementById('options-section');

            if (optionsSection.children.length - 2 <= 2) {
                return;
            }
            optionsSection.removeChild(optionsSection.children[optionsSection.children.length - 3]);

            if (optionsSection.children.length - 2 <= 2) {
                document.getElementById('remove-option').style.display = 'none';
            }
            if (optionsSection.children.length - 2 < 6) {
                document.getElementById('add-option').style.display = 'block';
            }
        });
    }

    var new_comment_button = document.querySelector('#new-comment-button');
    new_comment_button.addEventListener('click', () => {
        var form = document.querySelector('#new-comment-form');
        form.action = new_comment_route;

        document.querySelector('#new-comment-title').textContent = "";
        new_comment_button.style.display = 'none';

        document.querySelector('#comment').focus();
    });
}
