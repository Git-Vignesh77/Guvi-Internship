$(function () {
  $("#registerForm").on("submit", function (e) {
    e.preventDefault();
    const payload = {
      name: $("#name").val().trim(),
      email: $("#email").val().trim(),
      password: $("#password").val()
    };

    $.ajax({
      url: "../backend/register.php",
      method: "POST",
      dataType: "json",
      data: payload,
      success(res) {
        if (res.status === "success") {
          alert("Registration successful. Please login.");
          window.location.href = "index.html";
        } else {
          alert(res.message || "Registration failed");
        }
      },
      error() { alert("Network/server error"); }
    });
  });
});
