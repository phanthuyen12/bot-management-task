import React from 'react';
import { Head, useForm, Link } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { Card, Form, Button, Row, Col } from 'react-bootstrap';

export default function Create() {
    const { data, setData, post, processing, errors } = useForm({
        name: '',
        email: '',
        phone: '',
        password: '',
        role: 'user',
        status: 'active',
    });

    const submit = (e) => {
        e.preventDefault();
        post(window.route('admin.users.store'));
    };

    return (
        <AdminLayout>
            <Head title="Create User" />
            
            <div className="d-flex justify-content-between align-items-center mb-4">
                <h1 className="h3 text-gray-800 mb-0">Create User</h1>
                <Link href={window.route('admin.users.index')} className="btn btn-secondary">
                    Back to List
                </Link>
            </div>

            <Row className="justify-content-center">
                <Col md={8}>
                    <Card className="shadow mb-4">
                        <Card.Header className="py-3">
                            <h6 className="m-0 font-weight-bold text-primary">User Details</h6>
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
                                    <Form.Label>Email</Form.Label>
                                    <Form.Control
                                        type="email"
                                        value={data.email}
                                        onChange={e => setData('email', e.target.value)}
                                        isInvalid={!!errors.email}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.email}</Form.Control.Feedback>
                                </Form.Group>

                                <Form.Group className="mb-3">
                                    <Form.Label>Phone</Form.Label>
                                    <Form.Control
                                        type="text"
                                        value={data.phone}
                                        onChange={e => setData('phone', e.target.value)}
                                        isInvalid={!!errors.phone}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.phone}</Form.Control.Feedback>
                                </Form.Group>

                                <Form.Group className="mb-3">
                                    <Form.Label>Password</Form.Label>
                                    <Form.Control
                                        type="password"
                                        value={data.password}
                                        onChange={e => setData('password', e.target.value)}
                                        isInvalid={!!errors.password}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.password}</Form.Control.Feedback>
                                </Form.Group>

                                <Row>
                                    <Col md={6}>
                                        <Form.Group className="mb-3">
                                            <Form.Label>Role</Form.Label>
                                            <Form.Select 
                                                value={data.role}
                                                onChange={e => setData('role', e.target.value)}
                                                isInvalid={!!errors.role}
                                            >
                                                <option value="user">User</option>
                                                <option value="admin">Admin</option>
                                            </Form.Select>
                                            <Form.Control.Feedback type="invalid">{errors.role}</Form.Control.Feedback>
                                        </Form.Group>
                                    </Col>
                                    <Col md={6}>
                                        <Form.Group className="mb-3">
                                            <Form.Label>Status</Form.Label>
                                            <Form.Select 
                                                value={data.status}
                                                onChange={e => setData('status', e.target.value)}
                                                isInvalid={!!errors.status}
                                            >
                                                <option value="active">Active</option>
                                                <option value="inactive">Inactive</option>
                                                <option value="locked">Locked</option>
                                            </Form.Select>
                                            <Form.Control.Feedback type="invalid">{errors.status}</Form.Control.Feedback>
                                        </Form.Group>
                                    </Col>
                                </Row>

                                <div className="text-end">
                                    <Button variant="primary" type="submit" disabled={processing}>
                                        {processing ? 'Saving...' : 'Save User'}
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
