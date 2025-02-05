// session_form.js
document.addEventListener("DOMContentLoaded", function() {
    // Fetch and populate module dropdown
    const moduleSelect = document.getElementById("moduleSelect");
    fetch("get_modules.php")
        .then(response => response.json())
        .then(data => {
            data.forEach(module => {
                const option = document.createElement("option");
                option.value = module.module_id;
                option.textContent = module.module_name;
                moduleSelect.appendChild(option);
            });
        });

    // Fetch and populate lecturer dropdown
    const lecturerSelect = document.getElementById("lecturerSelect");
    fetch("get_lecturers.php")
        .then(response => response.json())
        .then(data => {
            data.forEach(lecturer => {
                const option = document.createElement("option");
                option.value = lecturer.lecture_id;
                option.textContent = lecturer.initial_with_name;
                lecturerSelect.appendChild(option);
            });
        });

    // Form submission handler
    const sessionForm = document.getElementById("sessionForm");
    sessionForm.addEventListener("submit", function(event) {
        event.preventDefault();

        const formData = new FormData(sessionForm);

        fetch("insert_session.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("Session data inserted successfully.");
                // You can choose to clear the form or perform other actions here
            } else {
                alert("An error occurred while inserting session data.");
            }
        })
        .catch(error => {
            console.error("Error inserting session data:", error);
            alert("An error occurred while inserting session data.");
        });
    });
});
