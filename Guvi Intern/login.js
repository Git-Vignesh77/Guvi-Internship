$(function () {
  $("#loginForm").on("submit", function (e) {
    e.preventDefault();
    const payload = {
      email: $("#email").val().trim(),
      password: $("#password").val()
    };

    $.ajax({
      url: "../backend/login.php",
      method: "POST",
      dataType: "json",
      data: payload,
      success(res) {
        if (res.status === "success" && res.token) {
          // Save session token in localStorage (client-side). Backend stores token in Redis.
          localStorage.setItem("auth_token", res.token);
          window.location.href = "profile.html";
        } else {
          alert(res.message || "Login failed");
        }
      },
      error() { alert("Network/server error"); }
    });
  });
});
