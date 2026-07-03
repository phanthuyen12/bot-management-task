import React from 'react';
import { Head, useForm, Link, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { Card, Form, Button, Row, Col, Badge, Alert } from 'react-bootstrap';
import { FaLock } from 'react-icons/fa';

export default function Edit({ customer, users, tags, services, statuses, isAdmin }) {
    const { data, setData, put, processing, errors } = useForm({
        full_name:   customer.full_name   || '',
        email:       customer.email       || '',
        phone:       customer.phone       || '',
        service_id:  customer.service_id  || '',
        ref_user_id: customer.ref_user_id || '',
        status:      customer.status      || 'new',
        note:        customer.note        || '',
        tag_ids:     customer.tags ? customer.tags.map(t => t.id) : [],
    });

    const submit = (e) => {
        e.preventDefault();
        if (!isAdmin) return;
        put(window.route('admin.customers.update', customer.id));
    };

    const toggleTag = (tagId) => {
        if (!isAdmin) return;
        setData('tag_ids', data.tag_ids.includes(tagId)
            ? data.tag_ids.filter(id => id !== tagId)
            : [...data.tag_ids, tagId]
        );
    };

    const readonlyProps = isAdmin ? {} : { disabled: true, readOnly: true };

    return (
        <AdminLayout>
            <Head title={isAdmin ? 'Edit Customer' : 'View Customer'} />

            <div className="d-flex justify-content-between align-items-center mb-4">
                <h1 className="h3 mb-0">
                    {isAdmin ? 'Chỉnh sửa' : 'Xem thông tin'}: <span className="text-primary">{customer.full_name}</span>
                </h1>
                <Link href={window.route('admin.customers.index')} className="btn btn-outline-secondary btn-sm">
                    ← Quay lại
                </Link>
            </div>

            {!isAdmin && (
                <Alert variant="info" className="d-flex align-items-center gap-2 mb-4">
                    <FaLock />
                    <span>Bạn chỉ có quyền <strong>xem</strong> thông tin khách hàng này. Liên hệ Admin để chỉnh sửa.</span>
                </Alert>
            )}

            <Form onSubmit={submit}>
                <Row>
                    {/* Left column */}
                    <Col md={8}>
                        <Card className="shadow mb-4">
                            <Card.Header className="py-3">
                                <h6 className="m-0 fw-bold text-primary">Thông tin cơ bản</h6>
                            </Card.Header>
                            <Card.Body>
                                <Form.Group className="mb-3">
                                    <Form.Label>Họ tên *</Form.Label>
                                    <Form.Control
                                        type="text"
                                        value={data.full_name}
                                        onChange={e => setData('full_name', e.target.value)}
                                        isInvalid={!!errors.full_name}
                                        {...readonlyProps}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.full_name}</Form.Control.Feedback>
                                </Form.Group>

                                <Row>
                                    <Col md={6}>
                                        <Form.Group className="mb-3">
                                            <Form.Label>Số điện thoại *</Form.Label>
                                            <Form.Control
                                                type="text"
                                                value={data.phone}
                                                onChange={e => setData('phone', e.target.value)}
                                                isInvalid={!!errors.phone}
                                                {...readonlyProps}
                                            />
                                            <Form.Control.Feedback type="invalid">{errors.phone}</Form.Control.Feedback>
                                        </Form.Group>
                                    </Col>
                                    <Col md={6}>
                                        <Form.Group className="mb-3">
                                            <Form.Label>Email</Form.Label>
                                            <Form.Control
                                                type="email"
                                                value={data.email}
                                                onChange={e => setData('email', e.target.value)}
                                                isInvalid={!!errors.email}
                                                {...readonlyProps}
                                            />
                                            <Form.Control.Feedback type="invalid">{errors.email}</Form.Control.Feedback>
                                        </Form.Group>
                                    </Col>
                                </Row>

                                <Form.Group className="mb-3">
                                    <Form.Label>Ghi chú</Form.Label>
                                    <Form.Control
                                        as="textarea"
                                        rows={3}
                                        value={data.note}
                                        onChange={e => setData('note', e.target.value)}
                                        isInvalid={!!errors.note}
                                        {...readonlyProps}
                                    />
                                    <Form.Control.Feedback type="invalid">{errors.note}</Form.Control.Feedback>
                                </Form.Group>
                            </Card.Body>
                        </Card>
                    </Col>

                    {/* Right column */}
                    <Col md={4}>
                        <Card className="shadow mb-4">
                            <Card.Header className="py-3">
                                <h6 className="m-0 fw-bold text-primary">Phân loại</h6>
                            </Card.Header>
                            <Card.Body>
                                <Form.Group className="mb-3">
                                    <Form.Label>Trạng thái</Form.Label>
                                    <Form.Select
                                        value={data.status}
                                        onChange={e => setData('status', e.target.value)}
                                        isInvalid={!!errors.status}
                                        disabled={!isAdmin}
                                    >
                                        {Object.entries(statuses).map(([k, v]) => (
                                            <option key={k} value={k}>{v}</option>
                                        ))}
                                    </Form.Select>
                                </Form.Group>

                                <Form.Group className="mb-3">
                                    <Form.Label>Dịch vụ</Form.Label>
                                    <Form.Select
                                        value={data.service_id}
                                        onChange={e => setData('service_id', e.target.value)}
                                        disabled={!isAdmin}
                                    >
                                        <option value="">-- Chưa chọn --</option>
                                        {services.map(s => (
                                            <option key={s.id} value={s.id}>{s.name}</option>
                                        ))}
                                    </Form.Select>
                                </Form.Group>

                                {isAdmin && (
                                    <Form.Group className="mb-3">
                                        <Form.Label>Người giới thiệu</Form.Label>
                                        <Form.Select
                                            value={data.ref_user_id}
                                            onChange={e => setData('ref_user_id', e.target.value)}
                                        >
                                            <option value="">-- Không có --</option>
                                            {users.map(u => (
                                                <option key={u.id} value={u.id}>{u.name}</option>
                                            ))}
                                        </Form.Select>
                                    </Form.Group>
                                )}

                                {!isAdmin && customer.referral_user && (
                                    <Form.Group className="mb-3">
                                        <Form.Label>Người giới thiệu</Form.Label>
                                        <Form.Control readOnly value={customer.referral_user?.name || '-'} />
                                    </Form.Group>
                                )}
                            </Card.Body>
                        </Card>

                        {/* Tags card */}
                        <Card className="shadow mb-4">
                            <Card.Header className="py-3">
                                <h6 className="m-0 fw-bold text-primary">Tags</h6>
                            </Card.Header>
                            <Card.Body>
                                <div className="d-flex flex-wrap gap-2">
                                    {tags.map(tag => {
                                        const selected = data.tag_ids.includes(tag.id);
                                        return (
                                            <span
                                                key={tag.id}
                                                onClick={() => toggleTag(tag.id)}
                                                className="badge rounded-pill"
                                                style={{
                                                    backgroundColor: selected ? (tag.color || '#4e73df') : '#e9ecef',
                                                    color: selected ? '#fff' : '#495057',
                                                    padding: '6px 12px',
                                                    fontSize: '0.8rem',
                                                    cursor: isAdmin ? 'pointer' : 'default',
                                                    border: selected ? 'none' : '1px solid #dee2e6',
                                                    transition: 'all 0.2s',
                                                    userSelect: 'none',
                                                }}
                                            >
                                                {tag.name}
                                            </span>
                                        );
                                    })}
                                    {tags.length === 0 && (
                                        <span className="text-muted small">Chưa có tag nào.</span>
                                    )}
                                </div>
                                {isAdmin && (
                                    <div className="mt-2 small text-muted">Click để chọn/bỏ tag</div>
                                )}
                            </Card.Body>
                        </Card>

                        {isAdmin && (
                            <div className="d-grid">
                                <Button variant="primary" type="submit" disabled={processing} size="lg">
                                    {processing ? 'Đang lưu...' : '💾 Lưu thay đổi'}
                                </Button>
                            </div>
                        )}
                    </Col>
                </Row>
            </Form>
        </AdminLayout>
    );
}
