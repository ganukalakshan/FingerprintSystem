// script.js

function editRow(button) {
    var row = button.parentNode.parentNode;
    var cells = row.getElementsByTagName('td');
    
    // Get the values from the row
    var sessionNumber = cells[0].innerText;
    var date = cells[1].innerText;
    var time = cells[2].innerText;
    var sessionName = cells[3].innerText;
    var lectureName = cells[4].innerText;
    var lectureID = cells[5].innerText;

    // Set the values in the form
    document.getElementById('sessionNumber').value = sessionNumber;
    document.getElementById('date').value = date;
    document.getElementById('time').value = time;
    document.getElementById('sessionName').value = sessionName;
    document.getElementById('lectureName').value = lectureName;
    document.getElementById('lectureID').value = lectureID;

    // Remove the row from the table
    row.parentNode.removeChild(row);
}

function deleteRow(button) {
    var row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
}
