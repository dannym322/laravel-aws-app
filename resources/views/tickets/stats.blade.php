<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket Stats</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
</head>
<body class="min-h-screen p-6 font-sans">

<h1 class="text-3xl font-bold mb-8 text-center text-gray-800">Ticket Stats</h1>

<ul id="stat-list" class="max-w-4xl mx-auto space-y-6"></ul>

<script>
    axios.get('https://secure-screening-services.test/api/stats')
        .then(response => {
            const stats = response.data;
            //console.log(stats);
            const statList = document.getElementById('stat-list');
                const li = document.createElement('li');
                li.className = "bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow";

                li.innerHTML = `
                            <p><span class="font-semibold text-indigo-600">Total Tickets:</span> ${stats.total_tickets}</p>
                            <p><span class="font-semibold text-indigo-600">Total Open:</span> ${stats.total_open}</p>
                            <p><span class="font-semibold text-indigo-600">Most Tickets:</span> ${stats.most_tickets.name} (${stats.most_tickets.email_address})</p>
                            <p><span class="font-semibold text-indigo-600">Last Ticket Updated:</span> ${stats.last_ticket_updated.id} (${stats.last_ticket_updated.last_updated})</p>
                        `;
                statList.appendChild(li);
        })
        .catch(error => {
            console.error('Error fetching stats:', error);
        });
</script>

</body>
</html>
