import React, { useState, useEffect, useMemo } from 'react';
import { ChevronLeft, ChevronRight, Filter, Calendar } from 'lucide-react';

const TicketList = () => {
    const [allTickets, setAllTickets] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [currentPage, setCurrentPage] = useState(1);
    const [statusFilter, setStatusFilter] = useState('all');
    const itemsPerPage = 3;

    useEffect(() => {
        const fetchTickets = async () => {
            try {
                setLoading(true);
                setError(null);

                const response = await fetch('/api/all_tickets', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                setAllTickets(data);
            } catch (err) {
                console.error('Error fetching tickets:', err);
                setError(err.message);
            } finally {
                setLoading(false);
            }
        };

        fetchTickets();

        if (window.Echo) {
            const channel = window.Echo.channel('tickets');

            channel.listen('.ticket.created', (e) => {
                console.log('New ticket received:', e.ticket);
                setAllTickets(prevTickets => [e.ticket, ...prevTickets]);
            });

            channel.listen('.ticket.updated', (e) => {
                console.log('Ticket updated:', e.ticket);
                setAllTickets(prevTickets =>
                    prevTickets.map(ticket =>
                        ticket.id === e.ticket.id ? e.ticket : ticket
                    )
                );
            });

            // Cleanup on unmount
            return () => {
                channel.stopListening('.ticket.created');
                channel.stopListening('.ticket.updated');
            };
        }
    }, []);

    const filteredAndSortedTickets = useMemo(() => {
        let filtered = allTickets;

        if (statusFilter !== 'all') {
            const isClosed = statusFilter === 'closed';
            filtered = filtered.filter(ticket => ticket.status === isClosed);
        }

        return filtered.sort((a, b) => new Date(b.created_at) - new Date(a.created_at));
    }, [allTickets, statusFilter]);

    const totalPages = Math.ceil(filteredAndSortedTickets.length / itemsPerPage);
    const startIndex = (currentPage - 1) * itemsPerPage;
    const paginatedTickets = filteredAndSortedTickets.slice(startIndex, startIndex + itemsPerPage);

    useEffect(() => {
        setCurrentPage(1);
    }, [statusFilter]);

    const formatDate = (dateString) => {
        return new Date(dateString).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    };

    const getStatusColor = (status) => {
        return status
            ? 'bg-red-100 text-red-800 border-red-200'
            : 'bg-green-100 text-green-800 border-green-200';
    };

    return (
        <div className="max-w-4xl mx-auto p-6 bg-white">
            <div className="mb-8">
                <h1 className="text-3xl font-bold text-gray-900 mb-2">Tickets</h1>
                <p className="text-gray-600">Track your ticket requests</p>
            </div>
            <div className="mb-6 flex items-center gap-4 p-4 bg-gray-50 rounded-lg">
                <div className="flex items-center gap-2">
                    <Filter className="h-5 w-5 text-gray-500" />
                    <span className="text-sm font-medium text-gray-700">Filter by status:</span>
                </div>
                <div className="flex gap-2">
                    {['all', 'open', 'closed'].map((status) => (
                        <button
                            key={status}
                            onClick={() => setStatusFilter(status)}
                            className={`px-4 py-2 rounded-md text-sm font-medium transition-colors ${
                                statusFilter === status
                                    ? 'bg-blue-600 text-white shadow-sm'
                                    : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 cursor-pointer'
                            }`}
                        >
                            {status.charAt(0).toUpperCase() + status.slice(1)}
                        </button>
                    ))}
                </div>
                <div className="ml-auto text-sm text-gray-500">
                    {filteredAndSortedTickets.length} ticket{filteredAndSortedTickets.length !== 1 ? 's' : ''}
                </div>
            </div>

            {loading && (
                <div className="flex items-center justify-center py-12">
                    <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span className="ml-3 text-gray-600">Loading tickets...</span>
                </div>
            )}

            {error && (
                <div className="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div className="flex items-center">
                        <div className="text-red-800">
                            <strong>Error loading tickets:</strong> {error}
                        </div>
                    </div>
                </div>
            )}

            {!loading && !error && (
                <div className="space-y-4 mb-6">
                    {paginatedTickets.length > 0 ? (
                        paginatedTickets.map((ticket) => (
                            <div
                                key={ticket.id}
                                className="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow bg-white"
                            >
                                <div className="flex items-start justify-between">
                                    <div className="flex-1">
                                        <div className="flex items-center gap-3 mb-2">
                                            <h3 className="text-lg font-semibold text-gray-900">
                                                #{ticket.id} - {ticket.subject}
                                            </h3>
                                            <span className={`px-2 py-1 rounded-full text-xs font-medium border ${getStatusColor(ticket.status)}`}>
                      {ticket.status ? 'closed' : 'open'}
                    </span>
                                        </div>
                                        <div className="flex items-center gap-2 text-sm text-gray-500">
                                            <Calendar className="h-4 w-4" />
                                            <span>Created: {formatDate(ticket.created_at)}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))
                    ) : (
                        <div className="text-center py-12 bg-gray-50 rounded-lg">
                            <div className="text-gray-500 mb-2">No tickets found</div>
                            <div className="text-sm text-gray-400">
                                {statusFilter !== 'all'
                                    ? `No ${statusFilter} tickets available`
                                    : 'No tickets available'
                                }
                            </div>
                        </div>
                    )}
                </div>
            )}

            {!loading && !error && totalPages > 1 && (
                <div className="flex items-center justify-between">
                    <div className="text-sm text-gray-700">
                        Showing {startIndex + 1} to {Math.min(startIndex + itemsPerPage, filteredAndSortedTickets.length)} of {filteredAndSortedTickets.length} results
                    </div>

                    <div className="flex items-center gap-2">
                        <button
                            onClick={() => setCurrentPage(prev => Math.max(prev - 1, 1))}
                            disabled={currentPage === 1}
                            className="flex items-center gap-1 px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                        >
                            <ChevronLeft className="h-4 w-4" />
                            Previous
                        </button>

                        <div className="flex gap-1">
                            {Array.from({ length: totalPages }, (_, i) => i + 1).map((page) => (
                                <button
                                    key={page}
                                    onClick={() => setCurrentPage(page)}
                                    className={`px-3 py-2 text-sm font-medium rounded-md ${
                                        currentPage === page
                                            ? 'bg-blue-600 text-white'
                                            : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 cursor-pointer'
                                    }`}
                                >
                                    {page}
                                </button>
                            ))}
                        </div>

                        <button
                            onClick={() => setCurrentPage(prev => Math.min(prev + 1, totalPages))}
                            disabled={currentPage === totalPages}
                            className="flex items-center gap-1 px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                        >
                            Next
                            <ChevronRight className="h-4 w-4" />
                        </button>
                    </div>
                </div>
            )}
        </div>
    );
};

export default TicketList;
