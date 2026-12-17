// This function helps validate the login for the employee login
function validateLogin() {
  const password = document.getElementById("pwd").value;
  const nonSpaceLength = password.replace(/\s/g, "").length;
  const error = document.getElementById("error");

  if (nonSpaceLength <= 8) {
    error.textContent =
      "Password must be more than 8 characters, excluding spaces.";
    return false;
  }

  return true;
}