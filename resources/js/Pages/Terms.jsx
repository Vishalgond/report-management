import FrontLayout from "@/Layouts/FrontLayout";
import { Head } from "@inertiajs/react";
import React from "react";

const Terms = () => {
    return (
        <FrontLayout>
            <Head title="Term and Condition" />
            <div className="bg-gray-50 min-h-screen">
                <header className="bg-gray-500 text-white py-6">
                    <div className="container mx-auto px-4 text-center">
                        <h1 className="text-3xl font-bold">
                            Terms & Conditions
                        </h1>
                        <p className="text-gray-300 mt-2">
                            Updated: April 29, 2025
                        </p>
                    </div>
                </header>

                <main className="container mx-auto px-4 py-16 space-y-16 text-gray-700 text-sm">
                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            1. Introduction
                        </h2>
                        <p>
                            These Terms and Conditions ("Terms") govern your use
                            of our website and services. By accessing our site,
                            you agree to be bound by these Terms. If you do not
                            agree, please do not use the site.
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            2. User Responsibilities
                        </h2>
                        <ul className="list-disc pl-6 space-y-2">
                            <li>
                                Provide accurate information during
                                registration.
                            </li>
                            <li>
                                Keep login credentials secure and confidential.
                            </li>
                            <li>
                                Do not use the service for illegal activities.
                            </li>
                            <li>
                                Do not attempt to hack or disrupt our services.
                            </li>
                        </ul>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            3. Intellectual Property
                        </h2>
                        <p>
                            All content on this website, including text,
                            graphics, logos, and images, is our property or that
                            of our licensors and is protected by copyright and
                            intellectual property laws.
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            4. Termination
                        </h2>
                        <p>
                            We reserve the right to terminate or suspend access
                            to our services immediately if you breach these
                            Terms.
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            5. Changes to Terms
                        </h2>
                        <p>
                            We may modify these Terms at any time. Continued use
                            of the site indicates your acceptance of the updated
                            Terms.
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">6. Contact</h2>
                        <p>
                            If you have questions about these Terms, email us at{" "}
                            <a
                                href="mailto:support@example.com"
                                className="text-blue-600 underline"
                            >
                                support@example.com
                            </a>
                            .
                        </p>
                    </section>
                </main>
            </div>
        </FrontLayout>
    );
};

export default Terms;
