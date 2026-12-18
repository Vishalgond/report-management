import FrontLayout from "@/Layouts/FrontLayout";
import React from "react";
import InputError from "@/Components/InputError";
import InputLabel from "@/Components/InputLabel";
import PrimaryButton from "@/Components/PrimaryButton";
import TextInput from "@/Components/TextInput";
import { Head, useForm } from "@inertiajs/react";
import TextareaInput from "@/Components/TextareaInput";

const Contact = () => {
    const { data, setData, post, processing, errors, reset } = useForm({
        name: "",
        email: "",
        phone: "",
        message: "",
    });

    const submit = (e) => {
        e.preventDefault();

        post(route("contact.post"), {
            onFinish: () => reset(),
        });
    };

    return (
        <FrontLayout>
            <Head title="Contact Us" />
            <div className="text-gray-800">
                {/* Hero */}
                <header className="bg-gray-500 text-white py-16 text-center">
                    <h1 className="text-4xl font-bold mb-4">Get in Touch</h1>
                    <p className="text-lg">
                        We'd love to hear from you! Contact us anytime.
                    </p>
                </header>

                {/* Contact Form */}
                <section className="py-16 px-4 max-w-5xl mx-auto">
                    <div className="bg-white p-8 rounded-lg">
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <form onSubmit={submit}>
                                <h2 className="text-2xl font-bold mb-6">
                                    Send us a message
                                </h2>
                                <div>
                                    <InputLabel htmlFor="name" value="Name" />
                                    <TextInput
                                        id="name"
                                        name="name"
                                        value={data.name}
                                        className="mt-1 block w-full"
                                        autoComplete="username"
                                        isFocused={true}
                                        onChange={(e) =>
                                            setData("name", e.target.value)
                                        }
                                    />
                                    <InputError
                                        message={errors.name}
                                        className="mt-2"
                                    />
                                </div>

                                <div className="mt-2">
                                    <InputLabel htmlFor="email" value="Email" />
                                    <TextInput
                                        id="email"
                                        type="email"
                                        name="email"
                                        value={data.email}
                                        className="mt-1 block w-full"
                                        autoComplete="username"
                                        isFocused={true}
                                        onChange={(e) =>
                                            setData("email", e.target.value)
                                        }
                                    />
                                    <InputError
                                        message={errors.email}
                                        className="mt-2"
                                    />
                                </div>

                                <div className="mt-2">
                                    <InputLabel htmlFor="phone" value="Phone" />
                                    <TextInput
                                        id="phone"
                                        name="phone"
                                        value={data.phone}
                                        className="mt-1 block w-full"
                                        autoComplete="username"
                                        isFocused={true}
                                        onChange={(e) =>
                                            setData("phone", e.target.value)
                                        }
                                    />
                                    <InputError
                                        message={errors.phone}
                                        className="mt-2"
                                    />
                                </div>

                                <div className="mt-2">
                                    <InputLabel
                                        htmlFor="message"
                                        value="message"
                                    />
                                    <TextareaInput
                                        id="message"
                                        name="message"
                                        value={data.message}
                                        className="mt-1 block w-full"
                                        autoComplete="username"
                                        isFocused={true}
                                        onChange={(e) =>
                                            setData("message", e.target.value)
                                        }
                                    />
                                    <InputError
                                        message={errors.message}
                                        className="mt-2"
                                    />
                                </div>

                                <div className="mt-4 flex items-center justify-end">
                                    <PrimaryButton
                                        className="ms-4"
                                        disabled={processing}
                                    >
                                        Send
                                    </PrimaryButton>
                                </div>
                            </form>
                            <section className="">
                                <div className="max-w-5xl mx-auto">
                                    <h2 className="text-2xl font-bold mb-6">
                                        Find Us on the Map
                                    </h2>
                                    <div className="w-full h-96 bg-gray-300 rounded-lg flex items-center justify-center text-gray-600">
                                        [ Google Map Embed or Image Placeholder
                                        ]
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </section>

                {/* Contact Info */}
                <section className="bg-gray-300 py-16 px-4">
                    <div className="max-w-5xl mx-auto grid md:grid-cols-3 gap-10 text-center">
                        <div>
                            <h3 className="text-xl font-semibold mb-2">
                                Address
                            </h3>
                            <p className="">
                                1234 Web Avenue
                                <br />
                                Tech City, 56789
                            </p>
                        </div>
                        <div>
                            <h3 className="text-xl font-semibold mb-2">
                                Phone
                            </h3>
                            <p className="">+1 (555) 123-4567</p>
                        </div>
                        <div>
                            <h3 className="text-xl font-semibold mb-2">
                                Email
                            </h3>
                            <p className="">support@example.com</p>
                        </div>
                    </div>
                </section>
            </div>
        </FrontLayout>
    );
};

export default Contact;
