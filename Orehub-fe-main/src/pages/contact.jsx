import React from 'react'
import { Col, Row, Form, Input, Button, Select, message, Flex, Layout as AntLayout, } from 'antd';
import Layout from '../components/Header.jsx';
import Footer from '../components/Footer.jsx';
import Testimonial from "../components/testimonial.jsx";
import Email from '../assets/image/email.png';
import Phone from '../assets/image/phone.png';
import Home from '../assets/image/home.png';

const { Option } = Select;
const { Content } = AntLayout;
const contact = () => {
    const [form] = Form.useForm();

    const onFinish = (values) => {
        console.log('Form Values:', values);
        message.success('Message sent successfully!');
        form.resetFields();
    };
    return (
        <>
            <Layout />
            <section
                className='banner--h5k8g63n9'
            >
                <Content className="fixed-content">
                    <div className="hero-content">
                        <h1>Contact Us</h1>
                    </div>
                </Content>
            </section>

            <Content className="fixed-content">
                <Row>
                    <Col xs={2} sm={4} md={8} lg={8} xl={8}>
                        <div className='contact'>
                            <Flex align='center' gap={20}>
                                <div>
                                    <img width={50} src={Email} alt="Email" />
                                </div>
                                <div>
                                    <h5>Email Address</h5>
                                    <p>Sent mail asap anytime</p>
                                </div>
                            </Flex>
                            <div className='email'>
                                <p>ooh@gmail.com</p>
                                <p>odishaooh@gmail.com</p>
                            </div>
                        </div>
                    </Col>
                    <Col xs={20} sm={16} md={8} lg={8} xl={8}>
                        <div className='contact'>
                            <Flex align='center' gap={20}>
                                <div>
                                    <img width={50} src={Phone} alt="phone" />
                                </div>
                                <div>
                                    <h5>Phone Number</h5>
                                    <p>call us asap anytime</p>
                                </div>
                            </Flex>
                            <div className='email'>
                                <p>+91 8328 893 195</p>
                                <p>+91 8328 893 195</p>
                            </div>
                        </div>
                    </Col>
                    <Col xs={2} sm={4} md={8} lg={8} xl={8}>
                        <div className='contact'>
                            <Flex align='center' gap={20}>
                                <div>
                                    <img width={50} src={Home} alt="home" />
                                </div>
                                <div>
                                    <h5>Office Address</h5>
                                    <p>Sent mail asap anytime</p>
                                </div>
                            </Flex>
                            <div className='email'>
                                <p>Bhubaneswar, </p>
                                <p>Odisha</p>
                            </div>
                        </div>
                    </Col>
                </Row>

                <div className='map'>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3742.1016633315103!2d85.8219648752368!3d20.296058681176216!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMjDCsDE3JzQ1LjgiTiA4NcKwNDknMjguMyJF!5e0!3m2!1sen!2sin!4v1751521880098!5m2!1sen!2sin"
                        width="100%"
                        height="450"
                        style={{ border: 0 }}
                        allowFullScreen
                        loading="lazy"
                        referrerPolicy="no-referrer-when-downgrade"
                        title="Google Map"
                    />
                </div>

                <div className='Need--Help'>
                    <h2>Needs Help? Let’s Get in Touch</h2>
                    <Form
                        form={form}
                        layout="vertical"
                        onFinish={onFinish}
                        style={{ maxWidth: 800, margin: '0 auto', padding: 20 }}
                    >
                        <Row gutter={16}>
                            <Col xs={24} sm={12}>
                                <Form.Item
                                    name="name"
                                    label="Name"
                                    rules={[{ required: true, message: 'Please enter your name' }]}
                                >
                                    <Input placeholder="Name" />
                                </Form.Item>
                            </Col>
                            <Col xs={24} sm={12}>
                                <Form.Item
                                    name="email"
                                    label="Email"
                                    rules={[
                                        { required: true, message: 'Please enter your email' },
                                        { type: 'email', message: 'Enter a valid email' }
                                    ]}
                                >
                                    <Input placeholder="Your Email" />
                                </Form.Item>
                            </Col>
                        </Row>

                        <Row gutter={16}>
                            <Col xs={24} sm={12}>
                                <Form.Item
                                    name="phone"
                                    label="Phone"
                                    rules={[{ required: true, message: 'Please enter your phone number' }]}
                                >
                                    <Input placeholder="Your Phone" />
                                </Form.Item>
                            </Col>
                            <Col xs={24} sm={12}>
                                <Form.Item
                                    name="product"
                                    label="Looking For"
                                    rules={[{ required: true, message: 'Please select a product' }]}
                                >
                                    <Select placeholder="Your Looking For Product">
                                        <Option value="product1">Product 1</Option>
                                        <Option value="product2">Product 2</Option>
                                        <Option value="other">Other</Option>
                                    </Select>
                                </Form.Item>
                            </Col>
                        </Row>

                        <Form.Item
                            name="message"
                            label="Message"
                            rules={[{ required: true, message: 'Please enter your message' }]}
                        >
                            <Input.TextArea rows={4} placeholder="Message" />
                        </Form.Item>

                        <Form.Item>
                            <Button className='contact--btn'
                                type="primary"
                                htmlType="submit"
                            >
                                Send Message
                            </Button>
                        </Form.Item>
                    </Form>
                </div>

            </Content>
            <Testimonial />
            <Footer />
        </>
    )
}

export default contact
