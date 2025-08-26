document.getElementById("loginForm").addEventListener("submit", (e) => {
  e.preventDefault();
  localStorage.setItem(AUTH_KEY, "authenticated");
  const email = document.getElementById("loginEmail").value;
  const p = JSON.parse(localStorage.getItem(PROFILE_KEY) || "{}");
  if (!p.email) {
    p.email = email;
    localStorage.setItem(PROFILE_KEY, JSON.stringify(p));
  }

  location.href = "dashboard.php";
});
