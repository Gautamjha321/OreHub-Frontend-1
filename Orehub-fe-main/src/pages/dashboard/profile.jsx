import React, { useState } from 'react';
import { Layout, Flex, Button, message, Steps, theme, Form, Input, Select, Row, Col, } from 'antd';
import SiderMenu from '../../components/Sider_menu';
import Header from '../../components/Header.jsx';

const { Step } = Steps;
const { Option } = Select;

const Profile = () => {
  const { token } = theme.useToken();
  const [current, setCurrent] = useState(0);

  const next = () => setCurrent(current + 1);
  const prev = () => setCurrent(current - 1);

  const contentStyle = {
    lineHeight: '260px',
    textAlign: 'center',
    color: token.colorTextTertiary,
    backgroundColor: token.colorFillAlter,
    borderRadius: token.borderRadiusLG,
    border: `1px dashed ${token.colorBorder}`,
    marginTop: 16,
  };

  const [form] = Form.useForm();

  const onFinish = (values) => {
    console.log('Form values:', values);
  };

  return (
    <>
      <Layout style={{ minHeight: '100vh' }}>
        <SiderMenu>
          <div className="sub--conrent">
            <Flex justify="space-between" align="center">
              <div>
                <h5>Welcome, Name</h5>
                <p>Tue, 07 June 2025</p>
              </div>
            </Flex>

            <div className="main--content">
              <Steps current={current}>
                <Step title="Personal Information" />
                <Step title="Document Details" />
                <Step title="Bank Details" />
              </Steps>


              <div style={contentStyle}>
                {current === 0 && <div className='form--box'>
                  <h5>Personal Information</h5>
                  <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                  <Form
                    form={form}
                    layout="vertical"
                    onFinish={onFinish}
                    scrollToFirstError
                  >
                    <Row gutter={16}>
                      <Col span={8}>
                        <Form.Item
                          label="First Name"
                          name="firstName"
                          rules={[{ required: true, message: 'First Name is required' }]}
                        >
                          <Input placeholder="Enter first name" />
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="Middle Name"
                          name="middleName"
                        >
                          <Input placeholder="Enter middle name" />
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="Last Name"
                          name="lastName"
                          rules={[{ required: true, message: 'Last Name is required' }]}
                        >
                          <Input placeholder="Enter last name" />
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="Phone"
                          name="phone"
                          rules={[
                            { required: true, message: 'Phone is required' },
                            { pattern: /^[0-9]{10}$/, message: 'Enter a valid 10-digit phone number' }
                          ]}
                        >
                          <Input placeholder="Enter phone number" />
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="Email"
                          name="email"
                          rules={[
                            { required: true, message: 'Email is required' },
                            { type: 'email', message: 'Enter a valid email' }
                          ]}
                        >
                          <Input placeholder="Enter email" />
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="Company Name (Optional)"
                          name="companyName"
                        >
                          <Input placeholder="Your Company Name" />
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="Country"
                          name="country"
                          rules={[{ required: true, message: 'Please select a country' }]}
                        >
                          <Select placeholder="Select Country">
                            <Option value="India">India</Option>
                          </Select>
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="State"
                          name="state"
                          rules={[{ required: true, message: 'Please select a state' }]}
                        >
                          <Select placeholder="Select State">
                            {[
                              "Andhra Pradesh", "Arunachal Pradesh", "Assam", "Bihar", "Chhattisgarh", "Goa", "Gujarat",
                              "Haryana", "Himachal Pradesh", "Jharkhand", "Karnataka", "Kerala", "Madhya Pradesh", "Maharashtra",
                              "Manipur", "Meghalaya", "Mizoram", "Nagaland", "Odisha", "Punjab", "Rajasthan", "Sikkim",
                              "Tamil Nadu", "Telangana", "Tripura", "Uttar Pradesh", "Uttarakhand", "West Bengal",
                              "Andaman and Nicobar Islands", "Chandigarh", "Dadra and Nagar Haveli and Daman and Diu",
                              "Delhi", "Jammu and Kashmir", "Ladakh", "Lakshadweep", "Puducherry"
                            ].map(state => (
                              <Option key={state} value={state}>{state}</Option>
                            ))}
                          </Select>
                        </Form.Item>
                      </Col>

                      <Col span={8}>
                        <Form.Item
                          label="Zip / Postal Code"
                          name="zip"
                          rules={[
                            { required: true, message: 'Zip code is required' },
                            { pattern: /^[0-9]{5,6}$/, message: 'Enter a valid postal code' }
                          ]}
                        >
                          <Input placeholder="Zip / Postal Code" />
                        </Form.Item>
                      </Col>

                      <Col span={24}>
                        <Form.Item
                          label="Address"
                          name="address"
                          rules={[{ required: true, message: 'Address is required' }]}
                        >
                          <Input.TextArea rows={10} placeholder="Enter address" />
                        </Form.Item>
                      </Col>
                    </Row>
                  </Form>
                </div>}

                {current === 1 && <div className='form--box'>
                  <h5>Document Details</h5>
                  <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                  <Form
                    form={form}
                    layout="vertical"
                    onFinish={onFinish}
                    scrollToFirstError
                  >
                    <Row gutter={16}>
                      <Col span={12}>
                        <Form.Item
                          label="Aadhaar Number"
                          name="aadhaarNumber"
                          rules={[{ required: true, message: 'Aadhaar Number is required' }]}
                        >
                          <Input placeholder="Enter 12-digit Aadhaar number" />
                        </Form.Item>
                      </Col>

                      <Col span={12}>
                        <Form.Item
                          label="Middle Name"
                          name="middleName"
                        >
                          <Input placeholder="Enter middle name" />
                        </Form.Item>
                      </Col>

                      <Col span={24}>
                        <Form.Item
                          label="GSTIN Number (Optional)"
                          name="gstin"
                        >
                          <Input placeholder="Enter GSTIN Number" />
                        </Form.Item>
                      </Col>

                    </Row>
                  </Form>
                </div>}

                {current === 2 &&
                  <div className='form--box'>
                    <h5>Bank Details & Document Upload</h5>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                    <Form
                      form={form}
                      layout="vertical"
                      onFinish={onFinish}
                      scrollToFirstError
                    >
                      <Row gutter={16}>
                        <Col span={12}>
                          <Form.Item
                            label="Bank Name"
                            name="Bank Name"
                            rules={[{ required: true, message: 'Bank Name is required' }]}
                          >
                            <Input placeholder="Enter 12-digit Bank Name" />
                          </Form.Item>
                        </Col>

                        <Col span={12}>
                          <Form.Item
                            label="Account Number"
                            name="AccountNumber"
                          >
                            <Input placeholder="Enter Account Number" />
                          </Form.Item>
                        </Col>

                        <Col span={12}>
                          <Form.Item
                            label="IFSC Code"
                            name="gstin"
                          >
                            <Input placeholder="Enter IFSC Code Number" />
                          </Form.Item>
                        </Col>
                        <Col span={12}>
                          <Form.Item
                            label="Account Holder Name"
                            name="gstin"
                          >
                            <Input placeholder="Enter Account Holder Name" />
                          </Form.Item>
                        </Col>

                      </Row>
                    </Form>
                  </div>
                }
              </div>


              <div style={{ marginTop: 24 }}>
                {current < 2 && (
                  <Button type="primary" onClick={next}>
                    Next
                  </Button>
                )}
                {current === 2 && (
                  <Button type="primary" onClick={() => message.success('Processing complete!')}>
                    Done
                  </Button>
                )}
                {current > 0 && (
                  <Button style={{ margin: '0 8px' }} onClick={prev}>
                    Previous
                  </Button>
                )}
              </div>
            </div>
          </div>
        </SiderMenu>
      </Layout>
    </>

  );
};

export default Profile;
