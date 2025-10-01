$(function () {
  const token = localStorage.getItem("auth_token");
  if (!token) {
    window.location.href = "index.html";
    return;
  }

  // Fetch profile from backend (validated via Redis token)
  function fetchProfile() {
    $.ajax({
      url: "../backend/profile.php",
      method: "GET",
      dataType: "json",
      headers: { "X-Auth-Token": token },
      success(res) {
        if (res.status === "success") {
          $("#name").val(res.data.name || "");
          $("#email").val(res.data.email || "");
          $("#age").val(res.data.profile?.age || "");
          $("#dob").val(res.data.profile?.dob || "");
          $("#contact").val(res.data.profile?.contact || "");
        } else {
          // invalid token / session expired
          localStorage.removeItem("auth_token");
          window.location.href = "index.html";
        }
      },
      error() {
        alert("Failed to fetch profile");
      }
    });
  }

  fetchProfile();

  $("#profileForm").on("submit", function (e) {
    e.preventDefault();
    const payload = {
      name: $("#name").val().trim(),
      age: $("#age").val(),
      dob: $("#dob").val(),
      contact: $("#contact").val()
    };

    $.ajax({
      url: "../backend/profile.php",
      method: "POST",
      dataType: "json",
      headers: { "X-Auth-Token": token },
      data: payload,
      success(res) {
        if (res.status === "success") {
          $("#saveStatus").text("Saved ✓").css("color", "green");
          setTimeout(() => $("#saveStatus").text(""), 2000);
        } else {
          $("#saveStatus").text("Failed").css("color", "red");
        }
      },
      error() {
        $("#saveStatus").text("Network error").css("color", "red");
      }
    });
  });

  $("#logoutBtn").on("click", function () {
    $.ajax({
      url: "../backend/logout.php",
      method: "POST",
      dataType: "json",
      headers: { "X-Auth-Token": token },
      success(res) {
        localStorage.removeItem("auth_token");
        window.location.href = "index.html";
      },
      error() {
        localStorage.removeItem("auth_token");
        window.location.href = "index.html";
      }
    });
  });
});
