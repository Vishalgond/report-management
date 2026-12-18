import FrontLayout from "@/Layouts/FrontLayout";
import { Head } from "@inertiajs/react";
import React from "react";

const Privacy = () => {
    return (
        <FrontLayout>
            <Head title="Privacy Policy" />
            <div className="bg-gray-50 min-h-screen">
                <header className="bg-gray-500 text-white py-6">
                    <div className="container mx-auto px-4 text-center">
                        <h1 className="text-3xl font-bold">Privacy Policy</h1>
                        <p className="text-gray-300 mt-2">
                            Effective: April 29, 2025
                        </p>
                    </div>
                </header>

                <main className="container mx-auto px-4 py-16 space-y-16 text-gray-700 text-sm">
                    <section>
                        <h2 className="text-2xl font-bold mb-4">1. Overview</h2>
                        <p>
                            This Privacy Policy describes how we collect, use,
                            and protect your personal data when you visit or
                            interact with our website.
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            2. Data We Collect
                        </h2>
                        <ul className="list-disc pl-6 space-y-2">
                            <li>Name, email address, and contact info</li>
                            <li>Login details and user credentials</li>
                            <li>
                                Usage data like pages visited and interaction
                                logs
                            </li>
                            <li>Cookies and browser metadata</li>
                        </ul>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            3. How We Use Your Data
                        </h2>
                        <p>
                            We use your data to provide and improve our
                            services, personalize your experience, and
                            communicate important updates. We do not sell or
                            rent your data.
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            4. Your Rights
                        </h2>
                        <p>
                            You have the right to access, update, delete, or
                            limit the use of your personal data. Contact us at{" "}
                            <a
                                href="mailto:privacy@example.com"
                                className="text-blue-600 underline"
                            >
                                privacy@example.com
                            </a>
                            .
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">5. Cookies</h2>
                        <p>
                            We use cookies to enhance user experience and
                            analyze site traffic. You can control cookie
                            settings through your browser.
                        </p>
                    </section>

                    <section>
                        <h2 className="text-2xl font-bold mb-4">
                            6. Data Protection
                        </h2>
                        <p>
                            We implement strict security measures to protect
                            your data against unauthorized access or misuse.
                        </p>
                    </section>
                </main>
            </div>
        </FrontLayout>
    );
};

export default Privacy;
