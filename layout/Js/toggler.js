// Mobile Navigation
let menu = document.getElementById("menu");
let sideBar = document.getElementById("bars");
let closeSideBar = document.getElementById("close");


// sidebar Toggle Function 
function sideBarToggle() {
	sideBar.classList.toggle("opened");
	settingsOverly.classList.toggle("show");
}

settingsOverly.addEventListener("click", (e) => {
	sideBar.classList.remove("opened");
	e.target.classList.remove("show");
});
// add the toggle event
menu.addEventListener("click", sideBarToggle);
closeSideBar.addEventListener("click", sideBarToggle);