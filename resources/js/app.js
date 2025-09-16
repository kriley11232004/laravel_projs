document.addEventListener("DOMContentLoaded", () => {
    const list = document.getElementById("profiles");
    const form = document.getElementById("profileForm");

    // Load all profiles
    function loadProfiles() {
        fetch("/api/profiles")
            .then(res => res.json())
            .then(data => {
                list.innerHTML = "";
                data.forEach(p => {
                    const li = document.createElement("li");
                    li.textContent = `${p.first_name} ${p.last_name} - ${p.phone || ''}`;
                    list.appendChild(li);
                });
            })
            .catch(err => console.error("Error loading profiles:", err));
    }

    // Handle form submit
    form.addEventListener("submit", (e) => {
        e.preventDefault();

        const profile = {
            first_name: document.getElementById("first_name").value,
            last_name: document.getElementById("last_name").value,
            phone: document.getElementById("phone").value,
            address: document.getElementById("address").value,
            birthdate: document.getElementById("birthdate").value,
        };

        fetch("/api/profiles", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(profile),
        })
        .then(res => res.json())
        .then(() => {
            form.reset();
            loadProfiles();
        })
        .catch(err => console.error("Error saving profile:", err));
    });

    // Initial load
    loadProfiles();
});
