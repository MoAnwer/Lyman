let subjectsMenu = document.querySelector(".classes-titles");
let toggler = document.querySelector(".fa-book-open");
let titles = document.querySelectorAll(".lessons-names-aria ul li");
let activeVideo = document.querySelector("video");
let description = document.querySelector(".video-description");

// sidebar Function
function sideBarToggle() {
	subjectsMenu.classList.toggle("open");
}
toggler.addEventListener("click", sideBarToggle);

titles.forEach((li) => {
  li.addEventListener("click", (e) => {
		activeVideo.src = e.target.getAttribute("data-vs");
		description.innerHTML = e.target.innerHTML;
	});
})
