import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { Card, Table, Button, Badge } from 'react-bootstrap';
import { FaEdit, FaTrash, FaPlus } from 'react-icons/fa';

export default function Index({ services }) {
    const handleDelete = (id) => {
        if (confirm('Are you sure you want to delete this service?')) {
            router.delete(window.route('admin.services.destroy', id));
        }
    };

    return (
        <AdminLayout>
            <Head title="Services Management" />
            <div className="d-flex justify-content-between align-items-center mb-4">
                <h1 className="h3 text-gray-800 mb-0">Services</h1>
                <Link href={window.route('admin.services.create')} className="btn btn-primary">
                    <FaPlus className="me-2" /> Add Service
                </Link>
            </div>
            <Card className="shadow mb-4">
                <Card.Header className="py-3">
                    <h6 className="m-0 font-weight-bold text-primary">Services List</h6>
                </Card.Header>
                <Card.Body>
                    <Table responsive hover>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Customers</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {services.data.map((service) => (
                                <tr key={service.id}>
                                    <td>{service.name}</td>
                                    <td>${service.price || '0.00'}</td>
                                    <td><Badge bg={service.status === 'active' ? 'success' : 'secondary'}>{service.status}</Badge></td>
                                    <td>{service.customers_count}</td>
                                    <td>
                                        <Link href={window.route('admin.services.edit', service.id)} className="btn btn-info btn-sm me-2 text-white"><FaEdit /></Link>
                                        <Button variant="danger" size="sm" onClick={() => handleDelete(service.id)}><FaTrash /></Button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </Table>
                    {/* Pagination */}
                    <div className="d-flex justify-content-center mt-4">
                        {services.links && services.links.map((link, index) => (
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
