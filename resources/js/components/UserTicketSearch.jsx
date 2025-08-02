import React, { useState, useEffect, useMemo } from 'react';
import { ChevronLeft, ChevronRight, Filter, Calendar, Search, Mail, User } from 'lucide-react';

const UserTicketSearch = () => {
    const [allTickets, setAllTickets] = useState([]);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const [currentPage, setCurrentPage] = useState(1);
    const [statusFilter, setStatusFilter] = useState('all');
    const [emailSearch, setEmailSearch] = useState('');
    const [searchedEmail, setSearchedEmail] = useState('');
    const itemsPerPage = 3;

    const handleSearch = async (email) => {
        if (!email.trim()) {
            setError('Please enter an email address');
            return;
        }

        try {
            setLoading(true);
            setError(null);
            setAllTickets([]);

            const response = await fetch(`/api/users/${encodeURIComponent(email.trim())}/tickets`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });

            if (!response.ok) {
                if (response.status === 404) {
                    throw new Error('No user found with this email address');
                }
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            let tickets = [];
            if (Array.isArray(data)) {
                tickets = data;
            } else if (data && Array.isArray(data.tickets)) {
                tickets = data.tickets;
            } else if (data && Array.isArray(data.data)) {
                tickets = data.data;
            } else if (data && typeof data === 'object') {
                // If it's an object, try to find an array property
                const possibleArrays = Object.values(data).filter(val => Array.isArray(val));
                if (possibleArrays.length > 0) {
                    tickets = possibleArrays[0];
                }
            }

            setAllTickets(tickets);
            setSearchedEmail(email.trim());
            setCurrentPage(1);
        } catch (err) {
            console.error('Error fetching user tickets:', err);
            setError(err.message);
            setAllTickets([]);
            setSearchedEmail('');
        } finally {
            setLoading(false);
        }
    };

    const handleSearchSubmit = (e) => {
        e.preventDefault();
        handleSearch(emailSearch);
    };

    const handleClearSearch = () => {
        setEmailSearch('');
        setSearchedEmail('');
        setAllTickets([]);
        setError(null);
        setCurrentPage(1);
    };

    const filteredAndSortedTickets = useMemo(() => {
        if (!Array.isArray(allTickets)) {
            console.warn('allTickets is not an array:', allTickets);
            return [];
        }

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
                <h1 className="text-3xl font-bold text-gray-900 mb-2">Search User Tickets</h1>
                <p className="text-gray-600">Search for tickets by user email address</p>
            </div>

            <div className="mb-6">
                <form onSubmit={handleSearchSubmit} className="bg-gray-50 rounded-lg p-4">
                    <div className="flex items-center gap-4">
                        <div className="flex items-center gap-2 flex-shrink-0">
                            <Mail className="h-5 w-5 text-gray-500" />
                            <span className="text-sm font-medium text-gray-700">Email:</span>
                        </div>
                        <div className="flex-1 flex gap-2">
                            <input
                                type="email"
                                value={emailSearch}
                                onChange={(e) => setEmailSearch(e.target.value)}
                                placeholder="Enter user email address..."
                                className="flex-1 px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                                disabled={loading}
                            />
                            <button
                                type="submit"
                                disabled={loading || !emailSearch.trim()}
                                className="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer disabled:opacity-50 transition-colors"
                            >
                                <Search className="h-4 w-4" />
                                Search
                            </button>
                            {searchedEmail && (
                                <button
                                    type="button"
                                    onClick={handleClearSearch}
                                    className="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 cursor-pointer transition-colors"
                                >
                                    Clear
                                </button>
                            )}
                        </div>
                    </div>
                </form>
            </div>

            {searchedEmail && !loading && (
                <div className="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div className="flex items-center gap-2">
                        <User className="h-5 w-5 text-blue-600" />
                        <span className="text-sm font-medium text-blue-800">
                            Showing tickets for: <span className="font-mono">{searchedEmail}</span>
                        </span>
                    </div>
                </div>
            )}

            {allTickets.length > 0 && (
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
            )}

            {loading && (
                <div className="flex items-center justify-center py-12">
                    <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                    <span className="ml-3 text-gray-600">Searching tickets...</span>
                </div>
            )}

            {error && (
                <div className="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div className="flex items-center">
                        <div className="text-red-800">
                            <strong>Error:</strong> {error}
                        </div>
                    </div>
                </div>
            )}

            {!loading && !error && searchedEmail && (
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
                                    ? `No ${statusFilter} tickets found for this user`
                                    : 'This user has no tickets'
                                }
                            </div>
                        </div>
                    )}
                </div>
            )}

            {!loading && !error && !searchedEmail && (
                <div className="text-center py-12 bg-gray-50 rounded-lg">
                    <Search className="h-12 w-12 text-gray-400 mx-auto mb-4" />
                    <div className="text-gray-500 mb-2">Search for user tickets</div>
                    <div className="text-sm text-gray-400">
                        Enter an email address above to find tickets for that user
                    </div>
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

export default UserTicketSearch;
