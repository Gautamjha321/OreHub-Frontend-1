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
import { useNavigate } from "react-router-dom";
import Layout from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import ForgotPasswordImage from "../assets/image/ForgotPassword.png";
import Icon from "../assets/image/Icon.png";

const { Title } = Typography;
const { Content } = AntLayout;

const ConfirmOtp = () => {
  const [seconds, setSeconds] = useState(59);
  const [isActive, setIsActive] = useState(true);
  const [email, setEmail] = useState("");
  const navigate = useNavigate();

  useEffect(() => {
    const savedEmail = localStorage.getItem("reset_email");
    if (!savedEmail) {
      notification.error({
        message: "Email not found",
        description: "Please go back and enter your email again.",
        placement: "bottomRight",
      });
      navigate("/forgot-password");
      return;
    }
    setEmail(savedEmail);
  }, []);

  useEffect(() => {
    let timer;
    if (isActive && seconds > 0) {
      timer = setTimeout(() => setSeconds(seconds - 1), 1000);
    } else if (seconds === 0) {
      setIsActive(false);
    }
    return () => clearTimeout(timer);
  }, [seconds, isActive]);

  const handleResend = async () => {
    try {
      const response = await fetch("/public/api/resend-otp", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email }),
      });
      const data = await response.json();
      if (response.ok) {
        notification.success({
          message: "OTP Resent",
          description: data.message,
          placement: "bottomRight",
        });
        setSeconds(59);
        setIsActive(true);
      } else {
        throw new Error(data.message || "Failed to resend OTP");
      }
    } catch (error) {
      notification.error({
        message: "Error",
        description: error.message,
        placement: "bottomRight",
      });
    }
  };

  const onFinish = async (values) => {
    try {
      const response = await fetch("/public/api/verify-otp", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ email, otp: values.otp }),
      });

      const data = await response.json();

      if (response.ok && data.status === "success") {
        notification.success({
          message: "OTP Verified",
          description: "You can now reset your password.",
          placement: "bottomRight",
        });
        navigate("/new-password"); // redirect to password reset page
      } else {
        notification.error({
          message: "Verification Failed",
          description: data.message || "Invalid OTP.",
          placement: "bottomRight",
        });
      }
    } catch (error) {
      notification.error({
        message: "Error",
        description: "Server error while verifying OTP.",
        placement: "bottomRight",
      });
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
                }}
              >
                <img
                  style={{ width: 40, marginBottom: 10 }}
                  src={Icon}
                  alt="Icon"
                />
                <h5>OTP Verification</h5>
                <p>Enter the 6-digit OTP sent to your email</p>

                <Form name="otp-form" layout="vertical" onFinish={onFinish}>
                  <Form.Item
                    label="OTP"
                    name="otp"
                    rules={[
                      { required: true, message: "Please enter the OTP" },
                      { len: 6, message: "OTP must be 6 digits" },
                    ]}
                  >
                    <Input
                      maxLength={6}
                      size="large"
                      placeholder="Enter 6-digit OTP"
                    />
                  </Form.Item>

                  <Form.Item>
                    <Button type="primary" htmlType="submit" block>
                      Verify OTP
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
                        <a onClick={handleResend}>Resend Code</a>
                      </>
                    )}
                  </h6>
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

export default ConfirmOtp;
