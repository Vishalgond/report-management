import Badge from "@/Components/Badge";
import clsx from "clsx";
import moment from "moment";

export default function Details({ request }) {
    return (
        <div>
            <div className="">
                <div className="space-y-3 text-sm text-gray-700">
                    <h4 className="text-lg font-bold mb-2">
                        Request Information
                    </h4>
                    <div>
                        <span className="font-semibold">Title:</span>{" "}
                        {request.title}
                    </div>
                    <div>
                        <span className="font-semibold">
                            Short Description:
                        </span>{" "}
                        {request.short_description}
                    </div>
                    <div>
                        <span className="font-semibold">Description:</span>{" "}
                        {request.description}
                    </div>
                    <div>
                        <span className="font-semibold">Status:</span>{" "}
                        <Badge
                            text={request.status_title}
                            color={request.status_color}
                        />
                        ,
                    </div>
                    <div>
                        <span className="font-semibold">Created At:</span>{" "}
                        <Badge
                            text={moment(request.created_at).format(
                                "MMMM Do YYYY, h:mm A"
                            )}
                            color="yellow"
                        />
                    </div>
                </div>
                <div
                    className={clsx(
                        "flex flex-col md:flex-row items-center gap-6 p-6 rounded-xl shadow-lg bg-white hover:shadow-2xl transition duration-300",
                        true && "md:flex-row-reverse"
                    )}
                >
                    <div className="space-y-3 text-sm text-gray-700 mt-4">
                        <h4 className="text-lg font-bold mb-2">
                            User Information
                        </h4>
                        <div>
                            <span className="font-semibold">Name:</span>{" "}
                            {request.user.name}
                        </div>
                        <div>
                            <span className="font-semibold">Email:</span>{" "}
                            {request.user.email}
                        </div>
                        <div>
                            <span className="font-semibold">Phone:</span>{" "}
                            {request.user.meta_phone}
                        </div>
                        <div>
                            <span className="font-semibold">City:</span>{" "}
                            {request.user.meta_city_name}
                        </div>
                        <div>
                            <span className="font-semibold">State:</span>{" "}
                            {request.user.meta_state_name}
                        </div>
                        <div>
                            <span className="font-semibold">Country:</span>{" "}
                            {request.user.meta_country_name}
                        </div>
                        <div>
                            <span className="font-semibold">Address:</span>{" "}
                            {request.user.full_address}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}
