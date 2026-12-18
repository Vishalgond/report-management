import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head } from "@inertiajs/react";
import DataTable from "react-data-table-component";
import { useState, useEffect } from "react";
import { router, usePage } from "@inertiajs/react";
import SecondaryButton from "@/Components/SecondaryButton";
import { FaEdit, FaTrash, FaEye } from "react-icons/fa";
import AddRequest from "./Partials/AddRequest";
import PrimaryButton from "@/Components/PrimaryButton";
import Badge from "@/Components/Badge";
import moment from "moment";

export default function Edit({}) {
    const { requests, filters } = usePage().props;

    const [perPage, setPerPage] = useState(filters.perPage || 10);
    const [search, setSearch] = useState(filters.search || "");

    const [modalOpen, setModalOpen] = useState(false);
    const [selectedRequest, setSelectedRequest] = useState(null);

    const columns = [
        {
            name: "Request ID",
            title: "request_id",
            selector: (row) => <Badge text={row.request_id} color="blue" />,
            sortable: true,
        },
        {
            name: "Title",
            title: "title",
            selector: (row) => row.title,
            sortable: true,
        },
        {
            name: "Created By",
            width: "300px",
            cell: (row) => (
                <div className="w-full my-1 p-2 bg-green-100">
                    <div className="flex justify-between items-center">
                        <spna>Name-</spna>{" "}
                        <span className="text-green-600">{row.user.name}</span>
                    </div>
                    <div className="flex justify-between items-center mt-2">
                        <spna>Email-</spna>{" "}
                        <span className="text-green-600">{row.user.email}</span>
                    </div>
                    <div className="flex justify-between items-center mt-2">
                        <spna>Phone-</spna>{" "}
                        <span className="text-green-600">{row.user.meta_phone}</span>
                    </div>
                    <div className="flex justify-between items-center mt-2">
                        <spna>Address-</spna>{" "}
                        <span className="text-green-600">
                            {row.user.full_address}
                        </span>
                    </div>
                </div>
            ),
        },
        { name: "Short Description", selector: (row) => row.short_description },
        {
            name: "Status",
            title: "status",
            cell: (row) => (
                <Badge text={row.status_title} color={row.status_color} />
            ),
            sortable: true,
        },
        {
            name: "Created At",
            title: "created_at",
            cell: (row) => (
                <Badge
                    text={moment(row.created_at).format("MMMM Do YYYY, h:mm A")}
                    color="yellow"
                />
            ),
            sortable: true,
        },
        {
            name: "Actions",
            cell: (row) => (
                <div className="flex gap-3 text-black-600 text-lg">
                    <button
                        className="text-blue-500"
                        onClick={() => router.get(`/my-request/${row.id}`)}
                        title="View"
                    >
                        <FaEye />
                    </button>
                    {row.editable && (
                        <>
                            <button
                                className="text-gray-500"
                                onClick={() => openEditModal(row)}
                                title="Edit"
                            >
                                <FaEdit />
                            </button>
                            <button
                                onClick={() => handleDelete(row.id)}
                                className="text-red-500"
                                title="Delete"
                            >
                                <FaTrash />
                            </button>
                        </>
                    )}
                </div>
            ),
            ignoreRowClick: true,
            allowOverflow: true,
            button: true,
        },
    ];

    const handleSort = (column, sortDirection) => {
        console.log(column);

        router.get(
            route("my.requests"),
            {
                ...filters,
                sort: column.title,
                direction: sortDirection,
                search,
                perPage,
            },
            { preserveState: true, replace: true }
        );
    };

    const handlePageChange = (page) => {
        router.get(
            route("my.requests"),
            {
                ...filters,
                page,
                search,
                perPage,
            },
            { preserveState: true, replace: true }
        );
    };

    const handlePerRowsChange = (newPerPage) => {
        setPerPage(newPerPage);
        router.get(
            route("my.requests"),
            {
                ...filters,
                page: 1,
                perPage: newPerPage,
                search,
            },
            { preserveState: true, replace: true }
        );
    };

    const handleSearch = () => {
        router.get(
            route("my.requests"),
            {
                search,
                perPage,
            },
            { preserveState: true, replace: true }
        );
    };    

    const handleDelete = (id) => {
        if (confirm("Are you sure you want to delete this request?")) {
            router.delete(`/request/${id}`, {
                preserveScroll: true,
            });
        }
    };

    const openEditModal = (request) => {
        setSelectedRequest(request);
        setModalOpen(true);
    };

    const openCreateModal = () => {
        setSelectedRequest(null);
        setModalOpen(true);
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Reports
                </h2>
            }
        >
            <Head title="Reports" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                    <div className="bg-white p-4 shadow sm:rounded-lg sm:p-8">
                        <div className="text-right">
                            <PrimaryButton
                                className="mb-2"
                                onClick={openCreateModal}
                            >
                                + Add Request
                            </PrimaryButton>
                        </div>
                        <div>
                            <div className="mb-4">
                                <input
                                    type="search"
                                    value={search}
                                    onChange={(e) => setSearch(e.target.value)}
                                    placeholder="Search"
                                    className="me-2 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                />
                                <SecondaryButton onClick={handleSearch}>
                                    Search
                                </SecondaryButton>
                            </div>

                            <DataTable
                                columns={columns}
                                data={requests.data}
                                pagination
                                paginationServer
                                paginationTotalRows={requests.total}
                                onChangeRowsPerPage={handlePerRowsChange}
                                onChangePage={handlePageChange}
                                paginationPerPage={perPage}
                                onSort={handleSort}
                                defaultSortField="id"
                                defaultSortAsc={true}
                                highlightOnHover
                                responsive
                            />
                        </div>
                    </div>
                </div>
            </div>
            {modalOpen && (
                <AddRequest
                    isOpen={modalOpen}
                    onClose={() => setModalOpen(false)}
                    request={selectedRequest}
                />
            )}
        </AuthenticatedLayout>
    );
}
