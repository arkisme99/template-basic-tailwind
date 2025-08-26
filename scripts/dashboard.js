function loadProfile() {
  const p = JSON.parse(localStorage.getItem(PROFILE_KEY) || "{}");
  const name = p.name || "Ark Coding";
  
  document.getElementById("displayName").textContent = name;
}

loadProfile();
