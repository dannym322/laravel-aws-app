<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Open Tickets</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
</head>
<body class="min-h-screen p-6 font-sans">

    <h1 class="text-3xl font-bold mb-8 text-center text-gray-800">Open Tickets</h1>

    <ul id="ticket-list" class="max-w-4xl mx-auto space-y-6"></ul>

    <div id="pagination" class="mt-8 text-center space-x-2"></div>

    <script>
        function loadTickets(page = 1) {
            const params = new URLSearchParams(window.location.search);
            params.set('page', page); // Add ?page=X to the API call

            const apiUrl = 'https://secure-screening-services.test/api/tickets/open?' + params.toString();

            axios.get(apiUrl)
                .then(response => {
                    const tickets = response.data.data;
                    const meta = response.data.meta;
                    const ticketList = document.getElementById('ticket-list');
                    ticketList.innerHTML = '';

                    tickets.forEach(ticket => {
                        const li = document.createElement('li');
                        li.className = "bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow";
                        li.innerHTML = `
                        <p><span class="font-semibold text-blue-600">Ticket ID:</span> ${ticket.id}</p>
                        <p><span class="font-semibold text-blue-600">Subject:</span> ${ticket.subject}</p>
                        <p><span class="font-semibold text-blue-600">Content:</span> ${ticket.content}</p>
                        <p><span class="font-semibold text-blue-600">User:</span> ${ticket.created_by_name} (${ticket.created_by_email})</p>
                    `;
                        ticketList.appendChild(li);
                    });

                    // === Build pagination buttons ===
                    const pagination = document.getElementById('pagination');
                    pagination.innerHTML = '';

                    for (let i = 1; i <= meta.last_page; i++) {
                        const btn = document.createElement('button');
                        btn.innerText = i;
                        btn.className = `px-4 py-2 rounded cursor-pointer ${
                            i === meta.current_page
                                ? 'bg-indigo-600 text-white'
                                : 'bg-gray-200 text-gray-800 hover:bg-gray-300'
                        }`;
                        btn.onclick = () => loadTickets(i);
                        pagination.appendChild(btn);
                    }
                })
                .catch(error => {
                    console.error('Error fetching tickets:', error);
                });
        }

        loadTickets();
    </script>
</body>
</html>
