import React, { useEffect } from 'react';
import { Head, useForm } from '@inertiajs/react';
import { Container, Row, Col, Card, Form, Button, Alert } from 'react-bootstrap';

export default function Login() {
    const { data, setData, post, processing, errors, reset } = useForm({
        email: '',
        password: '',
        remember: false,
    });

    useEffect(() => {
        return () => {
            reset('password');
        };
    }, []);

    const submit = (e) => {
        e.preventDefault();
        post(window.route('admin.login.submit'));
    };

    return (
        <Container className="vh-100 d-flex justify-content-center align-items-center">
            <Head title="Admin Login" />
            <Row className="w-100 justify-content-center">
                <Col md={6} lg={4}>
                    <Card className="shadow-lg border-0 rounded-lg">
                        <Card.Header className="bg-primary text-white text-center py-4">
                            <h3 className="font-weight-light my-2">Admin Login</h3>
                        </Card.Header>
                        <Card.Body className="p-4">
                            {errors.email && (
                                <Alert variant="danger">
                                    {errors.email}
                                </Alert>
                            )}
                            <Form onSubmit={submit}>
                                <Form.Group className="mb-3" controlId="inputEmail">
                                    <Form.Label>Email Address</Form.Label>
                                    <Form.Control 
                                        type="email" 
                                        placeholder="name@example.com"
                                        value={data.email}
                                        onChange={(e) => setData('email', e.target.value)}
                                        isInvalid={!!errors.email}
                                        autoFocus
                                    />
                                </Form.Group>

                                <Form.Group className="mb-3" controlId="inputPassword">
                                    <Form.Label>Password</Form.Label>
                                    <Form.Control 
                                        type="password" 
                                        placeholder="Password"
                                        value={data.password}
                                        onChange={(e) => setData('password', e.target.value)}
                                        isInvalid={!!errors.password}
                                    />
                                </Form.Group>

                                <Form.Group className="mb-3" controlId="inputRemember">
                                    <Form.Check 
                                        type="checkbox" 
                                        label="Remember Password"
                                        checked={data.remember}
                                        onChange={(e) => setData('remember', e.target.checked)}
                                    />
                                </Form.Group>

                                <div className="d-grid gap-2 mt-4">
                                    <Button variant="primary" size="lg" type="submit" disabled={processing}>
                                        {processing ? 'Logging in...' : 'Login'}
                                    </Button>
                                </div>
                            </Form>
                        </Card.Body>
                    </Card>
                </Col>
            </Row>
        </Container>
    );
}
