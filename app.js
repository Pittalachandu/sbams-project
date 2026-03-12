function searchTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);

    if (!input || !table) return;

    input.addEventListener("keyup", function () {
        const filter = this.value.toLowerCase();
        const rows = table.querySelectorAll("tbody tr");

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? "" : "none";
        });
    });
}

function startDashboardAutoRefresh() {
    const totalRooms = document.getElementById("totalRooms");
    const totalEnergy = document.getElementById("totalEnergy");
    const pendingMaintenance = document.getElementById("pendingMaintenance");
    const securityStatus = document.getElementById("securityStatus");

    if (!totalRooms || !totalEnergy || !pendingMaintenance || !securityStatus) return;

    async function loadData() {
        try {
            const response = await fetch("fetch_dashboard.php");
            const data = await response.json();

            totalRooms.textContent = data.totalRooms;
            totalEnergy.textContent = data.totalEnergy;
            pendingMaintenance.textContent = data.pendingMaintenance;
            securityStatus.textContent = data.securityStatus;
        } catch (error) {
            console.log("Dashboard refresh failed");
        }
    }

    loadData();
    setInterval(loadData, 10000);
}

document.addEventListener("DOMContentLoaded", function () {
    searchTable("roomSearch", "roomsTable");
    searchTable("energySearch", "energyTable");
    searchTable("maintenanceSearch", "maintenanceTable");
    searchTable("securitySearch", "securityTable");
    startDashboardAutoRefresh();
});