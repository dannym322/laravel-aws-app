import React from 'react';
import ReactDOM from 'react-dom/client';

function App() {
    return (
        <div className="p-6 max-w-xl mx-auto bg-white rounded shadow">
            <h1 className="text-2xl font-bold text-indigo-700 mb-4">Hello from React + Vite + Tailwind!</h1>
            <p>This is your app.tsx entry point.</p>
        </div>
    );
}

// Mount React app to an element with id="app" in your blade file
const root = ReactDOM.createRoot(document.getElementById('app') as HTMLElement);
root.render(<App />);
