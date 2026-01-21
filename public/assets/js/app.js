function csrf() {
  return $('input[name=csrf]').val();
}

/* Step 1 gating */
$('#followed, #liked').on('change', function () {
  const ready =
    $('#followed').is(':checked') &&
    $('#liked').is(':checked');

  $('#to-user').prop('disabled', !ready);
});

/* Go to step 2 */
$('#to-user').on('click', function () {
  $('#step-tasks').hide();
  $('#step-user').show();
});

/* Submit username */
$('#submit-user').on('click', function () {
  const username = $('#username').val().trim();

  if (username.length < 2) {
    alert('Enter a valid username');
    return;
  }

  $.post('/submit-user.php', {
    username,
    csrf: csrf()
  }).done(() => {
    $('#step-user').hide();
    $('#step-wallet').show();
  }).fail(r => {
    alert(r.responseText);
  });
});

/* Submit wallet */
$('#submit-wallet').on('click', function () {
  const wallet = $('#wallet').val().trim();

  if (!wallet.startsWith('0x')) {
    alert('Invalid wallet');
    return;
  }

  $.post('/submit-wallet.php', {
    wallet,
    fingerprint: getFingerprint(),
    csrf: csrf()
  }).done(() => {
    $('#step-wallet').hide();
    $('#step-success').show();
  }).fail(r => {
    alert(r.responseText);
  });
});
