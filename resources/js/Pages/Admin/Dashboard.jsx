import React from 'react';
import { Head, usePage, Link } from '@inertiajs/react';
import AdminLayout from '../../Layouts/AdminLayout';
import { Row, Col, Card } from 'react-bootstrap';
import { FaUsers, FaBoxOpen, FaChartLine, FaBan, FaExclamationTriangle, FaFileCode, FaShieldAlt } from 'react-icons/fa';

export default function Dashboard({ stats }) {
    const { auth } = usePage().props;
    
    return (
        <AdminLayout>
            <Head title="Dashboard" />
            
            <div className="d-flex align-items-center justify-content-between mb-3 bg-white p-3 rounded shadow-sm border border-light">
                <div className="d-flex align-items-center gap-2">
                    <span className="text-primary fw-bold fs-5"><FaShieldAlt /> SHOPKEY</span> 
                    <span className="badge bg-primary rounded-pill">2.0.3</span>
                </div>
                <button className="btn btn-info btn-sm text-white">
                    Nhật ký update
                </button>
            </div>
            


            <Row className="mt-4">
                <Col xl={3} md={6} className="mb-4">
                    <Card className="card-stats border-top-warning h-100 py-2">
                        <Card.Body>
                            <div className="text-xs font-weight-bold text-secondary mb-2">
                                Tổng Số Users
                            </div>
                            <div className="h3 mb-0 font-weight-bold text-dark">
                                {stats?.userCount || 0}
                            </div>
                        </Card.Body>
                    </Card>
                </Col>
                
                <Col xl={3} md={6} className="mb-4">
                    <Card className="card-stats border-top-purple h-100 py-2">
                        <Card.Body>
                            <div className="text-xs font-weight-bold text-secondary mb-2">
                                Tổng Dịch Vụ
                            </div>
                            <div className="h3 mb-0 font-weight-bold text-dark">
                                {stats?.serviceCount || 0}
                            </div>
                        </Card.Body>
                    </Card>
                </Col>

                <Col xl={3} md={6} className="mb-4">
                    <Card className="card-stats border-top-success h-100 py-2">
                        <Card.Body>
                            <div className="text-xs font-weight-bold text-secondary mb-2">
                                Doanh Thu
                            </div>
                            <div className="h3 mb-0 font-weight-bold text-dark">
                                $0
                            </div>
                        </Card.Body>
                    </Card>
                </Col>
                
                <Col xl={3} md={6} className="mb-4">
                    <Card className="card-stats border-top-pink h-100 py-2">
                        <Card.Body>
                            <div className="text-xs font-weight-bold text-secondary mb-2">
                                Khách Hàng
                            </div>
                            <div className="h3 mb-0 font-weight-bold text-dark">
                                {stats?.customerCount || 0}
                            </div>
                        </Card.Body>
                    </Card>
                </Col>
            </Row>

            <Row>
                <Col lg={12}>
                    <Card className="shadow-sm mb-4">
                        <Card.Header className="py-3 bg-white border-bottom-0">
                            <h6 className="m-0 font-weight-bold text-primary">Tài Khoản Của Bạn</h6>
                        </Card.Header>
                        <Card.Body>
                            <p>Welcome, <strong>{auth.user.name}</strong>!</p>
                            <p><strong>Email:</strong> {auth.user.email}</p>
                            <p><strong>Role:</strong> {auth.user.role}</p>
                            {auth.user.ref_link && (
                                <p><strong>Referral Link:</strong> <a href={auth.user.ref_link} target="_blank" rel="noreferrer">{auth.user.ref_link}</a></p>
                            )}

                            <hr />
                            <h6 className="font-weight-bold text-primary mb-3">Kết nối Telegram</h6>
                            {auth.user.telegram_id ? (
                                <div className="alert alert-success d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>Đã kết nối với Telegram!</strong>
                                        <br />
                                        Username: @{auth.user.telegram_username || auth.user.telegram_id}
                                    </div>
                                    <Link href={window.route('admin.telegram.unlink')} method="post" as="button" className="btn btn-danger btn-sm">
                                        Huỷ liên kết
                                    </Link>
                                </div>
                            ) : (
                                <div className="alert alert-warning">
                                    <strong>Chưa kết nối Telegram!</strong>
                                    <p className="mb-2 mt-2">
                                        Vui lòng mở bot Telegram, gõ lệnh <code>/start</code> và cung cấp Token bên dưới để kết nối tài khoản của bạn:
                                    </p>
                                    <div className="d-flex align-items-center gap-2">
                                        <code className="fs-5 bg-light px-3 py-1 rounded border text-dark">{auth.user.telegram_key}</code>
                                    </div>
                                </div>
                            )}
                        </Card.Body>
                    </Card>
                </Col>
            </Row>
        </AdminLayout>
    );
}
