//zaoui yasser
function saveCheckbox(box, field) {
  var row       = $(box).closest("tr");                   
  var studentId = row.data("student");                      
  var sessionId = $("#attendance").data("session");        
  var value     = box.checked ? 1 : 0;

  $("#status").text("Saving...");

  $.ajax({
    url: "save_attendance.php",
    method: "POST",
    data: {
      session_id: sessionId,
      student_id: studentId,
      field: field,
      value: value
    },
    success: function (response) {
      $("#status").text(response);                        
    },
    error: function () {
      $("#status").text("Error: could not save.");
    }
  });
}