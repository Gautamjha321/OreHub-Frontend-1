import React from 'react';
import {
    Layout as AntLayout,
    Row,
    Col,
    Input,
    Form,
    Button,
} from 'antd';
import { FaEnvelope } from "react-icons/fa6";
import Layout from '../components/Header.jsx';
import Footer from '../components/Footer.jsx';
import ForgotPassword from '../assets/image/ForgotPassword.png';
import Successfully from '../assets/image/successfully.png';

const { Content } = AntLayout;

const successfully  = () => {
    const onFinish = (values) => {
        console.log('Form Submitted:', values);
    };

    return (
        <>
            <Layout />
            <AntLayout className="fixed-content">
                <div className="login--page">
                    <Row gutter={[16, 16]}>
                        <Col xs={24} md={12}>
                            <div
                                className="login--box"
                                style={{
                                    backgroundImage: `url('${ForgotPassword}')`,
                                    backgroundSize: 'cover',
                                    backgroundRepeat: 'no-repeat',
                                    backgroundPosition: 'center',
                                    height: '550px',
                                    borderRadius: '12px',
                                }}
                            >
                                
                            </div>
                        </Col>

                        <Col xs={24} md={12}>
                            <div className="login--input-box" style={{display:"flex", flexDirection:"column", justifyContent:"center",}}>
                                <img style={{width:40, marginBottom:10,}} src={Successfully} alt="Successfully" />
                                <h5>Your Password Successfully Changed</h5>
                                <p>Sign in to your account with your new password</p>

                                <Form
                                    name="login-form"
                                    layout="vertical"
                                    onFinish={onFinish}
                                >
                                  

                                    <Form.Item>
                                        <Button
                                            className="submit-btn"
                                            type="submit"
                                            htmlType="submit"
                                            block
                                        >
                                            Sign in
                                        </Button>
                                    </Form.Item>
                                </Form>
                            </div>
                        </Col>
                    </Row>
                </div>
            </AntLayout>
            <Footer />
        </>
    );
};

export default successfully ;
