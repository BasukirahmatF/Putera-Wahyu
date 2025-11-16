import React, { useEffect, Suspense } from 'react';
import { isEmpty } from 'lodash';

import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import Button from '@/Components/Button';
import { Head, useForm } from '@inertiajs/react';
import TextArea from '@/Components/TextArea';
import FormInput from '@/Components/FormInput';

const TinyEditor  = React.lazy(() => import('@/Components/TinyMCE'));

export default function Form(props) {
    const { faq } = props

    const {data, setData, post, processing, errors} = useForm({
        question: '',
        answer: '',
    })

    const handleOnChange = (event) => {
        setData(event.target.name, event.target.type === 'checkbox' ? (event.target.checked ? 1 : 0) : event.target.value);
    }

    const handleSubmit = () => {
        if(isEmpty(faq) === false) {
            post(route('faq.update', faq))
            return
        }
        post(route('faq.store'))
    }

    useEffect(() => {
        if(isEmpty(faq) === false) {
            setData({
                question: faq.question,
                answer: faq.answer,
            })
        }
    }, [faq]) 

    return (
        <AuthenticatedLayout
            auth={props.auth}
            errors={props.errors}
            flash={props.flash}
            page={"Faq"}
            action={"Question"}
            parent={route('faq.index')}
        >
            <Head title={"Form"} />

            <div>
                <div className="mx-auto sm:px-6 lg:px-8">
                    <div className="overflow-hidden p-4 shadow-sm sm:rounded-lg bg-white dark:bg-gray-800 flex flex-col ">
                        <div className='text-xl font-bold mb-4'>{"Pusat Bantuan"}</div>
                        <FormInput
                            name="question"
                            value={data.question}
                            onChange={handleOnChange}
                            label="Pertanyaan"
                            error={errors.question}
                        />
                           <TextArea
                            name="answer"
                            value={data.answer}
                            onChange={handleOnChange}
                            label="Uraian"
                            error={errors.answer}
                        />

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