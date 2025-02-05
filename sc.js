function toggleRoleFields() {
  const roleSelect = document.getElementById("role");
  const lectureFields = document.getElementById("lectureFields");
  const coordinatorFields = document.getElementById("coordinatorFields");

  if (roleSelect.value === "lecture") {
      lectureFields.style.display = "block";
      coordinatorFields.style.display = "none";
  } else if (roleSelect.value === "coordinator") {
      lectureFields.style.display = "none";
      coordinatorFields.style.display = "block";
  } else {
      lectureFields.style.display = "none";
      coordinatorFields.style.display = "none";
  }
}

document.getElementById("registrationForm").addEventListener("submit", function (event) {
  event.preventDefault();

  const name = document.getElementById("name").value;
  const role = document.getElementById("role").value;
  const lectureId = document.getElementById("lectureId").value;
  const coordinatorId = document.getElementById("coordinatorId").value;

  // Here, you can use the values to submit the form to the server or perform other actions
  // For this example, we'll just log the values in the console.
  console.log("Name:", name);
  console.log("Role:", role);
  console.log("Lecture ID:", lectureId);
  console.log("Coordinator ID:", coordinatorId);

  // You can then submit the data to the server using AJAX or any other method.
  // For simplicity, we're not showing the server submission in this example.
});
