$(document).ready(function () {
    $('#registerBtn').on('click', function (e) {
        e.preventDefault(); // This is the most important line!

        var name     = $('#name').val().trim();
        var email    = $('#email').val().trim();
        var password = $('#password').val().trim();

        if (!name || !email || !password) {
            $('#msg').html('<div class="alert alert-warning">All fields are required.</div>');
            return;
        }

        $.ajax({
            url: 'php/register.php',
            type: 'POST',
            data: { name: name, email: email, password: password },
            success: function (res) {
                // If the response is already an object, use it; otherwise parse it
                var data = (typeof res === 'object') ? res : JSON.parse(res);
                
                if (data.status === 'success') {
                    $('#msg').html('<div class="alert alert-success">' + data.message + '</div>');
                    setTimeout(function () { window.location.href = 'login.html'; }, 2000);
                } else {
                    $('#msg').html('<div class="alert alert-danger">' + data.message + '</div>');
                }
            },
            error: function (xhr) {
                // Look here if it still says "Server Error"
                console.error(xhr.responseText);
                $('#msg').html('<div class="alert alert-danger">Server error. Check console for details.</div>');
            }
        });
    });
});