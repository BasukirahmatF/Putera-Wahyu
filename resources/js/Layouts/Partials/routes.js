import {
    HiOutlineViewGrid,
    HiOutlineUser,
    HiOutlineNewspaper,
    HiOutlinePhotograph,
    HiClipboardList,
    HiUsers,
    HiOutlineTable,
    HiUserGroup,
    HiOutlineUserCircle,
    HiOutlineTruck,
    HiTemplate,
    HiOutlineTemplate,
    HiOutlineCash,
    HiOutlineCog,
    HiCash,
    HiOutlineGlobe,
    HiOutlineInformationCircle,
    HiOutlineCalendar,
} from 'react-icons/hi'
import { hasPermission } from '@/utils';
const auth = {
    user: {
      role: {
        permissions: [
          { name: 'view-user' },
          { name: 'view-role' },
        ]
      }
    }
  };
const canViewUser = hasPermission(auth, 'view-user')

export default [
    {
        name: 'Dashboard',
        show: true,
        icon: HiOutlineViewGrid,
        route: route('dashboard'),
        active: 'dashboard',
        permission: 'view-dashboard',
    },
    {
        name: 'Paket Tour',
        show: true,
        icon: HiOutlineGlobe,
        route: route('packages.index'),
        active: 'packages.*',
        permission: 'view-tour-package',
    },
    {
        name: 'Sewa Kendaraan',
        show: true,
        icon: HiOutlineTruck,
        route: route('car-rental.index'),
        active: 'car-rental.index',
        permission: 'view-car-rental',
    },
    {
        name: 'Akun Customer',
        show: true,
        icon: HiOutlineUserCircle,
        route: route('customer.index'),
        active: 'customer.index',
        permission: 'view-customer',
    },
  
    {
        name: 'Order',
        show: true,
        icon: HiOutlineCash,
        route: route('order.index'),
        active: 'order.*',
        permission: 'view-order',
    },
    {
        name: 'Tanggal Libur/Penuh',
        show: true,
        icon: HiOutlineCalendar,
        route: route('unavailable-date.index'),
        active: 'unavailable-date.*',
        permission: 'view-unavailable-date',
    },
    {
        name: 'Promo',
        show: true,
        icon: HiOutlineNewspaper,
        route: route('post.index'),
        active: 'post.*',
        permission: 'view-post',
    },
    {
        name: 'Halaman Lainnya',
        show: true,
        icon: HiOutlineTemplate,
        active: 'page.edit',
        items: [
            {
                name: 'Syarat dan Ketentuan',
                show: true,
                icon: HiTemplate,
                route: route('page.edit', { key: 'syarat&ketentuan' }),
                active: '#',
                permission: 'view-page',
            },
            {
                name: 'Kebijakan Privasi',
                show: true,
                icon: HiTemplate,
                route: route('page.edit', { key: 'privacy-policy' }),
                active: '#',
                permission: 'view-page',
            },
     
        ],
    },
    // {
    //     name: 'Galleri',
    //     show: true,
    //     icon: HiOutlinePhotograph,
    //     route: route('gallery.index'),
    //     active: 'gallery.index',
    //     permission: 'view-gallery',
    // },
    {
        name: 'Pusat Bantuan',
        show: true,
        icon: HiOutlineInformationCircle,
        route: route('faq.index'),
        active: 'faq.index',
        permission: 'view-faq',
    },
    {
        name: 'Custom Tour',
        show: true,
        icon: HiOutlineTable,
        route: route('booking.index'),
        active: 'faq.index',
        permission: 'view-faq',
    },
    {
        name: 'Pengaturan Umum',
        show: true,
        icon: HiOutlineCog,
        items: [
            {
                name: 'General',
                show: true,
                icon: HiOutlineCog,
                route: route('setting.general'),
                active: 'setting.general',
                permission: 'view-setting',
            },
            {
                name: 'Payment',
                show: true,
                icon: HiCash,
                route: route('setting.payment'),
                active: 'setting.payment',
                permission: 'view-setting',
            },
            
        ],
    },
    {
        name: 'User',
        show: canViewUser,
        icon: HiOutlineUser,
        items: [
            {
                name: 'Roles',
                show: hasPermission(auth, 'view-role'),
                icon: HiUserGroup,
                route: route('roles.index'),
                active: 'roles.*',
                permission: 'view-role',
            },
            {
                name: 'Users',
                show: canViewUser,
                icon: HiUsers,
                route: route('user.index'),
                active: 'user.index',
                permission: 'view-user',
            },
        ],
    },
]
