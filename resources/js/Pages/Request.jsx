import FrontLayout from "@/Layouts/FrontLayout";
import { Head, router, usePage } from "@inertiajs/react";
import React from "react";

const Requests = () => {
    const { data } = usePage().props;

    console.log(data);
    

    return (
        <FrontLayout>
            <Head title="Requests" />
            <div className="bg-white">
                <section className="py-20 text-gray-700">
                    <div className="container mx-auto px-4">
                        <h2 className="text-4xl font-bold text-center mb-10">
                            Our Requests
                        </h2>
                        <p className="text-center text-lg mb-8">
                            Browse through some of our most recent requests that
                            showcase our capabilities and expertise.
                        </p>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-10">
                            {data?.map((request) => {
                            return <div key={request.id} className="p-6 bg-white shadow rounded cursor-pointer" onClick={() => router.get(`/request-details/${request.id}`)}>
                                <img
                                    className="w-full h-48 object-cover mb-4"
                                    src={request.all_attachments?.[0]}
                                    alt="Project 1"
                                />
                                <h3 className="text-xl font-bold">
                                    {request.title}
                                </h3>
                                <p>
                                {request.short_description}
                                </p>
                                <h3 className="text-sm font-bold mt-4">
                                    User - {request.user.name} ({request.user.email})
                                </h3>
                                <h3 className="text-sm font-bold">
                                    Address - {request.user.full_address}
                                </h3>
                            </div>
                            })}
                        </div>
                    </div>
                </section>
            </div>
        </FrontLayout>
    );
};

export default Requests;
