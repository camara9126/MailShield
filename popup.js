
document.getElementById("loginButton").addEventListener("click", () => {
    chrome.tabs.create({
        url: "http://127.0.0.1:8000/extension/connect"
    });
});


document.getElementById("connectCodeButton").addEventListener("click", async () => {
    const codeInput = document.getElementById("authCode");
    const statusMessage = document.getElementById("statusMessage");
    const button = document.getElementById("connectCodeButton");

    const code = codeInput.value.trim();

    if (!code) {
        statusMessage.textContent = "Veuillez saisir le code.";
        return;
    }

    button.disabled = true;
    statusMessage.textContent = "Connexion en cours...";

    try {
        const response = await fetch(
            "http://127.0.0.1:8000/api/extension/exchange",
            {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ code })
            }
        );

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Échec de la connexion.");
        }

        // Révoquer l'ancien token avant de le remplacer
        const oldTokenData = await chrome.storage.local.get([
            "mailshield_token"
        ]);

        const oldToken = oldTokenData.mailshield_token;

        if (oldToken) {
            try {
                await fetch("http://127.0.0.1:8000/api/logout", {
                    method: "POST",
                    headers: {
                        "Accept": "application/json",
                        "Authorization": `Bearer ${oldToken}`
                    }
                });
            } catch (error) {
                console.warn("Impossible de révoquer l'ancien token.");
            }
        }

        // Enregistrer le nouveau token
        await chrome.storage.local.set({
            mailshield_token: data.token
        });

        statusMessage.textContent =
            "MailShield est connecté avec succès !";

        codeInput.value = "";

    } catch (error) {
        statusMessage.textContent = error.message;
    } finally {
        button.disabled = false;
    }
});


// Vérifier l'état de connexion et afficher le compte
async function updatePopupStatus() {
    const connectionStatus = document.getElementById("connectionStatus");
    const userName = document.getElementById("userName");
    const loginSection = document.getElementById("loginSection");
    const accountSection = document.getElementById("accountSection");

    try {
        const result = await chrome.storage.local.get(["mailshield_token"]);
        const token = result.mailshield_token;

        if (!token) {
            connectionStatus.textContent = "Non connecté";
            connectionStatus.style.color = "#dc2626";
            userName.textContent = "";

            loginSection.classList.remove("hidden");
            accountSection.classList.add("hidden");
            return;
        }

        const response = await fetch(
            "http://127.0.0.1:8000/api/user",
            {
                method: "GET",
                headers: {
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            }
        );

        if (response.status === 401) {
            await chrome.storage.local.remove("mailshield_token");

            connectionStatus.textContent = "Non connecté";
            connectionStatus.style.color = "#dc2626";
            userName.textContent = "";

            loginSection.classList.remove("hidden");
            accountSection.classList.add("hidden");
            return;
        }

        if (!response.ok) {
            throw new Error("Impossible de vérifier le compte.");
        }

        const user = await response.json();

        connectionStatus.textContent = "Connecté";
        connectionStatus.style.color = "#16a34a";

        userName.textContent = `${user.name} (${user.email})`;

        loginSection.classList.add("hidden");
        accountSection.classList.remove("hidden");

    } catch (error) {
        connectionStatus.textContent = "Serveur inaccessible";
        connectionStatus.style.color = "#dc2626";
        userName.textContent = "";

        loginSection.classList.remove("hidden");
        accountSection.classList.add("hidden");

        console.error("MailShield :", error.message);
    }
}

// Déconnexion depuis le popup
document.getElementById("logoutButton").addEventListener("click", async () => {
    const button = document.getElementById("logoutButton");
    const statusMessage = document.getElementById("statusMessage");

    button.disabled = true;
    statusMessage.textContent = "Déconnexion en cours...";

    try {
        const result = await chrome.storage.local.get(["mailshield_token"]);
        const token = result.mailshield_token;

        if (token) {
            await fetch("http://127.0.0.1:8000/api/logout", {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "Authorization": `Bearer ${token}`
                }
            });
        }

        await chrome.storage.local.remove("mailshield_token");

        statusMessage.textContent = "Déconnexion réussie.";

    } catch (error) {
        statusMessage.textContent = "Erreur lors de la déconnexion.";
    } finally {
        button.disabled = false;
        await updatePopupStatus();
    }
});

// Vérification automatique à l'ouverture du popup
updatePopupStatus();

// Ouvrir le dashboard Laravel
document.getElementById("dashboardButton").addEventListener("click", () => {
    chrome.tabs.create({
        url: "http://127.0.0.1:8000/dashboard"
    });
});