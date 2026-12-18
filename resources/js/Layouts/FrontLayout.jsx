import ApplicationLogo from "@/Components/ApplicationLogo";
import useToastifyHooks from "@/Hooks/useToastifyHooks";
import { Link, usePage } from "@inertiajs/react";

export default function FrontLayout({ children }) {
    const user = usePage().props.auth.user;
    useToastifyHooks();

    return (
        <div className="flex flex-col min-h-screen font-sans">
            {/* Header */}
            <header className="bg-gray-700 text-white sticky top-0 z-50 text-sm">
                <div className="container mx-auto flex justify-between items-center p-4">
                    <Link href="/">
                        <ApplicationLogo className="h-10 w-10 fill-current text-gray-500" />
                    </Link>
                    <nav className="space-x-3 hidden md:flex">
                        <Link href={route("home")} className="hover:underline">
                            Home
                        </Link>
                        <Link href={route("about")} className="hover:underline">
                            About
                        </Link>
                        <Link
                            href={route("requests")}
                            className="hover:underline"
                        >
                            Requests
                        </Link>
                        <Link
                            href={route("contact")}
                            className="hover:underline"
                        >
                            Contact
                        </Link>
                        {user ? (
                            <Link
                                href={route("dashboard")}
                                className="hover:underline"
                            >
                                Dashboard
                            </Link>
                        ) : (
                            <Link
                                href={route("login")}
                                className="hover:underline"
                            >
                                Login
                            </Link>
                        )}
                    </nav>
                </div>
            </header>

            {children}

            {/* Footer */}
            <footer className="bg-gray-900 text-gray-400 py-10 text-center text-sm">
                <div className="container mx-auto space-y-4">
                    <div className="flex flex-wrap justify-center gap-6">
                        <Link href={route("home")} className="hover:text-white">
                            Home
                        </Link>
                        <Link
                            href={route("about")}
                            className="hover:text-white"
                        >
                            About
                        </Link>
                        <Link
                            href={route("requests")}
                            className="hover:text-white"
                        >
                            Requests
                        </Link>
                        <Link
                            href={route("contact")}
                            className="hover:text-white"
                        >
                            Contact
                        </Link>
                        <Link
                            href={route("privacy")}
                            className="hover:text-white"
                        >
                            Privacy Policy
                        </Link>
                        <Link
                            href={route("terms")}
                            className="hover:text-white"
                        >
                            Terms and Conditions
                        </Link>
                    </div>
                    <p>
                        &copy; {new Date().getFullYear()} Brandify. All rights
                        reserved.
                    </p>
                </div>
            </footer>
        </div>
    );
}
