import React, { useState } from "react";
import {
  MenuFoldOutlined,
  MenuUnfoldOutlined,
  UserOutlined,
  SettingOutlined,
  LogoutOutlined,
  DownOutlined,
} from "@ant-design/icons";
import {
  Layout,
  Button,
  theme,
  Flex,
  Dropdown,
  Menu,
  Avatar,
  Space,
  Badge,
} from "antd";
import {
  FaTachometerAlt,
  FaUser,
  FaBoxOpen,
  FaHistory,
  FaStar,
  FaHeart,
  FaShoppingCart,
} from "react-icons/fa";
import { Link, useNavigate } from "react-router-dom";
import Logo from "../assets/image/logo.png";

const styles = {
  logoImg: {
    width: "80px",
    marginRight: "10px",

    display: "flex",
    margin: "20px auto",
  },
  navLinks: {
    display: "flex",
    listStyle: "none",
    gap: "20px",
    margin: 0,
    padding: 0,
  },
  link: {
    color: "white",
    textDecoration: "none",
    fontSize: "15px",
    fontWeight: "400",
    textTransform: "uppercase",
  },
  nav: {
    display: "flex",
    justifyContent: "space-between",
    alignItems: "center",
    color: "white",
    transform: "translateX(1%)",
    fontFamily: "Inter",
  },
};

const items = [
  {
    key: "profile",
    icon: <UserOutlined />,
    label: "Profile",
  },
  {
    key: "settings",
    icon: <SettingOutlined />,
    label: "Settings",
  },
  {
    key: "logout",
    icon: <LogoutOutlined />,
    label: "Logout",
    danger: true,
  },
];

const navLinks = [
  { to: "/", label: "Home" },
  { to: "/about", label: "About Us" },
  { to: "/materials", label: "Materials" },
  { to: "/project", label: "Our Projects" },
  { to: "/contact", label: "Contact Us" },
];

const { Sider, Header, Content } = Layout;

const SiderMenu = ({ children, count = 3 }) => {
  const [collapsed, setCollapsed] = useState(false);
  const navigate = useNavigate();
  const {
    token: { colorBgContainer, borderRadiusLG },
  } = theme.useToken();

  const handleMenuClick = ({ key }) => {
    switch (key) {
      case "profile":
        navigate("/dashboard/profile");
        break;
      case "settings":
        navigate("/dashboard/settings"); // if exists
        break;
      case "logout":
        localStorage.removeItem("token");
        localStorage.removeItem("user");
        navigate("/login");
        break;
      default:
        break;
    }
  };

  return (
    <Layout className="side--nav--bar">
      <Sider trigger={null} collapsible collapsed={collapsed}>
        <div style={styles.logo}>
          <Link to="/" style={styles.link}>
            <img src={Logo} alt="Odisha Ore Hub Logo" style={styles.logoImg} />
          </Link>
        </div>

        <Menu theme="" mode="inline" defaultSelectedKeys={["1"]}>
          <Menu.Item key="1" icon={<FaTachometerAlt />}>
            Dashboard
          </Menu.Item>
          <Menu.Item key="2" icon={<FaUser />}>
            Profile
          </Menu.Item>
          <Menu.Item key="3" icon={<FaBoxOpen />}>
            Order
          </Menu.Item>
          <Menu.Item key="4" icon={<FaHistory />}>
            History
          </Menu.Item>
          <Menu.Item key="5" icon={<FaStar />}>
            Review
          </Menu.Item>
          <Menu.Item key="6" icon={<FaHeart />}>
            Wishlist
          </Menu.Item>
        </Menu>
      </Sider>

      <Layout>
        <Header style={{ padding: 0, background: colorBgContainer }}>
          <Flex justify="space-between" className="header--nav">
            <Button
              type="text"
              icon={collapsed ? <MenuUnfoldOutlined /> : <MenuFoldOutlined />}
              onClick={() => setCollapsed(!collapsed)}
              style={{ fontSize: "16px", width: 64, height: 60 }}
            />

            <div className="header--minu">
              <Content className="fixed-content" style={{ zIndex: 99999 }}>
                <nav style={styles.nav}>
                  <ul style={styles.navLinks}>
                    {navLinks.map((link, index) => (
                      <li key={index}>
                        <Link to={link.to} style={styles.link}>
                          {link.label}
                        </Link>
                      </li>
                    ))}
                  </ul>
                </nav>
              </Content>
            </div>

            <Flex>
              {/* <div style={{ position: 'relative', cursor: 'pointer' }}>
                <Badge count={count} offset={[0, 0]} style={{ backgroundColor: '#FF0000' }}>
                  <FaShoppingCart size={10} color="#FFF" />
                </Badge>
              </div> */}
              <Dropdown
                menu={{ items, onClick: handleMenuClick }}
                trigger={["click"]}
                placement="bottomRight"
              >
                <Space
                  style={{
                    cursor: "pointer",
                    alignItems: "center",
                    display: "flex",
                    alignItems: "center",
                    lineHeight: "1.2",
                  }}
                >
                  <Avatar
                    src="https://images.rawpixel.com/image_png_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDIyLTA4L2pvYjEwMzQtZWxlbWVudC0wNi0zOTcucG5n.png"
                    size={42}
                  />
                  <div
                    style={{
                      display: "flex",
                      flexDirection: "column",
                      lineHeight: "1.2",
                    }}
                  >
                    <p className="username">User Name</p>
                    {/* <span className='sub--name'>Admin</span> */}
                  </div>
                  {/* <DownOutlined /> */}
                </Space>
              </Dropdown>
            </Flex>
          </Flex>
        </Header>

        <Content
          style={{
            minHeight: 280,
            background: colorBgContainer,
            borderRadius: borderRadiusLG,
          }}
        >
          {children}
        </Content>
      </Layout>
    </Layout>
  );
};

export default SiderMenu;
