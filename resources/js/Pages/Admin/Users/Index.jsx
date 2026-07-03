import React, { useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { Card, Table, Button, Badge, Form, InputGroup } from 'react-bootstrap';
import { FaPlus, FaEdit, FaTrash, FaSearch } from 'react-icons/fa';

export default function Index({ users, search }) {
    const [searchTerm, setSearchTerm] = useState(search || '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(window.route('admin.users.index'), { search: searchTerm }, { preserveState: true });
    };

    const handleDelete = (id) => {
        if (confirm('Are you sure you want to delete this user?')) {
            router.delete(window.route('admin.users.destroy', id));
        }
    };

    return (
        <AdminLayout>
            <Head title="Users Management" />
            
            <div className="d-flex justify-content-between align-items-center mb-4">
                <h1 className="h3 text-gray-800 mb-0">Users</h1>
                <Link href={window.route('admin.users.create')} className="btn btn-primary">
                    <FaPlus className="me-2" /> Add User
                </Link>
            </div>

            <Card className="shadow mb-4">
                <Card.Header className="py-3 d-flex justify-content-between align-items-center">
                    <h6 className="m-0 font-weight-bold text-primary">Users List</h6>
                    <Form onSubmit={handleSearch} className="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <InputGroup>
                            <Form.Control
                                type="text"
                                placeholder="Search for..."
                                value={searchTerm}
                                onChange={(e) => setSearchTerm(e.target.value)}
                            />
                            <Button variant="primary" type="submit">
                                <FaSearch />
                            </Button>
                        </InputGroup>
                    </Form>
                </Card.Header>
                <Card.Body>
                    <Table responsive hover>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Ref Code</th>
                                <th>Customers</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {users.data.length > 0 ? (
                                users.data.map((user) => (
                                    <tr key={user.id}>
                                        <td>{user.name}</td>
                                        <td>{user.email}</td>
                                        <td>
                                            <Badge bg={user.role === 'admin' ? 'danger' : 'secondary'}>
                                                {user.role}
                                            </Badge>
                                        </td>
                                        <td>
                                            <Badge bg={user.status === 'active' ? 'success' : (user.status === 'inactive' ? 'warning' : 'danger')}>
                                                {user.status}
                                            </Badge>
                                        </td>
                                        <td>{user.ref_code}</td>
                                        <td>{user.customers_count}</td>
                                        <td>
                                            <Link href={route('admin.users.edit', user.id)} className="btn btn-sm btn-info me-2 text-white">
                                                <FaEdit />
                                            </Link>
                                            <Button variant="danger" size="sm" onClick={() => handleDelete(user.id)}>
                                                <FaTrash />
                                            </Button>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="7" className="text-center">No users found.</td>
                                </tr>
                            )}
                        </tbody>
                    </Table>
                    
                    {/* Pagination - Simple approach for now */}
                    <div className="d-flex justify-content-center mt-4">
                        {users.links.map((link, index) => (
                            <Link 
                                key={index} 
                                href={link.url || '#'}
                                className={`btn btn-sm mx-1 ${link.active ? 'btn-primary' : 'btn-outline-primary'} ${!link.url ? 'disabled' : ''}`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ))}
                    </div>
                </Card.Body>
            </Card>
        </AdminLayout>
    );
}
