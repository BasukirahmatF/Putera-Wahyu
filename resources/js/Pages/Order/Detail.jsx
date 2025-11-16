import React, { useEffect } from 'react'
import { isEmpty } from 'lodash'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import Button from '@/Components/Button'
import { Head, Link, useForm } from '@inertiajs/react'
import FormInput from '@/Components/FormInput'
import { formatDate, formatIDR } from '@/utils'
import TextArea from '@/Components/TextArea'

export default function Form(props) {
    const { order } = props

    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            flash={props.flash}
            page={'Order'}
            action={'#' + order.order_code}
            parent={route('order.index')}
        >
            <Head title={'Detail Order'} />

            <div>
                <div className="mx-auto sm:px-6 lg:px-8">
                    <div className="overflow-hidden p-4 shadow-sm sm:rounded-lg bg-white dark:bg-gray-800 flex flex-col ">
                        <div className="text-xl font-bold mb-4">{`Order #${order.order_code}`}</div>
                        <FormInput
                            name="order_code"
                            value={order.order_code}
                            label="Kode Pemesanan"
                            readOnly={true}
                        />
                        <FormInput
                            name="order_date_formated"
                            value={order.order_date_formated}
                            label="Tanggal"
                            readOnly={true}
                        />
                        <FormInput
                            name="customer.name"
                            value={`${order.customer.name} - ( ${order.customer.phone} )`}
                            label="Nama"
                            readOnly={true}
                        />
                        {/* <FormInput
                            name="total"
                            value={formatIDR(
                                +order.total_amount
                            )}
                            label="Total Order"
                            readOnly={true}
                        /> */}
                        <FormInput
                            name="total"
                            value={formatIDR(order.total_amount)}
                            label="Total Pembayaran"
                            readOnly={true}
                        />
                        {/* <FormInput
                            name="payment_channel"
                            value={order.payment_channel}
                            label="Payment Channel"
                            readOnly={true}
                        /> */}
                        <FormInput
                            name="payment_status"
                            value={order.payment_status_text}
                            label="Status Pembayaran"
                            readOnly={true}
                        />
                        {/* <FormInput
                            name="payment_type"
                            value={order.payment_type}
                            label="Payment Type"
                            readOnly={true}
                        /> */}

                        <div className="mt-2">
                            <label className="block mb-2 text-sm font-medium text-gray-900">
                                Item Order
                            </label>
                            <table className="w-full text-sm text-left text-gray-500 dark:text-gray-400 my-4">
                                <thead className="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                                    <tr>
                                        <th scope="col" className="py-3 px-6">
                                            Detail
                                        </th>
                                        <th scope="col" className="py-3 px-6">
                                            Quantity
                                        </th>
                                        <th scope="col" className="py-3 px-6">
                                            Date
                                        </th>
                                        <th scope="col" className="py-3 px-6">
                                            Subtotal
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {order.items.map((item) => (
                                        <tr
                                            className="bg-white border-b dark:bg-gray-800 dark:border-gray-700"
                                            key={item.id}
                                        >
                                            <td
                                                scope="row"
                                                className="py-4 px-6 font-medium text-gray-900 whitespace-nowrap dark:text-white"
                                            >
                                                <div
                                                    dangerouslySetInnerHTML={{
                                                        __html: `${item.detail}`,
                                                    }}
                                                ></div>
                                            </td>
                                            <td className="py-4 px-6">
                                                {item.quantity}
                                            </td>
                                            <td className="py-4 px-6">
                                                {formatDate(item.date)}
                                            </td>
                                            <td className="py-4 px-6">
                                                {formatIDR(
                                                    item.quantity * item.amount
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        <div className="my-8">
                            <Link
                                href={route('order.index')}
                                className="text-white bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5"
                            >
                                Kembali
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    )
}
