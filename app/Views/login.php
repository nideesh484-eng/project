<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light p-4">

<div class="container" style="max-width: 400px;">
  <h3 class="text-center mb-4">Login</h3>

  <form id="loginForm" autocomplete="off" novalidate>
    <div class="mb-3">
      <label for="email" class="form-label fw-bold">Email <span class="text-danger">*</span></label>
      <input type="text" name="email" id="email" class="form-control" placeholder="Enter email">
    </div>

    <div class="mb-3">
      <label for="password" class="form-label fw-bold">Password <span class="text-danger">*</span></label>
      <input type="password" name="password" id="password" class="form-control" placeholder="Enter password">
    </div>

    <div class="text-center">
      <button type="submit" class="btn btn-primary w-100">Login</button>
    </div>
  </form>

  <div id="errorMsg" class="mt-3 text-danger text-center fw-bold"></div>
</div>

<script>
$(function() {
  $.validator.addMethod("emailonly", function(value,element){
    return this.optional(element)|| /^[\w]+@[gmail|yahoo|outlook]+\.[a-z]{2,}$/.test(value);
  }, "Please enter a valid email adddress.");
  $.validator.addMethod("passwordd", function(value,element){
    return this.optional(element)||  /^[0-9]{4}$/.test(value);
  }, "Password must be at 4 characters long.");
  $('#loginForm').validate({
    rules: {
      email: {
        required: true,
        emailonly: true
      },
      password: {
        required: true,
        passwordd:true
      }
    },
    messages: {
      email: {
        required: 'Please enter your email address',
        email: 'Enter a valid email format'
      },
      password: {
        required: 'Please enter your password',
       
      }
    },
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function(element) {
      $(element).addClass('is-invalid').removeClass('is-valid');
    },
    unhighlight: function(element) {
      $(element).removeClass('is-invalid').addClass('is-valid');
    },
    errorPlacement: function(error, element) {
      error.insertAfter(element);
    },
    submitHandler: function(form) {
      $.ajax({
        url: "<?= base_url('login/checkLogin') ?>",
        type: "POST",
        data: $(form).serialize(),
        dataType: "json",
        success: function(response) {
          if (response.status === 'success') {
            window.location.href = "<?= base_url('dashboard') ?>";
          } else {
            $("#errorMsg").text(response.message);
          }
        },
        error: function(xhr) {
          console.error(xhr.responseText);
          $("#errorMsg").text("An error occurred while logging in.");
        }
      });
      return false;
    }
  });
});
</script>

</body>
</html>
