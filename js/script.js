$(document).ready(function () {
  $(".third-button").on("click", function () {
    $(".animated-icon3").toggleClass("open");
  });

  // Enable Bootstrap dropdowns
  $('.dropdown-toggle').dropdown();
});
