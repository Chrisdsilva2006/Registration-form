// ===== Client-side validation using jQuery =====
$(document).ready(function () {

  function showError(id, msg) {
    $("#" + id).addClass("invalid").removeClass("valid")
      .siblings(".error").text(msg);
  }
  function clearError(id) {
    $("#" + id).removeClass("invalid").addClass("valid")
      .siblings(".error").text("");
  }

  // Allow only digits in phone field
  $("#phone").on("input", function () {
    $(this).val($(this).val().replace(/[^0-9]/g, ""));
  });

  $("#regForm").on("submit", function (e) {
    var ok = true;

    // Names: letters, spaces and ' only
    var nameRe = /^[A-Za-z' ]{2,}$/;
    ["fname", "lname"].forEach(function (id) {
      if (!nameRe.test($("#" + id).val().trim())) {
        showError(id, "Enter a valid name (letters only, min 2)");
        ok = false;
      } else clearError(id);
    });

    // Email
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRe.test($("#email").val().trim())) {
      showError("email", "Enter a valid email address"); ok = false;
    } else clearError("email");

    // Phone: 10 digits starting with 6-9
    if (!/^[6-9][0-9]{9}$/.test($("#phone").val())) {
      showError("phone", "Enter a valid 10-digit mobile number"); ok = false;
    } else clearError("phone");

    // DOB
    if ($("#dob").val() === "") {
      showError("dob", "Select your date of birth"); ok = false;
    } else clearError("dob");

    // Gender
    if (!$("input[name=gender]:checked").val()) {
      $("#genderError").text("Select your gender"); ok = false;
    } else $("#genderError").text("");

    // Course & semester
    ["course", "semester"].forEach(function (id) {
      if ($("#" + id).val() === "") {
        showError(id, "Please select an option"); ok = false;
      } else clearError(id);
    });

    // Address
    if ($("#address").val().trim().length < 10) {
      showError("address", "Address must be at least 10 characters"); ok = false;
    } else clearError("address");

    // Terms
    if (!$("#terms").is(":checked")) {
      $("#termsError").text("You must confirm your details"); ok = false;
    } else $("#termsError").text("");

    if (!ok) {
      e.preventDefault();          // stop form from submitting
      $(".form-box").fadeTo(100, 0.6).fadeTo(100, 1);  // small shake/flash effect
    }
  });

  // Clear colours when form is reset
  $("button[type=reset]").click(function () {
    $(".invalid, .valid").removeClass("invalid valid");
    $(".error").text("");
  });
});
