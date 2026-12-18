import { Edit, Trash2 } from "lucide-react"; // optional: icons from lucide-react
import clsx from "clsx";
import moment from "moment";
import Badge from "@/Components/Badge";

export default function ProgressList({
    request,
    handleDelete,
    handleStatus,
    openEditModal,
    front = true,
}) {
    return (
        <div className="">
            <div className="space-y-8">
                {request.activity.map((item, index) => (
                    <div
                        key={index}
                        className={clsx(
                            "flex flex-col md:flex-row items-center gap-6 p-6 rounded-xl shadow-lg bg-white hover:shadow-2xl transition duration-300",
                            index % 2 !== 0 && "md:flex-row-reverse"
                        )}
                    >
                        {/* Image or Icon Side */}
                        <div className="flex-shrink-0 w-full md:w-1/3">
                            {item.all_attachments.map((img) => {
                                return (
                                    <img
                                        key={img}
                                        src={img || "/default-request.png"}
                                        alt={item.title}
                                        className="rounded-xl w-full h-48 object-cover mb-2"
                                    />
                                );
                            })}
                        </div>

                        {/* Content Side */}
                        <div className="flex-grow w-full md:w-2/3">
                            <h2 className="text-xl font-semibold mb-1">
                                {item.title}
                            </h2>
                            <p className="text-gray-700 mb-2">
                                {item.short_description}
                            </p>
                            <div className="text-sm text-gray-500 space-y-1">
                                <p>
                                    <strong>Created:</strong>{" "}
                                    {moment(item.created_at).format(
                                        "MMMM Do YYYY, h:mm A"
                                    )}
                                </p>

                                <p>
                                    <strong>Status:</strong>{" "}
                                    <Badge
                                        text={request.status_title}
                                        color={request.status_color}
                                    />
                                </p>
                            </div>

                            <div className="space-y-3 text-sm text-gray-700 mt-4">
                                <h4 className="text-lg font-bold mb-2">
                                    User Information
                                </h4>
                                <div>
                                    <span className="font-semibold">Name:</span>{" "}
                                    {item.user.name}
                                </div>
                                <div>
                                    <span className="font-semibold">
                                        Email:
                                    </span>{" "}
                                    {item.user.email}
                                </div>
                                <div>
                                    <span className="font-semibold">
                                        Phone:
                                    </span>{" "}
                                    {item.user.meta_phone}
                                </div>
                                {item.user.employee?.deparment && (
                                    <>
                                        <div>
                                            <span className="font-semibold">
                                                Department:
                                            </span>{" "}
                                            {item.user.employee.deparment}
                                        </div>
                                    </>
                                )}
                                <div>
                                    <span className="font-semibold">
                                        Address:
                                    </span>{" "}
                                    {item.user.full_address}
                                </div>
                            </div>

                            <div className="text-sm text-gray-500 space-y-1 mt-4">
                                <p>
                                    <strong>Progress Details:</strong>{" "}
                                    {item.short_description}
                                </p>
                            </div>

                            {!front && (
                                <>
                                    <div className="mt-4 flex flex-col sm:flex-row items-center gap-4">
                                        {/* Toggle */}
                                        <label className="flex items-center gap-2">
                                            <input
                                                type="checkbox"
                                                checked={
                                                    item.publicly === "yes"
                                                }
                                                onChange={() =>
                                                    handleStatus(
                                                        item.id,
                                                        item.publicly === "yes"
                                                            ? "no"
                                                            : "yes",
                                                        item.status
                                                    )
                                                }
                                                className="toggle-checkbox"
                                            />
                                            <span className="text-sm">
                                                <Badge
                                                    text={
                                                        item.publicly === "yes"
                                                            ? "Yes"
                                                            : "No"
                                                    }
                                                    color={
                                                        item.publicly === "yes"
                                                            ? "green"
                                                            : "red"
                                                    }
                                                />
                                            </span>
                                        </label>

                                        {/* Dropdown */}
                                        <select
                                            value={item.status}
                                            onChange={(e) =>
                                                handleStatus(
                                                    item.id,
                                                    item.publicly,
                                                    e.target.value
                                                )
                                            }
                                            className="border rounded px-3 py-1 text-sm"
                                        >
                                            <option value="requested">
                                                Requested
                                            </option>
                                            <option value="pending">
                                                Pending
                                            </option>
                                            <option value="inprogress">
                                                In Progress
                                            </option>
                                            <option value="hold">Hold</option>
                                            <option value="completed">
                                                Completed
                                            </option>
                                            <option value="cancle">
                                                Cancle
                                            </option>
                                        </select>
                                    </div>
                                    {/* Action Icons */}
                                    <div className="mt-4 flex gap-4">
                                        <button
                                            onClick={() => openEditModal(item)}
                                            className="flex items-center gap-1 text-blue-600 hover:text-blue-800 transition"
                                        >
                                            <Edit size={18} />
                                            Edit
                                        </button>
                                        <button
                                            onClick={() =>
                                                handleDelete(item.id)
                                            }
                                            className="flex items-center gap-1 text-red-600 hover:text-red-800 transition"
                                        >
                                            <Trash2 size={18} />
                                            Delete
                                        </button>
                                    </div>
                                </>
                            )}
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}
