export default function Attachments({request}) {

    return (
        <div>
            <h2 className="text-xl font-bold mb-2">Request Attachments</h2>
            <div className="">
                {!request.all_attachments.length && <p className="text-gray-500 italic">No images available.</p>}
                <div className={`grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 bg-white p-4 rounded ${request.all_attachments.length && 'shadow'}`}>
                    {request.all_attachments.map((img, index) => (
                        <div
                            key={index}
                            className="border rounded overflow-hidden shadow-sm"
                        >
                            <img
                                src={img}
                                alt={`Product image ${index + 1}`}
                                className="w-full h-40 object-cover hover:scale-105 transition-transform duration-300"
                            />
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}
