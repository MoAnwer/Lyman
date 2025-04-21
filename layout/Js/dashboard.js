const body = document.querySelector("body"),
    sidebar = body.querySelector(".sidebar"),
    toggle = body.querySelector(".toggle"),
    searchBtn = body.querySelector(".fa-search"),
    modeSwtich = body.querySelector(".toggle-switch"),
    modeText = body.querySelector(".mode-text");

    toggle.addEventListener("click", () => {
        sidebar.classList.toggle("close");
    });
    searchBtn.addEventListener("click", () => {
        sidebar.classList.toggle("close");
    });
    modeSwtich.addEventListener("click", () => {
        body.classList.toggle("dark");

        if(body.classList.contains("dark")) {
            modeText.innerText = "الوضع الفاتح";
        } else {
            modeText.innerText = "الوضع الداكن";
        }
    });

    document.body.style.cssText = `--main-color:${
        localStorage.getItem("Color") || "#009688"
    }`;
