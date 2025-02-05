// session_list.js
document.addEventListener("DOMContentLoaded", function() {
    const sessionListDiv = document.getElementById("sessionList");

    // Fetch and display session data
    fetch("get_sessions1.php")
        .then(response => response.json())
        .then(data => {
            data.forEach(session => {
                const sessionDiv = document.createElement("div");
                sessionDiv.textContent = `Session Number: ${session.session_number}, Date: ${session.date}, Time: ${session.time}, Module: ${session.module_name}, Lecturer: ${session.lecturer_name}`;
                sessionListDiv.appendChild(sessionDiv);
            });
        });
});
