import React, { useState } from "react";
import {
  Layout as AntLayout,
  Row,
  Col,
  Input,
  Form,
  Checkbox,
  Button,
  notification,
  Flex,
} from "antd";
import { LockOutlined } from "@ant-design/icons";
import { Link, useNavigate } from "react-router-dom";
import { FaEnvelope } from "react-icons/fa6";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import loginBg from "../assets/image/login.png";
import google from "../assets/image/google.png";

const { Content } = AntLayout;

const Login = () => {
  const [loading, setLoading] = useState(false);
  const [api, contextHolder] = notification.useNotification();
  const navigate = useNavigate();

  const openNotification = (type, message, description) => {
    api[type]({
      message,
      description,
      placement: "bottomRight",
    });
  };

  const onFinish = async (values) => {
    setLoading(true);
    try {
      const response = await fetch("/public/api/login", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(values),
      });

      const data = await response.json();

      if (response.ok && data.status === "success") {
        openNotification(
          "success",
          "Login Successful",
          `Welcome, ${data.user.firstname}`,
        );
        localStorage.setItem("token", data.token);
        localStorage.setItem("user", JSON.stringify(data.user));
        navigate("/dashboard/profile");
      } else {
        openNotification(
          "error",
          "Login Failed",
          data.message || "Invalid credentials",
        );
      }
    } catch (error) {
      console.error("Login error:", error);
      openNotification(
        "error",
        "Server Error",
        "Unable to connect to the server.",
      );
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
                  backgroundImage: `url('${loginBg}')`,
                  backgroundSize: "cover",
                  backgroundRepeat: "no-repeat",
                  backgroundPosition: "center",
                  height: "550px",
                  borderRadius: "12px",
                }}
              >
                <h2>
                  Start Your <br /> Journey with Us
                </h2>
              </div>
            </Col>

            <Col xs={24} md={12}>
              <div className="login--input-box">
                {contextHolder}
                <h5>Welcome Back</h5>
                <p>Sign in to your account</p>

                <Form name="login-form" layout="vertical" onFinish={onFinish}>
                  <Form.Item
                    label="Email"
                    name="email"
                    rules={[
                      { required: true, message: "Email is required" },
                      { type: "email", message: "Enter a valid email" },
                    ]}
                  >
                    <Input
                      size="large"
                      placeholder="Enter your Email"
                      prefix={<FaEnvelope />}
                    />
                  </Form.Item>

                  <Form.Item
                    label="Password"
                    name="password"
                    rules={[
                      { required: true, message: "Password is required" },
                    ]}
                  >
                    <Input.Password
                      size="large"
                      placeholder="Enter your password"
                      prefix={<LockOutlined />}
                    />
                  </Form.Item>

                  <Form.Item>
                    <Flex justify="space-between" align="center">
                      <Checkbox>Remember me</Checkbox>
                      <Link to="/forgotpassword">Forgot Password?</Link>
                    </Flex>
                  </Form.Item>

                  <Form.Item>
                    <Button
                      className="submit-btn"
                      type="primary"
                      htmlType="submit"
                      block
                      loading={loading}
                    >
                      Sign in
                    </Button>

                    <div className="or-separator" style={{ margin: 10 }}>
                      <hr />
                      <span>or</span>
                      <hr />
                    </div>

                    <Button className="google-btn" block>
                      <img style={{ width: 18 }} src={google} alt="google" />
                      Sign in with Google
                    </Button>

                    <h6 className="sub--link">
                      Don’t have an account? <Link to="/sign-up">Sign up</Link>
                    </h6>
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

export default Login;
