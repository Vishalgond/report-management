import React from "react";
import { Swiper, SwiperSlide } from "swiper/react";
import "swiper/css";
import FrontLayout from "@/Layouts/FrontLayout";
import { Head, Link } from "@inertiajs/react";

export default function HomePage() {
    return (
        <FrontLayout>
            <Head title="Home" />
            {/* Hero Banner with Slider */}
            <section className="h-[500px]">
                <Swiper loop autoplay={{ delay: 3000 }} className="h-full">
                    {[1, 2, 3].map((i) => (
                        <SwiperSlide key={i}>
                            <div
                                className="h-full bg-cover bg-center flex items-center justify-center text-white text-center"
                                style={{
                                    backgroundImage: `url(https://picsum.photos/seed/banner${i}/1600/600)`,
                                }}
                            >
                                <div className="bg-black bg-opacity-40 p-8 rounded">
                                    <h2 className="text-3xl font-bold mb-4">
                                        Welcome to Brandify {i}
                                    </h2>
                                    <p className="text-sm mb-6">
                                        Building brands that people love.
                                    </p>
                                    <button className="bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 text-sm">
                                        Learn More
                                    </button>
                                </div>
                            </div>
                        </SwiperSlide>
                    ))}
                </Swiper>
            </section>

            {/* About */}
            <section id="about" className="py-16 bg-white text-gray-700">
                <div className="container mx-auto px-4">
                    <h2 className="text-2xl font-bold text-center mb-10">
                        Who We Are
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
                            delivering engaging digital solutions. We specialize
                            in website design, app development, branding, and
                            marketing.
                        </p>
                    </div>
                </div>
            </section>

            {/* Features */}
            <section id="features" className="py-16 bg-gray-500">
                <div className="container mx-auto px-4">
                    <h2 className="text-2xl font-bold text-center mb-10">
                        What Makes Us Different
                    </h2>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6 text-center text-sm">
                        <div className="p-4 bg-white rounded shadow">
                            🚀 Fast Delivery
                        </div>
                        <div className="p-4 bg-white rounded shadow">
                            🎯 Focused Strategy
                        </div>
                        <div className="p-4 bg-white rounded shadow">
                            💡 Innovative Design
                        </div>
                    </div>
                </div>
            </section>

            {/* Requests */}
            <section id="requests" className="py-16 bg-white">
                <div className="container mx-auto px-4">
                    <h2 className="text-2xl font-bold text-center mb-10">
                        Our Requests
                    </h2>
                    <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
                        {[...Array(8)].map((_, i) => (
                            <Link key={i} href={"#"}>
                                <img
                                    src={`https://picsum.photos/seed/project${i}/200/150`}
                                    alt="Project"
                                    className="rounded shadow"
                                />
                            </Link>
                        ))}
                    </div>
                </div>
            </section>

            {/* Testimonials */}
            <section className="py-16 bg-gray-500 text-center text-gray-700">
                <div className="container mx-auto px-4">
                    <h2 className="text-2xl font-bold mb-10 text-black">
                        What Clients Say
                    </h2>
                    <Swiper spaceBetween={10} slidesPerView={1} loop>
                        {[...Array(3)].map((_, i) => (
                            <SwiperSlide key={i}>
                                <div className="bg-white p-6 rounded shadow mx-auto max-w-md">
                                    <p className="italic">
                                        "Brandify turned our vision into
                                        reality! Highly recommend."
                                    </p>
                                    <p className="mt-4 font-semibold">
                                        - Client {i + 1}
                                    </p>
                                </div>
                            </SwiperSlide>
                        ))}
                    </Swiper>
                </div>
            </section>

            {/* How It Works */}
            <section className="py-16 bg-white-500 text-gray-700">
                <div className="container mx-auto px-4 text-center">
                    <h2 className="text-2xl font-bold mb-10">How It Works</h2>
                    <div className="flex flex-col md:flex-row justify-center gap-6 text-sm text-gray-700">
                        <div>📝 Submit your idea</div>
                        <div>⚙️ We design and build</div>
                        <div>🚀 Launch and grow</div>
                    </div>
                </div>
            </section>

            {/* Blog */}
            <section id="blog" className="py-16 bg-gray-500">
                <div className="container mx-auto px-4">
                    <h2 className="text-2xl font-bold text-center mb-10">
                        Latest Insights
                    </h2>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                        {[...Array(3)].map((_, i) => (
                            <div
                                key={i}
                                className="bg-white p-4 rounded shadow"
                            >
                                <h3 className="font-semibold mb-2">
                                    Post {i + 1}
                                </h3>
                                <p>Summary of blog post {i + 1}...</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* Call to Action */}
            <section className="py-16 bg-white-700 text-black text-center">
                <h2 className="text-2xl font-bold mb-4">
                    Ready to Grow Your Business?
                </h2>
                <button className="bg-gray-500 text-white-700 px-6 py-2 rounded-full text-sm">
                    Contact Us Today
                </button>
            </section>
        </FrontLayout>
    );
}
