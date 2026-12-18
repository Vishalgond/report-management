import FrontLayout from "@/Layouts/FrontLayout";
import { Head } from "@inertiajs/react";
import React from "react";

const About = () => {
    return (
        <FrontLayout>
            <Head title="About" />
            <div className="bg-white">
                <section className="py-16 bg-white text-gray-700">
                    <div className="container mx-auto px-4">
                        <h2 className="text-2xl font-bold text-center mb-10">
                            About Us
                        </h2>
                        <div className="flex flex-col md:flex-row gap-6 items-center">
                            <img
                                height={250}
                                width={400}
                                src="https://picsum.photos/seed/banner${i}/1600/600"
                                className="rounded shadow"
                            />
                            <p className="text-sm">
                                Brandify is a creative agency committed to
                                delivering engaging digital solutions. We
                                specialize in website design, app development,
                                branding, and marketing.
                            </p>
                        </div>
                    </div>
                </section>

                <section className="py-16 bg-white text-gray-700">
                    <div className="container mx-auto px-4">
                        <h2 className="text-2xl font-bold text-center mb-10">
                            Our Mission
                        </h2>
                        <div className="flex flex-col md:flex-row gap-6 items-center">
                            <p className="text-sm">
                                Brandify is a creative agency committed to
                                delivering engaging digital solutions. We
                                specialize in website design, app development,
                                branding, and marketing.
                            </p>
                            <img
                                height={250}
                                width={400}
                                src="https://picsum.photos/seed/banner${i}/1600/600"
                                className="rounded shadow"
                            />
                        </div>
                    </div>
                </section>

                <section className="py-16 bg-white text-gray-700">
                    <div className="container mx-auto px-4">
                        <h2 className="text-2xl font-bold text-center mb-10">
                            Our Vision
                        </h2>
                        <div className="flex flex-col md:flex-row gap-6 items-center">
                            <img
                                height={250}
                                width={400}
                                src="https://picsum.photos/seed/banner${i}/1600/600"
                                className="rounded shadow"
                            />
                            <p className="text-sm">
                                Brandify is a creative agency committed to
                                delivering engaging digital solutions. We
                                specialize in website design, app development,
                                branding, and marketing.
                            </p>
                        </div>
                    </div>
                </section>
            </div>
        </FrontLayout>
    );
};

export default About;
