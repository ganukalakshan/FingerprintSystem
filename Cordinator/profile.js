function openEditForm() {
  const editForm = document.getElementById("editForm");
  editForm.style.display = "block";

  // Fill the form fields with current profile data
  document.getElementById("name").value = "Hashini Dulanga";
  document.getElementById("phone").value = "0761234567";
  document.getElementById("email").value = "abcd@gmail.com";
  document.getElementById("address").value = "35/2, Nugegoda";
  document.getElementById("bio").value ="Empathetic counselor dedicated to guiding clients through challenges. Creates a safe, non-judgmental space. Offers practical insights and empowering strategies for personal growth. Committed to continuous learning.";
}

function closeEditForm() {
  const editForm = document.getElementById("editForm");
  editForm.style.display = "none";
}

function saveProfileData() {
  const name = document.getElementById("name").value;
  const phone = document.getElementById("phone").value;
  const email = document.getElementById("email").value;
  const address = document.getElementById("address").value;
  const bio = document.getElementById("bio").value;

  // Update the profile data here (e.g., send data to the server)

  // Close the form
  closeEditForm();
}

function changeProfilePhoto() {
  // Implement the logic to change the profile photo here
  alert("You can implement the logic to change the profile photo here.");
}