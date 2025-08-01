import React from 'react';
import { createRoot } from 'react-dom/client';
import TicketList from './components/TicketList';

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

const container = document.getElementById('ticket-list-root');
if (container) {
    const root = createRoot(container);
    root.render(React.createElement(TicketList));
}
