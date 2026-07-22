// variables
const userName = document.getElementById("username");
const userLastname = document.getElementById("userlastname");
const form = document.getElementById("form");
const userInfo = {
  name: "",
  lastName: "",
};
let personList = [];

// eventos
userName.addEventListener("input", atraparUsername);
userLastname.addEventListener("input", atraparUserLastname);
form.addEventListener("submit", enviarFormulario);

// funciones
function atraparUsername(event) {
  // console.log(event.target.value);
  userInfo.name = event.target.value;
  // console.log(userInfo);
}

function atraparUserLastname(event) {
  // console.log(event.target.value);
  userInfo.lastName = event.target.value;
  // console.log(userInfo);
}

function enviarFormulario(event) {
  event.preventDefault();
  // console.log(userInfo);
  personList = [...personList, { ...userInfo }];
  console.log(personList);
}
