import FrontLayout from "@/Layouts/FrontLayout";
import { Head, usePage } from "@inertiajs/react";
import React from "react";
import Details from "./Request/Partials/Details";
import ProgressList from "./Request/Partials/ProgressCard";

const RequestsDetails = () => {
    const { request } = usePage().props;

    return (
        <FrontLayout>
            <Head title="Request Details" />
            <div className="bg-white">
                <section className="py-20 text-gray-700">
                    <div className="container mx-auto px-4">
                        <Details request={request} />
                        <h2 className="text-xl font-bold my-10">Request Progress Details</h2>
                        <ProgressList request={request} />
                    </div>
                </section>
            </div>
        </FrontLayout>
    );
};

export default RequestsDetails;
