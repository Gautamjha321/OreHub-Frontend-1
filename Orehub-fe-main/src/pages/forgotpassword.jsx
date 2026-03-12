import React, { useState } from "react";
import {
  Layout as AntLayout,
  Row,
  Col,
  Input,
  Form,
  Button,
  notification,
} from "antd";
import { FaEnvelope } from "react-icons/fa6";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import ForgotPasswordImage from "../assets/image/ForgotPassword.png";
import Icon from "../assets/image/Icon.png";

const { Content } = AntLayout;

const ForgotPasswordPage = () => {
  const [loading, setLoading] = useState(false);

  const onFinish = async (values) => {
    setLoading(true);
    try {
      const response = await fetch("/public/api/forgot-password", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email: values.email }),
      });

      const data = await response.json();

      if (response.ok && data.status === "success") {
        notification.success({
          message: "Password Reset Link Sent",
          description: "Check your email for a link to reset your password.",
          placement: "bottomRight",
        });
      } else {
        notification.error({
          message: "Request Failed",
          description: data.message || "Something went wrong.",
          placement: "bottomRight",
        });
      }
    } catch (error) {
      console.error("Forgot Password error:", error);
      notification.error({
        message: "Server Error",
        description: "Could not connect to the server.",
        placement: "bottomRight",
      });
    } finally {
      setLoading(false);
    }
  };

  return (
    <>
      <Layout />
      <AntLayout className="fixed-content">
        <Content className="login--page">
          <Row gutter={[16, 16]}>
            <Col xs={24} md={12}>
              <div
                className="login--box"
                style={{
                  backgroundImage: `url('${ForgotPasswordImage}')`,
                  backgroundSize: "cover",
                  backgroundRepeat: "no-repeat",
                  backgroundPosition: "center",
                  height: "550px",
                  borderRadius: "12px",
                }}
              />
            </Col>

            <Col xs={24} md={12}>
              <div
                className="login--input-box"
                style={{
                  display: "flex",
                  flexDirection: "column",
                  justifyContent: "center",
                  height: "100%",
                }}
              >
                <img
                  style={{ width: 40, marginBottom: 10 }}
                  src={Icon}
                  alt="Icon"
                />
                <h5>Forgot Password?</h5>
                <p>Enter your email to receive a password reset link.</p>

                <Form
                  name="forgot-password-form"
                  layout="vertical"
                  onFinish={onFinish}
                >
                  <Form.Item
                    label="Email"
                    name="email"
                    rules={[
                      {
                        required: true,
                        message: "Please enter your email",
                      },
                      {
                        type: "email",
                        message: "Enter a valid email address",
                      },
                    ]}
                  >
                    <Input
                      size="large"
                      placeholder="Enter your email"
                      prefix={<FaEnvelope />}
                    />
                  </Form.Item>

                  <Form.Item>
                    <Button
                      className="submit-btn"
                      type="primary"
                      htmlType="submit"
                      block
                      loading={loading}
                    >
                      Send Reset Link
                    </Button>
                  </Form.Item>
                </Form>
              </div>
            </Col>
          </Row>
        </Content>
      </AntLayout>
      <Footer />
    </>
  );
};

export default ForgotPasswordPage;
