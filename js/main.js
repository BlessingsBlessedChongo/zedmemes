$(document).ready(function () {
  // Default load: trending
  loadMemes("trending");

  function loadMemes(type) {
    const targetSection = type === "trending" ? "#section-trending" : "#section-fresh";
    const url = `php/memes/fetch_${type}.php`;

    $.get(url, function (data) {
      $(targetSection).html(data);
    });
  }

  // Tab switching
  $(".tab-btn").click(function () {
    const tab = $(this).data("tab");

    $(".tab-btn").removeClass("active-tab").addClass("bg-gray-300");
    $(this).addClass("active-tab").removeClass("bg-gray-300");

    $("section[id^='section-']").addClass("hidden");
    $(`#section-${tab}`).removeClass("hidden");

    loadMemes(tab);
  });

  // LOGIN
  $("#loginForm").submit(function (e) {
    e.preventDefault();
    $.post("php/auth/login.php", $(this).serialize(), function (res) {
      if (res.success) {
        location.reload();
      } else {
        alert(res.message);
      }
    }, "json");
  });

  // REGISTER
  $("#registerForm").submit(function (e) {
    e.preventDefault();
    $.post("php/auth/register.php", $(this).serialize(), function (res) {
      if (res.success) {
        location.reload();
      } else {
        alert(res.message);
      }
    }, "json");
  });

  // UPLOAD
  $("#uploadForm").submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
      url: "php/memes/upload.php",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      dataType: "json",
      success: function (res) {
        if (res.success) {
          $("#uploadModal").addClass("hidden");
          $("#uploadForm")[0].reset();
          loadMemes("fresh");
        } else {
