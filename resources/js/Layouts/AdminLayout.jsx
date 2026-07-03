import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import { Container, Navbar, Nav, Dropdown } from 'react-bootstrap';
import {
    FaBars, FaTachometerAlt, FaUsers, FaTags,
    FaBoxOpen, FaSignOutAlt, FaUser, FaShieldAlt,
    FaMoon, FaCog
} from 'react-icons/fa';

export default function AdminLayout({ children }) {
    const { auth } = usePage().props;
    const isAdmin = auth?.user?.is_admin;
    const [sidebarActive, setSidebarActive] = useState(true);

    const toggleSidebar = () => setSidebarActive(prev => !prev);

    const navItem = (href, pattern, icon, label) => (
        <li>
            <Link href={href} className={window.route().current(pattern) ? 'active' : ''}>
                {icon} <span>{label}</span>
            </Link>
        </li>
    );

    return (
        <div className="wrapper">
            {/* Sidebar */}
            <nav id="sidebar" style={{ marginLeft: sidebarActive ? '0' : 'calc(var(--sidebar-width) * -1)' }}>
                <div className="sidebar-header">
                    <Link href="/admin">
                        {isAdmin ? (
                            <><FaShieldAlt className="text-warning" /> CMS NT</>
                        ) : (
                            <><FaShieldAlt className="text-info" /> BOT MGR</>
                        )}
                    </Link>
                </div>
                <ul className="list-unstyled components">
                    <div className="menu-section-header">Main</div>
                    {navItem('/admin', 'admin.dashboard', <FaTachometerAlt />, 'Dashboard')}
                    
                    <div className="menu-section-header">Dịch Vụ</div>
                    {navItem('/admin/customers', 'admin.customers.*', <FaUser />, 'Khách hàng')}
                    
                    {/* Admin-only items */}
                    {isAdmin && (
                        <>
                            <div className="menu-section-header">Quản Lý</div>
                            {navItem('/admin/users', 'admin.users.*', <FaUsers />, 'Thành viên')}
                            {navItem('/admin/services', 'admin.services.*', <FaBoxOpen />, 'Dịch vụ')}
                            {navItem('/admin/tags', 'admin.tags.*', <FaTags />, 'Tags')}
                        </>
                    )}
                </ul>
            </nav>

            {/* Page Content */}
            <div id="content">
                <Navbar expand="lg" className="topbar">
                    <Container fluid>
                        <button type="button" className="btn btn-light" onClick={toggleSidebar}>
                            <FaBars />
                        </button>

                        <Nav className="ms-auto align-items-center gap-3">
                            <button className="btn btn-link text-secondary p-0"><FaUser size={20} /></button>
                            <button className="btn btn-link text-secondary p-0"><FaMoon size={20} /></button>
                            <button className="btn btn-link text-secondary p-0"><FaCog size={20} /></button>
                            <div className="vr d-none d-lg-flex h-100 mx-2 text-secondary"></div>
                            <Dropdown align="end">
                                <Dropdown.Toggle variant="light" id="dropdown-user" className="border-0 bg-transparent text-dark d-flex align-items-center gap-2 p-0">
                                    <div
                                        style={{
                                            width: 32, height: 32,
                                            borderRadius: '50%',
                                            background: 'linear-gradient(135deg, #667eea, #764ba2)',
                                            display: 'flex', alignItems: 'center', justifyContent: 'center',
                                            color: '#fff', fontWeight: 700, fontSize: 14,
                                        }}
                                    >
                                        {(auth?.user?.name || 'A').charAt(0).toUpperCase()}
                                    </div>
                                    <span className="d-none d-lg-inline">{auth?.user?.name || 'Admin'}</span>
                                </Dropdown.Toggle>
                                <Dropdown.Menu>
                                    <Dropdown.Header>
                                        <div className="small text-muted">{auth?.user?.email}</div>
                                        <div className="small fw-semibold">{isAdmin ? '⭐ Administrator' : '👤 User'}</div>
                                    </Dropdown.Header>
                                    <Dropdown.Divider />
                                    <Link href="/admin/logout" method="post" as="button" className="dropdown-item text-danger">
                                        <FaSignOutAlt className="me-2" /> Đăng xuất
                                    </Link>
                                </Dropdown.Menu>
                            </Dropdown>
                        </Nav>
                    </Container>
                </Navbar>

                <Container fluid className="px-4 py-3">
                    {children}
                </Container>
            </div>
        </div>
    );
}
