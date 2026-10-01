const loginForm = document.getElementById("loginForm");
const errorMessage = document.getElementById("error-message");
const usernameField = document.getElementById("username");
const passwordField = document.getElementById("password");

function showError(message) {
  errorMessage.textContent = message;
  errorMessage.hidden = false;
}

loginForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  const username = usernameField.value.trim();
  const password = passwordField.value.trim();

  if (!username || !password) {
    showError("Enter your username and password.");
    return;
  }

  try {
    const response = await fetch("../../authenticate.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
      body: new URLSearchParams({ username, password }),
      credentials: "omit",
    });
    const result = await response.json();

    if (response.ok && result.success) {
      passwordField.value = "";
      errorMessage.hidden = true;
      window.location.href = "dashboard.php";
      return;
    }

    showError(result.message || "The username or password is incorrect.");
  } catch {
    showError("Login failed. Please try again.");
  }
});