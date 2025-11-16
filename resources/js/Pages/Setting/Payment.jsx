import React from 'react'
import { Head, router, useForm } from '@inertiajs/react'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import FormInput from '@/Components/FormInput'
import FormFile from '@/Components/FormFile'
import Button from '@/Components/Button'
import Checkbox from '@/Components/Checkbox'
import { extractValue } from './utils'
export default function Payment(props) {
    const { setting, midtrans_notification_url } = props

    const { data, setData, post, processing, errors } = useForm({
        midtrans_client_key: extractValue(setting, 'midtrans_client_key'),
        midtrans_merchant_id: extractValue(setting, 'midtrans_merchant_id'),
        midtrans_server_key: extractValue(setting, 'midtrans_server_key'),
        midtrans_logo: extractValue(setting, 'midtrans_logo'),
        midtrans_logo_file: null,
    })

    const handleOnChange = (event) => {
        setData(
            event.target.name,
            event.target.type === 'checkbox'
                ? event.target.checked
                    ? 1
                    : 0
                : event.target.value
        )
    }

    const handleSubmit = () => {
        post(route('setting.update-payment'), {
            onSuccess: () => {
                setTimeout(() => router.get(route(route().current())), 3000)
            },
        })
    }

    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            flash={props.flash}
            page={'Setting'}
            action={'Payment'}
            parent={route(route().current())}
        >
            <Head title="Payment" />

            <div>
                <div className="mx-auto sm:px-6 lg:px-8">
                    <div className="overflow-hidden p-4 shadow-sm sm:rounded-lg bg-white dark:bg-gray-800 flex flex-col">
                        <div className="border border-gray-200 rounded-lg p-5">
                            <div className="mb-4">
                                <h3 className='text-xl font-bold'> Midtrans </h3>
                                <p className='text-gray-500 text-sm'>Disesuaikan pada konfigurasi Akun Midtrans</p>
                            </div>
                            <FormInput
                                name="midtrans_server_key"
                                value={data.midtrans_server_key}
                                onChange={handleOnChange}
                                label="Server Key"
                                error={errors.midtrans_server_key}
                            />
                            <FormInput
                                name="midtrans_client_key"
                                value={data.midtrans_client_key}
                                onChange={handleOnChange}
                                label="Client Key"
                                error={errors.midtrans_client_key}
                            />
                            <FormInput
                                name="midtrans_merchant_id"
                                value={data.midtrans_merchant_id}
                                onChange={handleOnChange}
                                label="Merchant ID"
                                error={errors.midtrans_merchant_id}
                            />
                            <FormFile
                                label={'Logo'}
                                onChange={(e) =>
                                    setData(
                                        'midtrans_logo_file',
                                        e.target.files[0]
                                    )
                                }
                                error={errors.midtrans_logo_file}
                                preview={
                                    <img
                                        src={`${data.midtrans_logo}`}
                                        className="w-40 mb-1"
                                        alt="site logo"
                                    />
                                }
                            />
                            <FormInput
                                value={midtrans_notification_url}
                                label="Notification URL"
                                readOnly={true}
                            />
                        </div>
                   
                        <div className="mt-2"></div>

                        <div className="mt-2">
                            <Button
                                onClick={handleSubmit}
                                processing={processing}
                            >
                                Simpan
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    )
}
