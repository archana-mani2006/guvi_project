$(document).ready(function () {
    var token  = localStorage.getItem('session_token');
    var userId = localStorage.getItem('user_id');

    if (!token || !userId) {
        window.location.href = 'login.html';
        return;
    }

    $('#nav-username').text(localStorage.getItem('user_name') || '');
    $('#prof-name').val(localStorage.getItem('user_name')  || '');
    $('#prof-email').val(localStorage.getItem('user_email') || '');

    // Load profile from MongoDB
    $.ajax({
        url: 'php/profile.php',
        type: 'GET',
        data: { user_id: userId },
        success: function (res) {
            var data = (typeof res === 'object') ? res : JSON.parse(res);
            if (data.status === 'success' && data.profile) {
                var p = data.profile;
                $('#prof-age').val(p.age     || '');
                $('#prof-dob').val(p.dob     || '');
                $('#prof-contact').val(p.contact || '');
                $('#prof-city').val(p.city   || '');
                $('#prof-bio').val(p.bio     || '');
            }
        }
    });

    // Update profile
    $('#update-btn').on('click', function () {
        $.ajax({
            url: 'php/profile.php',
            type: 'POST',
            data: {
                user_id: userId,
                age:     $('#prof-age').val(),
                dob:     $('#prof-dob').val(),
                contact: $('#prof-contact').val(),
                city:    $('#prof-city').val(),
                bio:     $('#prof-bio').val()
            },
            success: function (res) {
                var data = (typeof res === 'object') ? res : JSON.parse(res);
                if (data.status === 'success') {
                    alert('Profile updated successfully!');
                }
            }
        });
    });

    // Logout
    $('#logout-btn').on('click', function () {
        $.ajax({
            url: 'php/logout.php',
            type: 'POST',
            data: { token: token },
            complete: function () {
                localStorage.clear();
                window.location.href = 'login.html';
            }
        });
    });
});