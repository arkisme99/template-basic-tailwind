function loadProfile() {
  const p = JSON.parse(localStorage.getItem(PROFILE_KEY) || "{}");
  const name = p.name || "Ark Coding";
  const username = p.username || "arkcoding";
  const email = p.email || "you@mail.com";
  console.log(name + " " + username + " " + email);
//   document.getElementById("displayName").textContent = name;
  document.getElementById("profileName").textContent = name;
  document.getElementById("profileEmail").textContent = email;
  document.getElementById("avatarInitials").textContent =
    initialsFromName(name);
  document.getElementById("pfName").value = name;
  document.getElementById("pfUsername").value = username;
  document.getElementById("pfEmail").value = email;
}

loadProfile();
