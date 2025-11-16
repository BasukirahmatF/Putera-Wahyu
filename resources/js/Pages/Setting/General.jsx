import React from 'react'
import { Head, router, useForm } from '@inertiajs/react'

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout'
import FormInput from '@/Components/FormInput'
import Button from '@/Components/Button'
import TextArea from '@/Components/TextArea'
import FormFile from '@/Components/FormFile'
import Checkbox from '@/Components/Checkbox'
import { extractValue } from './utils'

export default function General(props) {
    const { data, setData, post, reset, processing, errors } = useForm({
        site_name: extractValue(props.setting, 'G_SITE_NAME'),
        site_address: extractValue(props.setting, 'G_SITE_ADDRESS'),
        whatsapp_url: extractValue(props.setting, 'G_WHATSAPP_URL'),
        logo: null,
        site_logo: extractValue(props.setting, 'G_SITE_LOGO'),
        slide1: null,
        site_slide1: extractValue(props.setting, 'G_LANDING_SLIDE_1'),
        slide2: null,
        site_slide2: extractValue(props.setting, 'G_LANDING_SLIDE_2'),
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
        post(route('setting.update-general'), {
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
            action={'General'}
            parent={route(route().current())}
        >
            <Head title="General" />

            <div>
                <div className="mx-auto sm:px-6 lg:px-8">
                    <div className="overflow-hidden p-4 shadow-sm sm:rounded-lg bg-white dark:bg-gray-800 flex flex-col">
                    <div className="text-xl font-bold mb-4">General</div>
                        <FormInput
                            name="site_name"
                            value={data.site_name}
                            onChange={handleOnChange}
                            label="Nama Travel"
                            error={errors.site_name}
                        />
                        <TextArea
                            name="site_address"
                            value={data.site_address}
                            onChange={handleOnChange}
                            label="Alamat Travel"
                            error={errors.site_address}
                        />

                        <FormFile
                            label={'Logo Travel'}
                            onChange={(e) => setData('logo', e.target.files[0])}
                            error={errors.logo}
                            preview={
                                <img
                                    src={`${data.site_logo}`}
                                    className="w-40 mb-1"
                                    alt="site logo"
                                />
                            }
                        />

                        <FormFile
                            label={'Banner Gambar 1'}
                            onChange={(e) =>
                                setData('slide1', e.target.files[0])
                            }
                            error={errors.slide1}
                            preview={
                                <img
                                    src={`${data.site_slide1}`}
                                    className="w-full h-32 object-cover mb-1"
                                    alt="site logo"
                                />
                            }
                        />
                        <FormFile
                            label={'Banner Gambar 2'}
                            onChange={(e) =>
                                setData('slide2', e.target.files[0])
                            }
                            error={errors.slide2}
                            preview={
                                <img
                                    src={`${data.site_slide2}`}
                                    className="w-full h-32 object-cover mb-1"
                                    alt="site logo"
                                />
                            }
                        />
                        <div className="border-2 rounded-lg p-2 mb-4">
                        <FormInput
                            name="whatsapp_url"
                            value={data.whatsapp_url}
                            onChange={handleOnChange}
                            label="Nomor Whatsapp"
                            placeholder="http://wa.me/isikan nomor hp anda"
                            error={errors.whatsapp_url}
                        />
                        </div>
                        <div className="mt-4">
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
