$(function () {
  $('#regForm').submit(function (e) {
    var ok = true; $('.err').hide();
    function chk(c, id) { if (!c) { $('#e_' + id).show(); ok = false; } }
    chk(/^[A-Za-z ]+$/.test($('#name').val().trim()), 'name');
    chk(/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test($('#email').val().trim()), 'email');
    chk(/^[0-9]{10}$/.test($('#phone').val().trim()), 'phone');
    chk($('#dob').val() !== '', 'dob');
    chk($('#course').val() !== '', 'course');
    chk($('#address').val().trim() !== '', 'address');
    if (!ok) e.preventDefault();
  });
});
