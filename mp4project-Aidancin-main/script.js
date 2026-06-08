function validateForm() {
  let username = document.getElementById("username").value.trim();
  let email = document.getElementById("email").value.trim();
  let phone = document.getElementById("phone").value.trim();
  let password = document.getElementById("password").value;
  let confirmPassword = document.getElementById("confirm-password").value;

  let NJAreaCodes = ["201", "551", "609", "732", "848", "856", "862", "908", "973"];
  let isValid = true;

  // Username
  if (username.length < 3) {
    alert("Username must be at least 3 characters.");
    isValid = false;
  }

  // Email
  if (!email.match(/^([a-zA-Z0-9._-]+)@([a-zA-Z-]+\.)+[a-zA-Z]{2,}$/)) {
    alert("Please enter a valid email address.");
    isValid = false;
  }

  // Phone
  if (!phone.match(/^\d{3}-\d{3}-\d{4}$/)) {
    alert("Phone must be in format 123-456-7890.");
    isValid = false;
  } else {
    let areaCode = phone.substring(0, 3);
    if (!NJAreaCodes.includes(areaCode)) {
      alert("Phone number must have a NJ area code.");
      isValid = false;
    }
  }

  // Password
  let passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
  if (!password.match(passwordRegex)) {
    alert("Password must be at least 8 characters and include uppercase, lowercase, number, and special character.");
    isValid = false;
  }

  // Confirm Password
  if (password !== confirmPassword) {
    alert("Passwords do not match.");
    isValid = false;
  }

  return isValid;
}
