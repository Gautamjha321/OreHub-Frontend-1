import React, { useState, useEffect } from "react";
import {
  Layout as AntLayout,
  Row,
  Col,
  Input,
  Form,
  Typography,
  Button,
  Flex,
  notification,
} from "antd";
import { Link, useNavigate } from "react-router-dom";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import ForgotPassword from "../assets/image/ForgotPassword.png";
import Icon from "../assets/image/Icon.png";

const { Title } = Typography;
const { Content } = AntLayout;

const OTP = () => {
  const [loading, setLoading] = useState(false);
  const [seconds, setSeconds] = useState(59);
  const [isActive, setIsActive] = useState(true);
  const [email, setEmail] = useState("");
  const [api, contextHolder] = notification.useNotification();
  const navigate = useNavigate();

  // Timer countdown
  useEffect(() => {
    let timer;
    if (isActive && seconds > 0) {
      timer = setTimeout(() => setSeconds(seconds - 1), 1000);
    } else if (seconds === 0) {
      setIsActive(false);
    }
    return () => clearTimeout(timer);
  }, [seconds, isActive]);

  // Get email from localStorage
  useEffect(() => {
    const storedEmail = localStorage.getItem("otp_email");
    if (!storedEmail) {
      navigate("/sign-up");
    } else {
      setEmail(storedEmail);
    }
  }, []);

  // OTP Submit Handler
  const onFinish = async (values) => {
    setLoading(true);
    try {
      const response = await fetch("/public/api/verify-otp", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, otp: values.otp }),
      });

      const data = await response.json();

      if (response.ok && data.status === "success") {
        api.success({
          message: "OTP Verified",
          description: "Your account is now activated. Please log in.",
          placement: "bottomRight",
        });

        localStorage.removeItem("otp_email");

        setTimeout(() => {
          navigate("/login");
        }, 2000);
      } else {
        api.error({
          message: "Verification Failed",
          description: data.message || "Invalid or expired OTP.",
          placement: "bottomRight",
        });
      }
    } catch (error) {
      api.error({
        message: "Server Error",
        description: "Something went wrong while verifying the OTP.",
        placement: "bottomRight",
      });
    } finally {
      setLoading(false);
    }
  };

  // Resend OTP Handler
  const handleResend = async () => {
    try {
      const response = await fetch("/public/api/resend-otp", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email }),
      });

      const data = await response.json();

      if (response.ok && data.status === "success") {
        api.success({
          message: "OTP Resent",
          description: data.message,
          placement: "bottomRight",
        });
        setSeconds(59);
        setIsActive(true);
      } else {
        api.error({
          message: "Error",
          description: data.message || "Unable to resend OTP.",
          placement: "bottomRight",
        });
      }
    } catch (error) {
      api.error({
        message: "Server Error",
        description: "Unable to resend OTP.",
        placement: "bottomRight",
      });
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
                className="login--input-box otp"
                style={{
                  display: "flex",
                  flexDirection: "column",
                  justifyContent: "center",
                }}
              >
                {contextHolder}
                <img
                  style={{ width: 40, marginBottom: 10 }}
                  src={Icon}
                  alt="Icon"
                />
                <h5>OTP Verification</h5>
                <p>
                  Check your email <b>{email}</b> for the verification code
                </p>

                <Form name="otp-form" layout="vertical" onFinish={onFinish}>
                  <Form.Item
                    label="OTP Code"
                    name="otp"
                    rules={[
                      {
                        required: true,
                        message: "Please enter the OTP sent to your email",
                      },
                    ]}
                  >
                    <Input
                      size="large"
                      placeholder="Enter 6-digit OTP"
                      maxLength={6}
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
                      Submit
                    </Button>
                  </Form.Item>

                  <h6 className="sub--link">
                    {isActive ? (
                      <>
                        Resend code in{" "}
                        <span style={{ color: "#aaa" }}>
                          00:{seconds.toString().padStart(2, "0")}
                        </span>
                      </>
                    ) : (
                      <>
                        Didn't receive the code?{" "}
                        <Link to="#" onClick={handleResend}>
                          Resend Code
                        </Link>
                      </>
                    )}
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

export default OTP;
