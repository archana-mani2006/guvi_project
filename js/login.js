$(document).ready(function () {
    if (localStorage.getItem('session_token')) {
        window.location.href = 'profile.html';
    }

    $('#loginBtn').on('click', function (e) {
        e.preventDefault();

        var email    = $('#email').val().trim();
        var password = $('#password').val().trim();

        if (!email || !password) {
            $('#msg').html('<div class="alert alert-warning">All fields are required.</div>');
            return;
        }

        $.ajax({
            url: 'php/login.php',
            type: 'POST',
            data: { email: email, password: password },
            success: function (res) {
                var data = (typeof res === 'object') ? res : JSON.parse(res);

                if (data.status === 'success') {
                    localStorage.setItem('session_token', data.token);
                    localStorage.setItem('user_id',       data.user_id);
                    localStorage.setItem('user_name',     data.name);
                    localStorage.setItem('user_email',    data.email);

                    $('#msg').html('<div class="alert alert-success">Login successful! Redirecting...</div>');
                    setTimeout(function () { window.location.href = 'profile.html'; }, 1000);
                } else {
                    $('#msg').html('<div class="alert alert-danger">' + data.message + '</div>');
                }
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                $('#msg').html('<div class="alert alert-danger">Server error. Check console.</div>');
            }
        });
    });
});