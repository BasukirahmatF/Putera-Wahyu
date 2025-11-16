import React, { useEffect, Suspense } from 'react';
import { isEmpty } from 'lodash';

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import FormInput from '@/Components/FormInput';
import Button from '@/Components/Button';
import { Head, useForm } from '@inertiajs/react';
import FormFile from '@/Components/FormFile';

export default function Form(props) {
    const { post: content } = props

    const {data, setData, post, processing, errors} = useForm({
        title: '',
        image: '',
        is_publish: 0,
        image_url: ''
    })

    const handleOnChange = (event) => {
        setData(event.target.name, event.target.type === 'checkbox' ? (event.target.checked ? 1 : 0) : event.target.value);
    }


    const handleSubmit = () => {
        if(isEmpty(content) === false) {
            post(route('post.update', content.id))
            return
        }
        post(route('post.store'))
    }

    useEffect(() => {
        if(isEmpty(content) === false) {
            setData({
                title: content.title,
                is_publish: content.is_publish,
                image_url: content.image_url
            })
        }
    }, [content]) 

    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            flash={props.flash}
            page={"Blog"}
            action={"Post"}
            parent={route('post.index')}
        >
            <Head title="Post" />

            <div>
                <div className="mx-auto sm:px-6 lg:px-8">
                    <div className="overflow-hidden p-4 shadow-sm sm:rounded-lg bg-white dark:bg-gray-800 flex flex-col ">
                        <div className='text-xl font-bold mb-4'>Post</div>
                        <FormInput
                            name="title"
                            value={data.title}
                            onChange={handleOnChange}
                            label="Title"
                            error={errors.title}
                        />
                        <FormFile
                            label={'Cover Image'}
                            onChange={e => setData('image', e.target.files[0])}
                            error={errors.image}
                            preview={
                                isEmpty(data.image_url) === false &&
                                <img src={data.image_url} className="mb-1 h-24 w-full object-cover" alt="preview"/>
                            }
                        />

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
            </div>
        </AuthenticatedLayout>
    );
}