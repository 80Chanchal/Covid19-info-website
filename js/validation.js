function validateRegisterForm() {
  const email = document.getElementById('email').value;
  const password = document.getElementById('password').value;

  const emailRegex = /^[\w\-\.]+@([\w-]+\.)+[\w-]{2,4}$/;
  const passRegex = /^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/;

  if (!emailRegex.test(email)) {
    alert("Invalid email format!");
    return false;
  }
  if (!passRegex.test(password)) {
    alert("Password must have 8 characters, one uppercase and one number.");
    return false;
  }
  return true;
}
