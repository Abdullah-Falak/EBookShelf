(function () {
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.site-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    var notices = {
        'login.html': {
            invalid: 'That email or password does not match an account.',
            registered: 'Account created. You can log in now.'
        },
        'signup.html': {
            invalid: 'Check your name and email, then try again.',
            short: 'Use a password of at least 6 characters.',
            exists: 'An account with that email already exists.'
        },
        'contact.html': {
            sent: 'Message received. We will reply within a day.',
            error: 'The message could not be saved. Check the fields and try again.'
        }
    };

    var page = window.location.pathname.split('/').pop() || 'index.html';
    var params = new URLSearchParams(window.location.search);
    var slot = document.getElementById('notice');
    var pageNotices = notices[page];

    if (slot && pageNotices) {
        var text = '';
        if (params.get('registered') === '1' && pageNotices.registered) {
            text = pageNotices.registered;
            slot.className = 'notice notice-ok';
        } else if (params.get('sent') === '1' && pageNotices.sent) {
            text = pageNotices.sent;
            slot.className = 'notice notice-ok';
        } else if (params.get('error') && pageNotices[params.get('error')]) {
            text = pageNotices[params.get('error')];
            slot.className = 'notice notice-bad';
        } else if (params.get('error') === '1' && pageNotices.error) {
            text = pageNotices.error;
            slot.className = 'notice notice-bad';
        }

        if (text) {
            slot.textContent = text;
            slot.hidden = false;
        }
    }

    var auth = document.getElementById('auth-buttons');
    if (!auth) {
        return;
    }

    fetch('php/session.php', { credentials: 'same-origin' })
        .then(function (response) { return response.json(); })
        .then(function (data) {
            if (!data || !data.ok || !data.name) {
                return;
            }
            auth.textContent = '';

            var chip = document.createElement('span');
            chip.className = 'user-chip';
            chip.textContent = data.name;

            var logout = document.createElement('a');
            logout.className = 'btn btn-login';
            logout.href = 'php/logout.php';
            logout.textContent = 'Log out';

            auth.appendChild(chip);
            auth.appendChild(logout);
        })
        .catch(function () {});
})();
