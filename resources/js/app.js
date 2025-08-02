import React from 'react';
import { createRoot } from 'react-dom/client';
import TicketList from './components/TicketList';
import UserTicketSearch from './components/UserTicketSearch';

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '06cbc74d221c6fc4060d',
    wsHost: '127.0.0.1',
    wsPort: 6001,
    wssPort: 6001,
    forceTLS: false,
    encrypted: false,
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
    cluster: 'mt1' // Add this line - can be any value for local servers
});

const ticketListContainer = document.getElementById('ticket-list-root');
if (ticketListContainer) {
    const root = createRoot(ticketListContainer);
    root.render(React.createElement(TicketList));
}

const userTicketSearchContainer = document.getElementById('user-ticket-search-root');
if (userTicketSearchContainer) {
    const root = createRoot(userTicketSearchContainer);
    root.render(React.createElement(UserTicketSearch));
}
