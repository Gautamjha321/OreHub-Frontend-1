"use client";

import React, { useState } from 'react';
import { FaLocationDot, FaMobileRetro, FaEnvelope } from "react-icons/fa6";
import { Row, Col, Layout as AntLayout, } from 'antd';
import Link from 'next/link';
import Image from 'next/image';

const { Content } = AntLayout;

const contactDetails = [
    {
        icon: <FaLocationDot />,
        label: "Bhubaneswar, India",
        link: "#"
    },
    {
        icon: <FaMobileRetro />,
        label: "+91 83288 93195",
        link: "tel:+918328893195"
    },
    {
        icon: <FaEnvelope />,
        label: "info@odishahorehub.com",
        link: "mailto:info@odishahorehub.com"
    }
];

const footerSections = [
    {
        title: "Company",
        links: [
            "About Us",
            "Our Business",
            "Our Presence",
            "Our Projects",
            "Gallery",
            "Quality Control"
        ]
    },
    {
        title: "Services",
        links: [
            "Iron Ore Mining",
            "Iron Ore Export",
            "Iron Ore Domestic Trading",
            "Iron Ore Beneficiation",
            "Palletization",
            "Sponge Iron",
            "Steel Billets"
        ]
    }
];

const footerLinks = [
    { label: "About", href: "#" },
    { label: "Contact Us", href: "#" },
    { label: "Privacy Policy", href: "#" },
];

const Footer = () => {
    return (
        <>
            <footer>
                <AntLayout className="fixed-content">
                    <Row gutter={[16, 16]}>
                        <Col xs={24} sm={12} md={24} lg={6}>
                            <div>
                                <img
                                    style={{ width: "200px" }}
                                    src="/images/logo.png"
                                    alt="Odisha Ore Hub Logo"
                                />
                            </div>
                        </Col>

                        <Col xs={24} sm={12} md={8} lg={6}>
                            <div className="footer--navigation">
                                <h5>About Us</h5>
                                <hr />
                                <p>
                                    Contrary to popular belief, Lorem simply random text. It has roots in a piece of classical Latin literature.
                                </p>
                                <ul className="sos--icon">
                                    {contactDetails.map((item, index) => (
                                        <li key={index}>
                                            <a href={item.link}>
                                                <span>{item.icon}</span> {item.label}
                                            </a>
                                        </li>
                                    ))}
                                </ul>
                            </div>
                        </Col>

                        {footerSections.map((section, index) => (
                            <Col key={index} xs={24} sm={8} md={8} lg={6}>
                                <div className="footer--navigation">
                                    <h5>{section.title}</h5>
                                    <hr />
                                    <ul className="sub-nav">
                                        {section.links.map((link, i) => (
                                            <li key={i}><a href="#">{link}</a></li>
                                        ))}
                                    </ul>
                                </div>
                            </Col>
                        ))}
                    </Row>
                </AntLayout>

                <hr />

                <AntLayout className="fixed-content">
                    <div className="copyright">
                        <p>Copyright © 2025 odishaorehub</p>
                        <ul>
                            {footerLinks.map((link, index) => (
                                <React.Fragment key={index}>
                                    <li><Link href={link.href}>{link.label}</Link></li>
                                    {index !== footerLinks.length - 1 && <li><a href="#">/</a></li>}
                                </React.Fragment>
                            ))}
                        </ul>
                    </div>
                </AntLayout>

            </footer>

        </>
    );
};
export default Footer;
