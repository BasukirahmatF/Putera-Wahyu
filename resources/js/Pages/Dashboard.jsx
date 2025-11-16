import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';

export default function Dashboard(props) {
    const { order_total, order_today, order_pending, orders } = props;

    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            flash={props.flash}
            page={'Dashboard'}
            action={''}
        >
            <Head title="Dashboard" />

            <div>
                <div className="mx-auto sm:px-6 lg:px-8 mt-2">
                    <div className="px-2 w-full grid grid-cols-2 md:grid-cols-4 gap-2">
                        <div className="p-4 overflow-hidden shadow sm:rounded-lg bg-lime-200 dark:bg-gray-800">
                            <div className="text-xl">Jumlah Pesanan</div>
                            <div className="text-2xl font-bold">{order_total}</div>
                        </div>
                        <div className="p-4 overflow-hidden shadow sm:rounded-lg bg-blue-200 dark:bg-gray-800">
                            <div className="text-xl">Pesanan Harian</div>
                            <div className="text-2xl font-bold">{order_today}</div>
                        </div>
                        <div className="p-4 overflow-hidden shadow sm:rounded-lg bg-white dark:bg-gray-800">
                            <div className="text-xl">Pesanan Dalam Proses</div>
                            <div className="text-2xl font-bold">{order_pending}</div>
                        </div>
                    </div>

                    <div className="overflow-hidden p-2 mt-6">
                        <h2 className="text-lg font-mediumbold text-current mb-2">Daftar Pesanan Terbaru</h2>
                        <div className="overflow-auto">
                            <table className="w-full text-sm text-left text-gray-500 dark:text-gray-400 mb-4">
                                <thead className="text-xs text-gray-700 uppercase bg-gray-300 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" className="py-3 px-6">
                                            Order
                                        </th>
                                        <th scope="col" className="py-3 px-6">
                                            Customer
                                        </th>
                                        <th scope="col" className="py-3 px-6">
                                            Tanggal
                                        </th>
                                        <th scope="col" className="py-3 px-6">
                                            Pembayaran
                                        </th>
                                        <th scope="col" className="py-3 px-6" />
                                    </tr>
                                </thead>
                                <tbody>
                                    {orders.map((order) => (
                                        <tr
                                            className="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                                            key={order.id}
                                        >
                                            <td
                                                scope="row"
                                                className="py-4 px-6 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                            >
                                                #{order.order_code}
                                            </td>
                                            <td className="py-4 px-6">
                                                {order.passenger_name}
                                            </td>
                                            <td className="py-4 px-6">
                                                {order.order_date_formated}
                                            </td>
                                            <td
                                                className={`py-4 px-6 ${order.payment_status_color}`}
                                            >
                                                {order.payment_status_text}
                                            </td>
                                            <td className="py-4 px-6 flex justify-end">
                                                <Link
                                                    href={route(
                                                        'order.show',
                                                        order
                                                    )}
                                                    className="text-blue-600 hover:underline"
                                                >
                                                    Detail
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
