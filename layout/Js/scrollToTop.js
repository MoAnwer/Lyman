let scrollToTop = document.querySelector(".scrollToTop");
window.onscroll = () => {
	if (window.scrollY >= 1300) {
		scrollToTop.style.right = "15px";
		scrollToTop.style.transition = ".5s all ease";
	} else {
		scrollToTop.style.right = "-50px";
		scrollToTop.style.transition = ".5s all ease";
	}
};
scrollToTop.addEventListener("click", (e) => {
	window.scrollTo({
		left: 0,
		top: 0,
		behavior: "smooth",
	});
});
