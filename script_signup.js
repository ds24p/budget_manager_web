document.addEventListener("DOMContentLoaded", function () {
  const signUpForm = document.getElementById("signupForm");

  signUpForm.addEventListener("submit", function (event) {
    event.preventDefault();

    if (!signUpForm.checkValidity()) {
      signUpForm.classList.add("was-validated");
      return;
    }
    alert("Account created successfully!");
    window.location.href = "log_in.html";
  });
});
