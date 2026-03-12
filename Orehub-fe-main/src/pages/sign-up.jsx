import { useState, useEffect } from "react";
import { useLocation, useNavigate } from "react-router-dom";
import {
  Layout as AntLayout,
  Row,
  Col,
  Input,
  Form,
  Checkbox,
  Button,
  notification,
} from "antd";
import { UserOutlined, LockOutlined } from "@ant-design/icons";
import { Link } from "react-router-dom";
import { FaEnvelope, FaPhone } from "react-icons/fa6";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import signupImage from "../assets/image/signup.png";
import googleIcon from "../assets/image/google.png";

const { Content } = AntLayout;

const SignUp = () => {
  const [loading, setLoading] = useState(false);
  const [api, contextHolder] = notification.useNotification();

  const location = useLocation();
  const navigate = useNavigate();

  const openNotification = (type, message, description) => {
    api[type]({
      message,
      description,
      placement: "bottomRight",
      duration: 3,
    });
  };

  const onFinish = async (values) => {
    setLoading(true);
    try {
      const { name, email, phone_number, password, password_confirmation } =
        values;

      const response = await fetch("/public/api/signup", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          name,
          email,
          phone_number,
          password,
          password_confirmation,
        }),
      });

      const data = await response.json();
      console.log("Response data:", data);

      if (response.ok && data.status === "success") {
        openNotification(
          "success",
          "OTP Sent",
          "An OTP has been sent to your email for verification.",
        );

        // Save email locally to use in the OTP screen
        localStorage.setItem("otp_email", email);

        // Redirect to OTP verification page
        navigate("/otp");
      } else {
        const message =
          data?.message ||
          data?.errors?.email?.[0] ||
          data?.errors?.phone_number?.[0] ||
          "Something went wrong.";
        openNotification("error", "Signup Failed", message);
      }
    } catch (error) {
      console.error("Signup error:", error);
      openNotification(
        "error",
        "Server Error",
        "Something went wrong while signing up.",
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
                  backgroundImage: `url('${signupImage}')`,
                  backgroundSize: "cover",
                  backgroundRepeat: "no-repeat",
                  backgroundPosition: "center",
                  height: "700px",
                  borderRadius: "12px",
                }}
              >
                <h2>
                  Start Your <br /> Journey with Us
                </h2>
              </div>
            </Col>

            <Col xs={24} md={12}>
              <div className="login--input-box" style={{ height: 700 }}>
                {contextHolder}
                <h5>Create Your Account</h5>
                <p>Get started by entering your details</p>

                <Form name="signup-form" layout="vertical" onFinish={onFinish}>
                  <Form.Item
                    label="Full Name"
                    name="name"
                    rules={[
                      { required: true, message: "Full name is required" },
                    ]}
                  >
                    <Input
                      size="large"
                      placeholder="Enter your full name"
                      prefix={<UserOutlined />}
                    />
                  </Form.Item>

                  <Form.Item
                    label="Email Address"
                    name="email"
                    rules={[
                      {
                        required: true,
                        type: "email",
                        message: "Enter a valid email",
                      },
                    ]}
                  >
                    <Input
                      size="large"
                      placeholder="Enter your email"
                      prefix={<FaEnvelope />}
                    />
                  </Form.Item>

                  <Form.Item
                    label="Phone Number"
                    name="phone_number"
                    rules={[
                      {
                        required: true,
                        pattern: /^[0-9]{10,15}$/,
                        message: "Enter a valid phone number",
                      },
                    ]}
                  >
                    <Input
                      size="large"
                      placeholder="Enter your phone number"
                      prefix={<FaPhone />}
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
                      placeholder="Create a password"
                      prefix={<LockOutlined />}
                    />
                  </Form.Item>

                  <Form.Item
                    label="Confirm Password"
                    name="password_confirmation"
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
                            new Error("Passwords do not match"),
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

                  <Form.Item
                    name="terms"
                    valuePropName="checked"
                    rules={[
                      {
                        validator: (_, value) =>
                          value
                            ? Promise.resolve()
                            : Promise.reject(
                                new Error(
                                  "Please accept the Terms & Conditions",
                                ),
                              ),
                      },
                    ]}
                  >
                    <Checkbox>
                      I agree to <Link to="/terms">Terms & Conditions</Link>
                    </Checkbox>
                  </Form.Item>

                  <Form.Item>
                    <Button
                      className="submit-btn"
                      type="primary"
                      htmlType="submit"
                      block
                      loading={loading}
                    >
                      Sign Up
                    </Button>

                    <div className="or-separator" style={{ margin: 10 }}>
                      <hr />
                      <span>or</span>
                      <hr />
                    </div>

                    <Button className="google-btn" block>
                      <img
                        style={{ width: 18 }}
                        src={googleIcon}
                        alt="Google"
                      />
                      Sign up with Google
                    </Button>

                    <h6 className="sub--link">
                      Already have an account? <Link to="/login">Login</Link>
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

export default SignUp;
