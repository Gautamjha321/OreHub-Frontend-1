import React, { useEffect, useState } from "react";
import {
  Layout as AntLayout,
  Row,
  Col,
  Input,
  Form,
  Button,
  notification,
} from "antd";
import { LockOutlined } from "@ant-design/icons";
import { Link, useNavigate, useSearchParams } from "react-router-dom";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import ForgotPassword from "../assets/image/ForgotPassword.png";
import Icon from "../assets/image/Icon.png";

const { Content } = AntLayout;

const NewPassword = () => {
  const [form] = Form.useForm();
  const navigate = useNavigate();
  const [searchParams] = useSearchParams();
  const token = searchParams.get("token");
  const email = searchParams.get("email");

  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (!token || !email) {
      notification.error({ message: "Invalid or missing reset link." });
      navigate("/forgot-password");
    }
  }, [token, email, navigate]);

  const onFinish = async (values) => {
    setLoading(true);
    try {
      const response = await fetch(
        "http://your-api-url.com/api/reset-password",
        {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            email,
            token,
            password: values.password,
            password_confirmation: values.confirmPassword,
          }),
        }
      );

      const data = await response.json();

      if (response.ok && data.status === "success") {
        notification.success({
          message: "Password Reset Successful",
          description: data.message,
        });
        navigate("/login");
      } else {
        notification.error({
          message: "Reset Failed",
          description: data.message || "Something went wrong.",
        });
      }
    } catch (err) {
      notification.error({
        message: "Server Error",
        description: "Unable to reset password at this time.",
      });
    } finally {
      setLoading(false);
    }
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
                }}
              >
                <img
                  style={{ width: 40, marginBottom: 10 }}
                  src={Icon}
                  alt="Icon"
                />
                <h5>Set New Password</h5>
                <p>Enter your new password to complete the reset process</p>

                <Form
                  form={form}
                  layout="vertical"
                  onFinish={onFinish}
                  name="new-password-form"
                >
                  <Form.Item
                    label="Password"
                    name="password"
                    rules={[
                      {
                        required: true,
                        message: "Please enter your new password",
                      },
                      {
                        min: 6,
                        message: "Password must be at least 6 characters",
                      },
                    ]}
                  >
                    <Input.Password
                      size="large"
                      placeholder="Enter your password"
                      prefix={<LockOutlined />}
                    />
                  </Form.Item>

                  <Form.Item
                    label="Confirm Password"
                    name="confirmPassword"
                    dependencies={["password"]}
                    rules={[
                      {
                        required: true,
                        message: "Please confirm your password",
                      },
                      ({ getFieldValue }) => ({
                        validator(_, value) {
                          if (!value || getFieldValue("password") === value) {
                            return Promise.resolve();
                          }
                          return Promise.reject(
                            new Error("Passwords do not match")
                          );
                        },
                      }),
                    ]}
                  >
                    <Input.Password
                      size="large"
                      placeholder="Confirm your password"
                      prefix={<LockOutlined />}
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
                      Save New Password
                    </Button>
                  </Form.Item>

                  <h6 className="sub--link">
                    Remember old password? <Link to="/login">Login</Link>
                  </h6>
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

export default NewPassword;
