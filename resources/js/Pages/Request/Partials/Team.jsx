import Badge from "@/Components/Badge";
import moment from "moment";

export default function Team({ request }) {
    
    return (
        <div>
            <h2 className="text-xl font-bold mb-2">Request Teams Members</h2>
            <div className="">
                <div className="overflow-x-auto">
                    <table className="min-w-full table-auto border rounded shadow text-sm">
                        <thead className="bg-gray-100">
                            <tr>
                                <th className="px-4 py-2 border">ID</th>
                                <th className="px-4 py-2 border">Profile</th>
                                <th className="px-4 py-2 border">Name</th>
                                <th className="px-4 py-2 border">Email</th>
                                <th className="px-4 py-2 border">Phone</th>
                                <th className="px-4 py-2 border">Address</th>
                                <th className="px-4 py-2 border">Department</th>
                                <th className="px-4 py-2 border">Involved On</th>
                                <th className="px-4 py-2 border">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {request.users.map((user, index) => (
                                <tr
                                    key={index}
                                    className="text-center hover:bg-gray-50"
                                >
                                    <td className="px-4 py-2 border">
                                        {index+1}
                                    </td>
                                    <td className="px-4 py-2 border">
                                        {user.name}
                                    </td>
                                    <td className="px-4 py-2 border">
                                        {user.name}
                                    </td>
                                    <td className="px-4 py-2 border">
                                        {user.email}
                                    </td>
                                    <td className="px-4 py-2 border">
                                        {user.meta_phone}
                                    </td>
                                    <td className="px-4 py-2 border">
                                        {user.full_address}
                                    </td>
                                    <td className="px-4 py-2 border">
                                        {user.employee?.department && (
                                            <Badge
                                                text={user.employee.department.name}
                                                color="yellow"
                                            />
                                        )}
                                    </td>
                                    <td className="px-4 py-2 border">
                                        <Badge
                                            text={moment(
                                                user.created_at
                                            ).format("MMMM Do YYYY, h:mm A")}
                                            color="yellow"
                                        />
                                    </td>
                                    <td className="px-4 py-2 border">
                                        <Badge text={user.deleted_at ? 'In Active' : 'Active'} color={user.deleted_at ? "red" : "green"} />
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    );
}
