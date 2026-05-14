$(function () {
  $("#loginForm").on("submit", function (e) {
    e.preventDefault(); // Prevent default submission
    var formData = $(this).serialize();
  
    // Reset alert
    $("#alert-box")
      .removeClass("alert-success alert-danger")
      .addClass("d-none")
      .text("");
  
    $.ajax({
        url: "includes/queries/q_login.php",               
      type: "POST",
      data: formData,
      dataType: "json",
    })
      .done(function (response) {
        console.log(response);
        if (response.status === "success") {
          // ✅ Store user info in localStorage
          localStorage.setItem("user", JSON.stringify(response.data));
  
          $("#alert-box")
            .removeClass("d-none alert-danger")
            .addClass("alert-success")
            .text("Login successful! Welcome " + response.data.display_name);
  
          setTimeout(function () {
            window.location.replace("structure.php?page=shop");

          }, 1500);
        } else if (response.status === "error") {
          $("#alert-box")
            .removeClass("d-none alert-success")
            .addClass("alert-danger")
            .text(response.message);
  
          if (
            response.message === "You need to register first before proceeding."
          ) {
            $("#register-footer").fadeIn(); // Show if match
            const data = response.data;
            // You can optionally prefill the registration form here
          } else {
            $("#register-footer").hide(); // Optional fallback
          }
        } else {
          $("#alert-box")
            .removeClass("d-none alert-success")
            .addClass("alert-danger")
            .text("Unexpected response received.");
        }
      })
      .fail(function (xhr, status, error) {
        var errorMsg = xhr.status + ": " + xhr.statusText;
        $("#alert-box")
          .removeClass("d-none alert-success")
          .addClass("alert-danger")
          .text("AJAX error. Details: " + errorMsg);
        console.log("XHR:", xhr);
        console.log("Status:", status);
        console.log("Error:", error);
      });
  });
  



   // Toggle visibility
   $(document).ready(function () {
    $("#show-register").on("click", function (e) {
        e.preventDefault();
        $("#login-container").hide();
        $("#register-container").fadeIn();
    });

    $("#show-login").on("click", function (e) {
        e.preventDefault();
        $("#register-container").hide();
        $("#login-container").fadeIn();
    });
});
});
