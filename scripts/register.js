document.getElementById("registerForm").addEventListener("submit", (e) => {
  e.preventDefault();
  localStorage.setItem(AUTH_KEY, "authenticated");
  const name = document.getElementById("regName").value;
  const username = document.getElementById("regUsername").value;
  const email = document.getElementById("regEmail").value;
  const p = JSON.parse(localStorage.getItem(PROFILE_KEY) || "{}");
  if (!p.email) {
    p.name = name;
    p.username = username;
    p.email = email;
    localStorage.setItem(PROFILE_KEY, JSON.stringify(p));
  }

  location.href = "dashboard.php";
});
