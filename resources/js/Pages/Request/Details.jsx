import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";
import { Head, usePage } from "@inertiajs/react";
import { useState } from "react";
import Details from "./Partials/Details";
import Attachments from "./Partials/Attachments";
import Team from "./Partials/Team";
import Progress from "./Partials/Progress";

const RequestDetails = () => {
    const { request } = usePage().props;
    const [activeTab, setActiveTab] = useState("details");    

    const tabs = [
        { key: "details", label: "Request Details" },
        { key: "team", label: "Request Team Members" },
        { key: "attachments", label: "Request Attchmemts" },
        { key: "progress", label: "Request Progress" },
    ];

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
                        <div className="">
                            <div className="flex flex-col md:flex-row p-6 space-y-4 md:space-y-0 md:space-x-6">
                                {/* Left Tabs */}
                                <div className="w-full md:w-1/4 bg-gray-100 p-4 rounded shadow">
                                    {tabs.map((tab) => (
                                        <button
                                            key={tab.key}
                                            onClick={() =>
                                                setActiveTab(tab.key)
                                            }
                                            className={`block w-full text-left px-4 py-2 mb-2 rounded ${
                                                activeTab === tab.key
                                                    ? "bg-gray-600 text-white"
                                                    : "bg-white text-gray-800"
                                            }`}
                                        >
                                            {tab.label}
                                        </button>
                                    ))}
                                </div>

                                {/* Right Content */}
                                <div className="w-full md:w-3/4 bg-white p-6 rounded shadow border">
                              
                                    {activeTab === 'details' && <Details request={request} />}
                                    {activeTab === 'team' && <Team request={request} />}
                                    {activeTab === 'attachments' && <Attachments request={request} />}
                                    {activeTab === 'progress' && <Progress request={request} />}

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
};

export default RequestDetails;
