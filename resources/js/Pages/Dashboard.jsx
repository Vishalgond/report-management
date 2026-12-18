import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, usePage } from '@inertiajs/react';

export default function Dashboard() {
    const data = usePage().props.data;   

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Dashboard
                </h2>
            }
        >
            <Head title="Dashboard" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div className="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                        <div className="p-6 text-gray-900">
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-4">
      {data.map((item, index) => (
        <div
          key={index}
          className={`rounded-xl shadow-sm p-4 flex items-center gap-4 hover:shadow-md transition ${item.bg}`}
        >
          <div>
            <p className="text-sm text-gray-600">{item.title}</p>
            <h3 className="text-xl font-bold">{item.count}</h3>
          </div>
        </div>
      ))}
    </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
