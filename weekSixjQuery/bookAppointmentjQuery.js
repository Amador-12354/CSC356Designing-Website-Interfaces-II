$(function () {
  // Closed on weekends: clear the date and explain why
  $('#date').on('change', function () {
    const day = new Date(this.value + 'T12:00').getDay(); // 0 = Sunday, 6 = Saturday
    const weekend = day === 0 || day === 6;
    if (weekend) this.value = '';
    $('#message').text(weekend ? 'We are closed on weekends. Please pick a weekday.' : '');
  });
 
  // Send the form without reloading the page
  $('#bookingForm').on('submit', function (e) {
    e.preventDefault();
    const $button = $(this).find('button').prop('disabled', true); // stops double clicks
 
    $.post(window.location.href, $(this).serialize())
      .done(function (reply) {
        if (reply === 'success') {
          $('#bookingForm').slideUp();
          $('#message').text("You're booked! We look forward to seeing you.");
        } else {
          $('#message').text(reply);
        }
      })
      .fail(function () {
        $('#message').text('Something went wrong. Please try again.');
      })
      .always(function () {
        $button.prop('disabled', false);
      });
  });
});