function loadData(page) {
	const xhr = new XMLHttpRequest();
	xhr.open("POST", `includes/functions/pagination?page=${page}`, true);
	xhr.onload = function () {
		if (this.status === 200) {
			const response = JSON.parse(this.responseText);
			displayData(response);
			setupPagination(
				response[response.length - 2],
				response[response.length - 1]
			);
		}
	};
	return xhr.send("page=" + page);
}

function setupPagination(totalPages, currentPage) {
	const paginationContainer = document.querySelector(".pagination");
	paginationContainer.innerHTML = "";
	for (let i = 1; i <= totalPages; i++) {
		let link = document.createElement("button");
		link.innerText = i;
		link.className = i === currentPage ? "active" : "";
		link.onclick = function () {
			loadData(i);
		};
		paginationContainer.appendChild(link);
	}
}

function displayData(data) {
	const container = document.querySelector(".articles-container");
	container.innerHTML = "";

	data.forEach((article) => {
		if (article.ArtID == undefined) {
			return 0;
		}
		container.innerHTML += `
      <div class='article'>
        <div class='image'>
          <img src='data/uploads/images/${article.ArtImg}' alt='${article.ArtTitle}'>
        </div>
        <div class='text-content'>
          <h4>
            <a href='http://lyman.com/article?artid=${article.ArtID}'>
              ${article.ArtTitle}
            </a>
          </h4>
          <p>${article.ArtBio}</p>
        </div>
        <hr>
        <div class='article-details'>
          <span class='data'>${article.ArtDate}</span>
          <span class='view'>${article.ArtViews} <i class='fa fa-eye'></i></span>
        </div>
      </div>
    `;
	});
}

window.onload = function () {
	loadData(1);
};
