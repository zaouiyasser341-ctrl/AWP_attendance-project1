//zaoui yasser
var emailOk = true;
function checkEmail() {
  var email = document.getElementById("email").value;
  if (email == "") { return; }
  var xhrequest = getXMLHttpRequest();
  xhrequest.onreadystatechange = function () {
    if (xhrequest.readyState == 4 && xhrequest.status == 200) {
      var answer = xhrequest.responseText;
      document.getElementById("emailMessage").innerHTML = answer;
      emailOk = (answer.indexOf("available") !== -1);
    }
  };
  xhrequest.open("GET", "check_email.php?email=" + encodeURIComponent(email), true);
  xhrequest.send(null);
}