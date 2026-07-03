import React from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { Card, Form, Button, Row, Col } from 'react-bootstrap';

export default function Edit({ service }) {
    const { data, setData, put, processing, errors } = useForm({
        name: service.name || '',
        price: service.price || '',
        description: service.description || '',
        status: service.status || 'active',
    });

    const submit = (e) => {
        e.preventDefault();
        put(window.route('admin.services.update', service.id));
    };

    return (
        <AdminLayout>
            <Head title="Edit Service" />
            
            <div className="d-flex justify-content-between align-items-center mb-4">
                <h1 className="h3 text-gray-800 mb-0">Edit Service: {service.name}</h1>
                <Link href={window.route('admin.services.index')} className="btn btn-secondary">
                    Back to List
                </Link>
            </div>

            <Row>
                <Col md={12}>
                    <Card className="shadow-sm mb-4">
                        <Card.Header className="py-3">
                            <h6 className="m-0 font-weight-bold text-primary">Service Details</h6>
                        </Card.Header>
                        <Card.Body>
                            <Form onSubmit={submit}>
                                <Form.Group className="mb-3">
                                    <Form.Label>Name</Form.Label>
                                    <Form.Control
                                        type="text"
                                        value={data.name}
                                        onChange={e => setData('name', e.target.value)}
                                        isInvalid={!!errors.name}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.name}</Form.Control.Feedback>
                                </Form.Group>

                                <Form.Group className="mb-3">
                                    <Form.Label>Price</Form.Label>
                                    <Form.Control
                                        type="number"
                                        step="0.01"
                                        value={data.price}
                                        onChange={e => setData('price', e.target.value)}
                                        isInvalid={!!errors.price}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.price}</Form.Control.Feedback>
                                </Form.Group>

                                <Form.Group className="mb-3">
                                    <Form.Label>Status</Form.Label>
                                    <Form.Select 
                                        value={data.status}
                                        onChange={e => setData('status', e.target.value)}
                                        isInvalid={!!errors.status}
                                    >
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </Form.Select>
                                    <Form.Control.Feedback type="invalid">{errors.status}</Form.Control.Feedback>
                                </Form.Group>

                                <Form.Group className="mb-4">
                                    <Form.Label>Description</Form.Label>
                                    <Form.Control
                                        as="textarea"
                                        rows={3}
                                        value={data.description}
                                        onChange={e => setData('description', e.target.value)}
                                        isInvalid={!!errors.description}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.description}</Form.Control.Feedback>
                                </Form.Group>

                                <div className="text-end">
                                    <Button variant="primary" type="submit" disabled={processing}>
                                        {processing ? 'Saving...' : 'Update Service'}
                                    </Button>
                                </div>
                            </Form>
                        </Card.Body>
                    </Card>
                </Col>
            </Row>
        </AdminLayout>
    );
}
