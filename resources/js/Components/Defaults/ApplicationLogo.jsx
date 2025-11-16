import React from 'react'
import logo from '@/Assets/logo.png'

export default function ApplicationLogo({ className }) {
    if (import.meta.env.VITE_BUILD_OPT !== 'pwts') {
    }
    return <img src={logo} alt="logo" className={className} />
}
