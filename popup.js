
document.getElementById("loginButton").addEventListener("click", () => {
    chrome.tabs.create({
        url: "http://127.0.0.1:8000/login"
    });
});
