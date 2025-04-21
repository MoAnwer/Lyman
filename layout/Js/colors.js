let settingsBox = document.querySelector(".settings-box");
let colorsIcon = document.querySelector(".colors-icon");
let settingsOverly = document.querySelector(".settings-overly");
let gear = document.querySelector(".colors-icon i");


let Lis = document.querySelectorAll("#li");

document.body.style.cssText = `--main-color:${
	localStorage.getItem("Color") || "#009688"
}`;

Lis.forEach((li) => {
	li.addEventListener("click", (e) => {
		// Add Color At localStorage
		window.localStorage.setItem("Color", li.getAttribute("data-color"));
		// Change The Main Color To The Color In Local Storage
		if (window.localStorage.getItem("Color")) {
			document.body.style.cssText = `--main-color:${window.localStorage.getItem(
				"Color"
			)}`;
			// Remove Active From All Lis
			Lis.forEach((li) => {
				li.classList.remove("active");
			});
			// This For Add Active Class On Click Li
			document
				.querySelector(`[data-color="${localStorage.getItem("Color")}"]`)
				.classList.add("active");
		}
	});

	if (window.localStorage.getItem("Color")) {
		// Add Active Class to li
		document
			.querySelector(`[data-color="${localStorage.getItem("Color")}"]`)
			.classList.add("active");
	} else {
		// if the local storage does not has 'color' key then DO:
		Lis[0].classList.add("active");
		document.body.style.cssText = `--main-color:${Lis[0].getAttribute(
			"data-color"
		)}`;
	}
});


// Check gear icon if exist
if (colorsIcon.hasChildNodes()) {
	if (colorsIcon.children.item(0).classList.contains("fa-gear")) {
		colorsIcon.addEventListener("click", (e) => {
			gear.classList.toggle("animation");
			settingsBox.classList.toggle("opened");
			settingsOverly.classList.toggle("show");
		});

		settingsOverly.addEventListener("click", (e) => {
			settingsBox.classList.remove("opened");
			gear.classList.remove("animation");
			e.target.classList.remove("show");
		});
	}
}