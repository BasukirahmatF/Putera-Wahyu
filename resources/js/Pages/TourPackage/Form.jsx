import React, { useEffect, Suspense } from 'react';
import { isEmpty } from 'lodash';

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import FormInput from '@/Components/FormInput';
import Button from '@/Components/Button';
import { Head, useForm } from '@inertiajs/react';
import FormFile from '@/Components/FormFile';
import TextArea from '@/Components/TextArea';
import { HiPlusCircle, HiTrash } from 'react-icons/hi';
import { FileUploader } from './helper';
import { useModalState } from '@/hooks';
import { formatIDR } from '@/utils';

const TinyEditor  = React.lazy(() => import('@/Components/TinyMCE'));

export default function Form(props) {
    const { packages, csrf_token } = props

    const formModal = useModalState()

    const { data, setData, post, processing, errors } = useForm({
        name: '',
        location_package: '',
        day: '',
        body: '',
        image: '',
        price: '',
        diskon: '',
        is_publish: 0,
        image_url: '',
        images: [],
        prices: []
    })

    const handleOnChange = (event) => {
        setData(event.target.name, event.target.type === 'checkbox' ? (event.target.checked ? 1 : 0) : event.target.value);
    }

    const handleAddImage = (res) => {
        setData("images", data.images.concat({
            file_id: res.id,
            name: res.name,
            url: res.url,
        }))
    }

    const handleRemoveImage = (index) => {
        setData("images", data.images.filter((p, i) => i !== index))
    }

    const handleSubmit = () => {
        if(isEmpty(packages) === false) {
            post(route('packages.update', packages.id))
            return
        }
        post(route('packages.store'))
    }

    useEffect(() => {
        if(isEmpty(packages) === false) {
            setData({
                name: packages.name,
                // title: packages.title,
                location_package: packages.location_package,
                day: packages.day,
                body: packages.body,
                price: (+packages.price).toFixed(0),
                diskon: packages.diskon,
                is_publish: packages.is_publish,
                image_url: packages.image_url,
                images: packages.images,
                prices: packages.prices,
            })
        }
    }, [packages]) 

    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            flash={props.flash}
            page={"Tour Packages"}
            action={"Form"}
            parent={route('packages.index')}
        >
            <Head title="Tour Package" />
            <div className="mx-auto sm:px-6 lg:px-8">
                <div className="p-4 shadow-sm sm:rounded-lg bg-white dark:bg-gray-800 flex flex-col">
                    <div className='text-xl font-bold mb-4'>Paket Tour</div>
                    <FormInput
                        name="name"
                        value={data.name}
                        onChange={handleOnChange}
                        label="Nama Destinasi/Tour/Event"
                        error={errors.name}
                    />
                        <FormInput
                        name="location_package"
                        value={data.location_package}
                        onChange={handleOnChange}
                        label="Lokasi"
                        error={errors.location_package}
                    />
                      <FormInput
                        type="number"
                        name="day"
                        value={data.day}
                        onChange={handleOnChange}
                        label="Jumlah Hari"
                        error={errors.day}
                    />
                    <FormInput
                        type="number"
                        name="price"
                        value={data.price}
                        onChange={handleOnChange}
                        label="Harga"
                        error={errors.price}
                    />
                    <FormInput
                        type="number"
                        name="diskon"
                        value={data.diskon}
                        onChange={handleOnChange}
                        label="Diskon Harga (satuan persen)"
                        error={errors.diskon}
                    />
                    <FormFile
                        label={'Cover Gambar'}
                        onChange={e => setData('image', e.target.files[0])}
                        error={errors.image}
                        preview={
                            isEmpty(data.image_url) === false &&
                            <img src={data.image_url} className="mb-1 h-24 w-full object-cover" alt="preview"/>
                        }
                    />
                    <div className='mb-2 w-full flex-none'>
                        <label>Gambar</label>
                        <div className='flex flex-nowrap space-x-1 overflow-x-scroll'>
                            {data.images.map((img, i) => (
                                <img src={img.url} className='w-44 max-h-32 object-cover hover:opacity-70' alt={img.name} key={img.file_id} onClick={() => handleRemoveImage(i)}/>
                            ))}
                            <div 
                                className='w-44 bg-slate-200 flex-none flex items-center justify-center' 
                                style={{
                                    minHeight: '6rem',
                                }}
                                onClick={() => FileUploader(handleAddImage, csrf_token)}
                            >
                                <HiPlusCircle className='w-10 h-10'/>
                            </div>
                        </div>
                    </div>
                    
                    <div className='py-4'>
                        <Suspense fallback={<div>Loading...</div>}>
                            <TinyEditor
                                value={data.body}
                                init={{
                                    height: 500,
                                    // menubar: false,
                                    menubar: 'file edit view insert format tools table help',
                                    plugins: 'preview importcss searchreplace autolink directionality code visualblocks visualchars fullscreen image link media codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap emoticons',
                                    toolbar_mode: 'scrolling',
                                    toolbar: 'undo redo | insertfile image media link | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | charmap emoticons | fullscreen  preview save print | ltr rtl | anchor codesample',
                                }}
                                onEditorChange={(newValue, editor) => {
                                    setData("body", editor.getContent());
                                }}
                            />
                        </Suspense>
                    </div>
                   
                    <div className='my-4'>
                        <div className='mb-1 text-sm'>Status </div>
                        <select className="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" onChange={handleOnChange} value={+data.is_publish} name="is_publish">
                            <option value={0}>Draft</option>
                            <option value={1}>Publish</option>
                        </select>
                    </div>

                    <div className='mt-8'>
                        <Button
                            onClick={handleSubmit}
                            processing={processing} 
                        >
                            Simpan
                        </Button>
                    </div>
                </div>
            </div>
          
        </AuthenticatedLayout>
    );
}