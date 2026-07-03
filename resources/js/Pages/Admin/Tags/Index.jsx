import React from 'react';
import { Head, Link, router } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { Card, Table, Button, Badge } from 'react-bootstrap';
import { FaEdit, FaTrash, FaPlus } from 'react-icons/fa';

export default function Index({ tags }) {
    const handleDelete = (id) => {
        if (confirm('Are you sure you want to delete this tag?')) {
            router.delete(window.route('admin.tags.destroy', id));
        }
    };

    return (
        <AdminLayout>
            <Head title="Tags Management" />
            <div className="d-flex justify-content-between align-items-center mb-4">
                <h1 className="h3 text-gray-800 mb-0">Tags</h1>
                <Link href={window.route('admin.tags.create')} className="btn btn-primary">
                    <FaPlus className="me-2" /> Add Tag
                </Link>
            </div>
            <Card className="shadow mb-4">
                <Card.Header className="py-3">
                    <h6 className="m-0 font-weight-bold text-primary">Tags List</h6>
                </Card.Header>
                <Card.Body>
                    <Table responsive hover>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Color</th>
                                <th>Status</th>
                                <th>Customers</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {tags.data.map((tag) => (
                                <tr key={tag.id}>
                                    <td>{tag.name}</td>
                                    <td>
                                        <span style={{ backgroundColor: tag.color, padding: '5px 10px', borderRadius: '4px', color: '#fff' }}>
                                            {tag.color}
                                        </span>
                                    </td>
                                    <td><Badge bg={tag.status === 'active' ? 'success' : 'secondary'}>{tag.status}</Badge></td>
                                    <td>{tag.customers_count}</td>
                                    <td>
                                        <Link href={window.route('admin.tags.edit', tag.id)} className="btn btn-info btn-sm me-2 text-white"><FaEdit /></Link>
                                        <Button variant="danger" size="sm" onClick={() => handleDelete(tag.id)}><FaTrash /></Button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </Table>
                    {/* Pagination */}
                    <div className="d-flex justify-content-center mt-4">
                        {tags.links && tags.links.map((link, index) => (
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
