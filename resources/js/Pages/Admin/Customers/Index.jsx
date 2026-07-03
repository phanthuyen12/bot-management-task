import React, { useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import AdminLayout from '../../../Layouts/AdminLayout';
import { Card, Table, Button, Badge, Form, Row, Col } from 'react-bootstrap';
import { FaEdit, FaTrash, FaFilter, FaEye } from 'react-icons/fa';

export default function Index({ customers, users, tags, services, statuses, filters, stats, isAdmin }) {
    const [searchParams, setSearchParams] = useState({
        search:     filters.search     || '',
        user_id:    filters.user_id    || '',
        status:     filters.status     || '',
        service_id: filters.service_id || '',
        tag_id:     filters.tag_id     || '',
    });

    const handleFilterChange = (key, value) => {
        setSearchParams(prev => ({ ...prev, [key]: value }));
    };

    const applyFilters = (e) => {
        e.preventDefault();
        router.get(window.route('admin.customers.index'), searchParams, { preserveState: true });
    };

    const handleDelete = (id) => {
        if (confirm('Bạn có chắc muốn xoá khách hàng này?')) {
            router.delete(window.route('admin.customers.destroy', id));
        }
    };

    const statusVariant = {
        new:           'primary',
        converted:     'success',
        spam:          'danger',
        potential:     'info',
        contacted:     'warning',
        consulting:    'secondary',
        not_interested:'dark',
    };

    return (
        <AdminLayout>
            <Head title="Customers Management" />

            <div className="d-flex justify-content-between align-items-center mb-4">
                <h1 className="h3 mb-0">Customers</h1>
            </div>

            {/* Stats */}
            <Row className="mb-4">
                {[
                    { label: 'Tổng', value: stats.total,     color: 'primary' },
                    { label: 'Mới',  value: stats.new,       color: 'info'    },
                    { label: 'Đã mua',value: stats.converted, color: 'success' },
                    { label: 'Spam', value: stats.spam,      color: 'danger'  },
                ].map(s => (
                    <Col md={3} key={s.label}>
                        <Card className={`border-left-${s.color} shadow h-100 py-2`}>
                            <Card.Body>
                                <div className={`text-xs font-weight-bold text-${s.color} text-uppercase mb-1`}>{s.label}</div>
                                <div className="h5 mb-0 font-weight-bold">{s.value}</div>
                            </Card.Body>
                        </Card>
                    </Col>
                ))}
            </Row>

            <Card className="shadow mb-4">
                {/* Filter */}
                <Card.Header className="py-3">
                    <Form onSubmit={applyFilters}>
                        <Row className="g-2 align-items-end">
                            <Col md={3}>
                                <Form.Label className="small mb-1">Tìm kiếm</Form.Label>
                                <Form.Control
                                    size="sm"
                                    type="text"
                                    placeholder="Tên, SĐT, Email"
                                    value={searchParams.search}
                                    onChange={e => handleFilterChange('search', e.target.value)}
                                />
                            </Col>
                            <Col md={2}>
                                <Form.Label className="small mb-1">Trạng thái</Form.Label>
                                <Form.Select size="sm" value={searchParams.status} onChange={e => handleFilterChange('status', e.target.value)}>
                                    <option value="">Tất cả</option>
                                    {Object.entries(statuses).map(([k, v]) => (
                                        <option key={k} value={k}>{v}</option>
                                    ))}
                                </Form.Select>
                            </Col>
                            <Col md={2}>
                                <Form.Label className="small mb-1">Dịch vụ</Form.Label>
                                <Form.Select size="sm" value={searchParams.service_id} onChange={e => handleFilterChange('service_id', e.target.value)}>
                                    <option value="">Tất cả</option>
                                    {services.map(s => <option key={s.id} value={s.id}>{s.name}</option>)}
                                </Form.Select>
                            </Col>
                            <Col md={2}>
                                <Form.Label className="small mb-1">Tag</Form.Label>
                                <Form.Select size="sm" value={searchParams.tag_id} onChange={e => handleFilterChange('tag_id', e.target.value)}>
                                    <option value="">Tất cả</option>
                                    {tags.map(t => <option key={t.id} value={t.id}>{t.name}</option>)}
                                </Form.Select>
                            </Col>
                            {isAdmin && (
                                <Col md={2}>
                                    <Form.Label className="small mb-1">Người giới thiệu</Form.Label>
                                    <Form.Select size="sm" value={searchParams.user_id} onChange={e => handleFilterChange('user_id', e.target.value)}>
                                        <option value="">Tất cả</option>
                                        {users.map(u => <option key={u.id} value={u.id}>{u.name}</option>)}
                                    </Form.Select>
                                </Col>
                            )}
                            <Col md={1}>
                                <Button variant="primary" size="sm" type="submit" className="w-100">
                                    <FaFilter />
                                </Button>
                            </Col>
                        </Row>
                    </Form>
                </Card.Header>

                <Card.Body className="p-0">
                    <Table responsive hover className="mb-0">
                        <thead className="table-light">
                            <tr>
                                <th>Khách hàng</th>
                                <th>Liên hệ</th>
                                <th>Dịch vụ</th>
                                <th>Tags</th>
                                <th>Trạng thái</th>
                                {isAdmin && <th>Người GT</th>}
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            {customers.data.length > 0 ? customers.data.map(customer => (
                                <tr key={customer.id}>
                                    <td className="fw-semibold">{customer.full_name}</td>
                                    <td>
                                        <div>{customer.phone}</div>
                                        <div className="small text-muted">{customer.email}</div>
                                    </td>
                                    <td>{customer.service?.name || <span className="text-muted">-</span>}</td>
                                    <td>
                                        <div className="d-flex flex-wrap gap-1">
                                            {customer.tags && customer.tags.length > 0
                                                ? customer.tags.map(tag => (
                                                    <span
                                                        key={tag.id}
                                                        className="badge rounded-pill"
                                                        style={{
                                                            backgroundColor: tag.color || '#6c757d',
                                                            fontSize: '0.7rem',
                                                            padding: '4px 8px',
                                                        }}
                                                    >
                                                        {tag.name}
                                                    </span>
                                                ))
                                                : <span className="text-muted small">-</span>
                                            }
                                        </div>
                                    </td>
                                    <td>
                                        <Badge bg={statusVariant[customer.status] || 'secondary'} className="rounded-pill">
                                            {statuses[customer.status] || customer.status}
                                        </Badge>
                                    </td>
                                    {isAdmin && (
                                        <td className="small">{customer.referral_user?.name || <span className="text-muted">-</span>}</td>
                                    )}
                                    <td>
                                        {isAdmin ? (
                                            <>
                                                <Link href={window.route('admin.customers.edit', customer.id)} className="btn btn-sm btn-info me-1 text-white">
                                                    <FaEdit />
                                                </Link>
                                                <Button variant="danger" size="sm" onClick={() => handleDelete(customer.id)}>
                                                    <FaTrash />
                                                </Button>
                                            </>
                                        ) : (
                                            <Link href={window.route('admin.customers.edit', customer.id)} className="btn btn-sm btn-outline-secondary">
                                                <FaEye className="me-1" /> Xem
                                            </Link>
                                        )}
                                    </td>
                                </tr>
                            )) : (
                                <tr>
                                    <td colSpan={isAdmin ? 7 : 6} className="text-center py-4 text-muted">
                                        Không có khách hàng nào.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </Table>

                    {/* Pagination */}
                    <div className="d-flex justify-content-center py-3">
                        {customers.links.map((link, i) => (
                            <Link
                                key={i}
                                href={link.url || '#'}
                                className={`btn btn-sm mx-1 ${link.active ? 'btn-primary' : 'btn-outline-primary'} ${!link.url ? 'disabled opacity-50' : ''}`}
                                dangerouslySetInnerHTML={{ __html: link.label }}
                            />
                        ))}
                    </div>
                </Card.Body>
            </Card>
        </AdminLayout>
    );
}
